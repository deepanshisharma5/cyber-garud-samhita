<?php
namespace App\Controllers;

use App\Database\Database;
use App\Services\AI\CyberSaathiService;
use App\Services\ThreatTrace\ThreatTraceClient;
use App\Services\Forensics\EvidenceService;
use App\Services\Forensics\ReportService;
use App\Services\Security\UrlScannerService;
use PDO;
use Exception;

class ApiController {
    public static function handle(string $endpoint, string $method): void {
        header('Content-Type: application/json; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');

        $requestId = 'req_' . bin2hex(random_bytes(8));
        $nowUtc = gmdate('Y-m-d\TH:i:s\Z');

        try {
            $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            $user = AuthController::getCurrentUser();
            $db = Database::getConnection();

            // 1. Auth routes
            if ($endpoint === '/auth/login' && $method === 'POST') {
                $email = trim($input['email'] ?? '');
                $password = $input['password'] ?? '';
                $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
                $stmt->execute([$email]);
                $u = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($u && password_verify($password, $u['password_hash'])) {
                    if (session_status() === PHP_SESSION_NONE) session_start();
                    $_SESSION['user_id'] = $u['id'];
                    $_SESSION['user_name'] = $u['name'];
                    $_SESSION['user_email'] = $u['email'];
                    $_SESSION['user_role'] = 'registered_user';
                    self::jsonSuccess([
                        'user' => [
                            'public_id' => $u['public_id'],
                            'name' => $u['name'],
                            'email' => $u['email']
                        ],
                        'session_status' => 'authenticated'
                    ], $requestId, $nowUtc);
                } else {
                    self::jsonError('AUTH_FAILED', 'Invalid credentials provided.', 401, [], $requestId, $nowUtc);
                }
            }

            if ($endpoint === '/auth/register' && $method === 'POST') {
                $name = trim($input['name'] ?? '');
                $email = trim($input['email'] ?? '');
                $password = $input['password'] ?? '';

                if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
                    self::jsonError('VALIDATION_FAILED', 'Invalid registration parameters.', 422, [], $requestId, $nowUtc);
                }

                $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    self::jsonError('CONFLICT', 'Email already registered.', 409, [], $requestId, $nowUtc);
                }

                $publicId = 'usr_' . bin2hex(random_bytes(8));
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $db->prepare("INSERT INTO users (public_id, name, email, password_hash, email_verified_at, status, created_at, updated_at) VALUES (?, ?, ?, ?, datetime('now'), 'active', datetime('now'), datetime('now'))")
                    ->execute([$publicId, $name, $email, $hash]);
                $newId = $db->lastInsertId();

                $db->prepare("INSERT INTO user_roles (user_id, role_id, assigned_at) VALUES (?, 5, datetime('now'))")->execute([$newId]);
                $db->prepare("INSERT INTO user_preferences (user_id) VALUES (?)")->execute([$newId]);

                self::jsonSuccess([
                    'public_id' => $publicId,
                    'name' => $name,
                    'email' => $email,
                    'verification_status' => 'verified'
                ], $requestId, $nowUtc, 201);
            }

            // 2. GYAAN Academy APIs
            if ($endpoint === '/academy/modules' && $method === 'GET') {
                $modules = $db->query("SELECT id, slug, title, level, description, target_audience FROM learning_modules WHERE status = 'published' ORDER BY level ASC")->fetchAll(PDO::FETCH_ASSOC);
                self::jsonSuccess($modules, $requestId, $nowUtc);
            }

            if (preg_match('#^/academy/modules/(\d+)$#', $endpoint, $m) && $method === 'GET') {
                $modId = (int)$m[1];
                $stmt = $db->prepare("SELECT * FROM learning_modules WHERE id = ? AND status = 'published'");
                $stmt->execute([$modId]);
                $module = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$module) self::jsonError('NOT_FOUND', 'Module not found', 404, [], $requestId, $nowUtc);

                $lStmt = $db->prepare("SELECT id, title, introduction, estimated_duration, video_url FROM learning_lessons WHERE module_id = ? AND status = 'published' ORDER BY sort_order ASC");
                $lStmt->execute([$modId]);
                $module['lessons'] = $lStmt->fetchAll(PDO::FETCH_ASSOC);
                self::jsonSuccess($module, $requestId, $nowUtc);
            }

            if (preg_match('#^/academy/lessons/(\d+)/complete$#', $endpoint, $m) && $method === 'POST') {
                if (!$user) self::jsonError('UNAUTHORIZED', 'Authentication required to save progress', 401, [], $requestId, $nowUtc);
                $lessonId = (int)$m[1];
                $now = date('Y-m-d H:i:s');
                $db->prepare("INSERT INTO learning_progress (user_id, lesson_id, status, completed_at) VALUES (?, ?, 'completed', ?) ON CONFLICT(user_id, lesson_id) DO UPDATE SET status = 'completed', completed_at = ?")
                    ->execute([$user['id'], $lessonId, $now, $now]);
                self::jsonSuccess(['lesson_id' => $lessonId, 'status' => 'completed'], $requestId, $nowUtc);
            }

            if ($endpoint === '/academy/progress' && $method === 'GET') {
                if (!$user) self::jsonError('UNAUTHORIZED', 'Authentication required', 401, [], $requestId, $nowUtc);
                $stmt = $db->prepare("SELECT lp.*, ll.title as lesson_title FROM learning_progress lp JOIN learning_lessons ll ON lp.lesson_id = ll.id WHERE lp.user_id = ?");
                $stmt->execute([$user['id']]);
                self::jsonSuccess($stmt->fetchAll(PDO::FETCH_ASSOC), $requestId, $nowUtc);
            }

            // 3. RAKSHA Cybercrime APIs
            if ($endpoint === '/cybercrime/categories' && $method === 'GET') {
                $categories = $db->query("SELECT id, slug, name, description, severity, urgency_guidance FROM cybercrime_categories WHERE status = 'published'")->fetchAll(PDO::FETCH_ASSOC);
                self::jsonSuccess($categories, $requestId, $nowUtc);
            }

            if ($endpoint === '/cybercrime/resources' && $method === 'GET') {
                $resources = $db->query("SELECT * FROM cybercrime_resources WHERE status = 'verified'")->fetchAll(PDO::FETCH_ASSOC);
                self::jsonSuccess($resources, $requestId, $nowUtc);
            }

            if ($endpoint === '/cybercrime/cells' && $method === 'GET') {
                $stateId = isset($_GET['state_id']) ? (int)$_GET['state_id'] : 0;
                $sql = "SELECT c.*, s.state_name FROM cyber_cells c JOIN states s ON c.state_id = s.id WHERE c.status = 'verified'";
                if ($stateId > 0) $sql .= " AND c.state_id = {$stateId}";
                $cells = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                self::jsonSuccess($cells, $requestId, $nowUtc);
            }

            // 4. CyberSaathi APIs
            if ($endpoint === '/cybersaathi/messages' && $method === 'POST') {
                $msg = trim($input['message'] ?? '');
                $lang = trim($input['language'] ?? 'en');
                $sessId = trim($input['session_id'] ?? '') ?: null;
                if (empty($msg)) self::jsonError('VALIDATION_FAILED', 'Message cannot be empty', 422, [], $requestId, $nowUtc);

                $res = CyberSaathiService::processMessage($msg, $lang, $user['id'] ?? null, $sessId);
                self::jsonSuccess($res, $requestId, $nowUtc);
            }

            if ($endpoint === '/cybersaathi/analyze' && $method === 'POST') {
                $msg = trim($input['message'] ?? '');
                if (empty($msg)) self::jsonError('VALIDATION_FAILED', 'Message cannot be empty', 422, [], $requestId, $nowUtc);

                $res = CyberSaathiService::analyzeSuspiciousMessage($msg);
                self::jsonSuccess($res, $requestId, $nowUtc);
            }

            // 5. DRISHTI / ThreatTrace APIs
            if ($endpoint === '/threattrace/email-analyses' && $method === 'POST') {
                if (!empty($_FILES['file']['tmp_name'])) {
                    $res = ThreatTraceClient::analyzeEmailFile($_FILES['file']['tmp_name'], $_FILES['file']['name']);
                    self::jsonSuccess($res, $requestId, $nowUtc, 202);
                } elseif (!empty($input['raw_email'])) {
                    $tmp = tempnam(sys_get_temp_dir(), 'eml_');
                    file_put_contents($tmp, $input['raw_email']);
                    $res = ThreatTraceClient::analyzeEmailFile($tmp, 'api_payload.eml');
                    @unlink($tmp);
                    self::jsonSuccess($res, $requestId, $nowUtc, 202);
                } else {
                    self::jsonError('VALIDATION_FAILED', 'No email file or raw text provided', 422, [], $requestId, $nowUtc);
                }
            }

            if ($endpoint === '/threattrace/url-analyses' && $method === 'POST') {
                $url = trim($input['url'] ?? '');
                if (empty($url)) self::jsonError('VALIDATION_FAILED', 'URL is required', 422, [], $requestId, $nowUtc);
                $res = ThreatTraceClient::analyzeUrl($url);
                self::jsonSuccess($res, $requestId, $nowUtc);
            }

            if ($endpoint === '/threattrace/ip-analyses' && $method === 'POST') {
                $ip = trim($input['ip_address'] ?? '');
                if (empty($ip)) self::jsonError('VALIDATION_FAILED', 'IP address is required', 422, [], $requestId, $nowUtc);
                $res = ThreatTraceClient::analyzeIp($ip);
                self::jsonSuccess($res, $requestId, $nowUtc);
            }

            // 6. ANVESHAN Investigation APIs
            if ($endpoint === '/investigations' && $method === 'GET') {
                if (!$user) self::jsonError('UNAUTHORIZED', 'Authentication required', 401, [], $requestId, $nowUtc);
                $stmt = $db->prepare("SELECT * FROM investigations WHERE owner_user_id = ? OR assigned_to = ? ORDER BY id DESC");
                $stmt->execute([$user['id'], $user['id']]);
                self::jsonSuccess($stmt->fetchAll(PDO::FETCH_ASSOC), $requestId, $nowUtc);
            }

            if ($endpoint === '/investigations' && $method === 'POST') {
                if (!$user) self::jsonError('UNAUTHORIZED', 'Authentication required', 401, [], $requestId, $nowUtc);
                $title = trim($input['title'] ?? '');
                $desc = trim($input['description'] ?? '');
                $type = trim($input['investigation_type'] ?? 'email');

                if (empty($title)) self::jsonError('VALIDATION_FAILED', 'Title is required', 422, [], $requestId, $nowUtc);

                $pubId = 'INV-2026-' . strtoupper(bin2hex(random_bytes(3)));
                $now = date('Y-m-d H:i:s');
                $stmt = $db->prepare("INSERT INTO investigations (public_id, owner_user_id, title, description, investigation_type, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'open', ?, ?)");
                $stmt->execute([$pubId, $user['id'], $title, $desc, $type, $now, $now]);
                $newId = $db->lastInsertId();

                self::jsonSuccess(['investigation_id' => $newId, 'public_id' => $pubId, 'status' => 'open'], $requestId, $nowUtc, 201);
            }

            // 7. Security Alerts API
            if ($endpoint === '/alerts' && $method === 'GET') {
                $alerts = $db->query("SELECT * FROM security_alerts WHERE status = 'published' ORDER BY published_at DESC")->fetchAll(PDO::FETCH_ASSOC);
                self::jsonSuccess($alerts, $requestId, $nowUtc);
            }

            // 8. Courses & Certification APIs
            if ($endpoint === '/courses' && $method === 'GET') {
                $courses = $db->query("SELECT c.*, p.provider_name FROM courses c JOIN course_providers p ON c.provider_id = p.id WHERE c.status = 'published'")->fetchAll(PDO::FETCH_ASSOC);
                self::jsonSuccess($courses, $requestId, $nowUtc);
            }

            // 9. Toolkit APIs
            if ($endpoint === '/toolkit/url-check' && $method === 'POST') {
                $url = trim($input['url'] ?? '');
                $res = UrlScannerService::scanUrl($url);
                self::jsonSuccess($res, $requestId, $nowUtc);
            }

            if ($endpoint === '/toolkit/hash' && $method === 'POST') {
                $content = $input['content'] ?? '';
                self::jsonSuccess([
                    'sha256' => hash('sha256', $content),
                    'sha1' => hash('sha1', $content),
                    'md5' => hash('md5', $content),
                    'algorithm' => 'SHA-256'
                ], $requestId, $nowUtc);
            }

            // 10. Dashboard Summary API
            if ($endpoint === '/dashboard/summary' && $method === 'GET') {
                if (!$user) self::jsonError('UNAUTHORIZED', 'Authentication required', 401, [], $requestId, $nowUtc);
                $completedLessons = (int)$db->query("SELECT count(*) FROM learning_progress WHERE user_id = {$user['id']} AND status = 'completed'")->fetchColumn();
                $totalLessons = (int)$db->query("SELECT count(*) FROM learning_lessons WHERE status = 'published'")->fetchColumn();
                $activeCases = (int)$db->query("SELECT count(*) FROM investigations WHERE owner_user_id = {$user['id']}")->fetchColumn();

                self::jsonSuccess([
                    'user' => $user,
                    'learning' => [
                        'completed_lessons' => $completedLessons,
                        'total_lessons' => $totalLessons,
                        'percentage' => $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0
                    ],
                    'investigations' => [
                        'total_cases' => $activeCases
                    ]
                ], $requestId, $nowUtc);
            }

            // Default Route Not Found
            self::jsonError('ENDPOINT_NOT_FOUND', "The requested endpoint '{$endpoint}' does not exist on /api/v1", 404, [], $requestId, $nowUtc);

        } catch (Exception $e) {
            self::jsonError('INTERNAL_ERROR', $e->getMessage(), 500, [], $requestId, $nowUtc);
        }
    }

    private static function jsonSuccess(mixed $data, string $requestId, string $timestamp, int $code = 200): void {
        http_response_code($code);
        echo json_encode([
            'data' => $data,
            'meta' => [
                'request_id' => $requestId,
                'timestamp' => $timestamp
            ]
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private static function jsonError(string $code, string $message, int $httpStatus, array $details, string $requestId, string $timestamp): void {
        http_response_code($httpStatus);
        echo json_encode([
            'error' => [
                'code' => $code,
                'message' => $message,
                'details' => $details
            ],
            'meta' => [
                'request_id' => $requestId,
                'timestamp' => $timestamp
            ]
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
