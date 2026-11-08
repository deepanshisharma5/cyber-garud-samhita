<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class AdminController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        if (!$user || !in_array($user['role'], ['administrator', 'content_manager', 'analyst'])) {
            $_SESSION['flash_error'] = 'Access restricted to authorized platform administrators.';
            header('Location: /dashboard');
            exit;
        }

        $db = Database::getConnection();

        $userCount = (int)$db->query("SELECT count(*) FROM users")->fetchColumn();
        $caseCount = (int)$db->query("SELECT count(*) FROM investigations")->fetchColumn();
        $lessonCount = (int)$db->query("SELECT count(*) FROM learning_lessons")->fetchColumn();
        $alertCount = (int)$db->query("SELECT count(*) FROM security_alerts")->fetchColumn();

        $users = $db->query("SELECT u.*, r.name as role_name 
            FROM users u 
            LEFT JOIN user_roles ur ON u.id = ur.user_id 
            LEFT JOIN roles r ON ur.role_id = r.id 
            ORDER BY u.id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

        $lessons = $db->query("SELECT l.*, m.title as module_title 
            FROM learning_lessons l 
            JOIN learning_modules m ON l.module_id = m.id 
            ORDER BY l.id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

        $auditLogs = $db->query("SELECT a.*, u.name as user_name, u.email as user_email 
            FROM audit_logs a 
            LEFT JOIN users u ON a.actor_user_id = u.id 
            ORDER BY a.occurred_at DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/admin/index.php';
    }

    public static function createLesson(): void {
        $user = AuthController::getCurrentUser();
        if (!$user || !in_array($user['role'], ['administrator', 'content_manager'])) {
            header('Location: /admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getConnection();
            $moduleId = (int)($_POST['module_id'] ?? 1);
            $title = trim($_POST['title'] ?? '');
            $intro = trim($_POST['introduction'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $videoUrl = trim($_POST['video_url'] ?? '');
            $status = trim($_POST['status'] ?? 'published');

            if (!empty($title) && !empty($content)) {
                $now = date('Y-m-d H:i:s');
                $stmt = $db->prepare("INSERT INTO learning_lessons 
                    (module_id, title, introduction, content, video_url, status, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$moduleId, $title, $intro, $content, $videoUrl, $status, $now]);

                $db->prepare("INSERT INTO audit_logs (actor_user_id, action, occurred_at) VALUES (?, 'admin_created_lesson', ?)")
                    ->execute([$user['id'], $now]);

                $_SESSION['flash_success'] = "Lesson '{$title}' published successfully.";
            }
        }
        header('Location: /admin');
        exit;
    }

    public static function updateRole(): void {
        $user = AuthController::getCurrentUser();
        if (!$user || $user['role'] !== 'administrator') {
            header('Location: /admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getConnection();
            $targetUserId = (int)($_POST['user_id'] ?? 0);
            $newRoleName = trim($_POST['role'] ?? '');

            $roleId = $db->prepare("SELECT id FROM roles WHERE name = ?");
            $roleId->execute([$newRoleName]);
            $rId = $roleId->fetchColumn();

            if ($targetUserId && $rId) {
                $db->prepare("INSERT INTO user_roles (user_id, role_id, assigned_by, assigned_at) 
                    VALUES (?, ?, ?, datetime('now'))
                    ON CONFLICT(user_id, role_id) DO NOTHING")->execute([$targetUserId, $rId, $user['id']]);

                // Update single primary role
                $db->prepare("UPDATE user_roles SET role_id = ? WHERE user_id = ?")->execute([$rId, $targetUserId]);

                $db->prepare("INSERT INTO audit_logs (actor_user_id, action, resource_type, resource_id, occurred_at) 
                    VALUES (?, 'admin_updated_user_role', 'user', ?, datetime('now'))")
                    ->execute([$user['id'], $targetUserId]);

                $_SESSION['flash_success'] = "User role updated successfully.";
            }
        }
        header('Location: /admin');
        exit;
    }
}
