<?php
namespace App\Controllers;

use App\Database\Database;
use App\Services\ThreatTrace\ThreatTraceClient;
use PDO;

class DrishtiController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        require __DIR__ . '/../../resources/views/drishti/index.php';
    }

    public static function analyzeEmail(): void {
        $user = AuthController::getCurrentUser();

        $result = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_FILES['email_file']['tmp_name'])) {
                $file = $_FILES['email_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['eml', 'msg', 'txt'], true)) {
                    $error = "Only .eml, .msg, or text files are permitted for email dissection.";
                } else {
                    $result = ThreatTraceClient::analyzeEmailFile($file['tmp_name'], $file['name']);
                }
            } elseif (!empty($_POST['raw_email'])) {
                $tempPath = tempnam(sys_get_temp_dir(), 'eml_');
                file_put_contents($tempPath, $_POST['raw_email']);
                $result = ThreatTraceClient::analyzeEmailFile($tempPath, 'pasted_message.eml');
                @unlink($tempPath);
            } else {
                $error = "Please upload an .eml file or paste raw email headers/content.";
            }

            // If user is logged in and analysis succeeded, log to analysis_jobs & results
            if ($result && $user) {
                try {
                    $db = Database::getConnection();
                    $jobId = 'JOB-' . strtoupper(bin2hex(random_bytes(4)));
                    $now = date('Y-m-d H:i:s');

                    $db->prepare("INSERT INTO analysis_jobs (public_id, submitted_by, engine_code, status, submitted_at, started_at, completed_at, created_at, updated_at) 
                        VALUES (?, ?, 'threattrace', 'succeeded', ?, ?, ?, ?, ?)")
                        ->execute([$jobId, $user['id'], $now, $now, $now, $now, $now]);
                    $dbJobId = $db->lastInsertId();

                    $resJson = json_encode($result);
                    $db->prepare("INSERT INTO analysis_results (analysis_job_id, engine_code, outcome, result_json, created_at)
                        VALUES (?, 'threattrace', 'completed', ?, ?)")
                        ->execute([$dbJobId, $resJson, $now]);
                } catch (\Exception $e) {
                    // Non-fatal logging
                }
            }
        }

        require __DIR__ . '/../../resources/views/drishti/email-analysis.php';
    }

    public static function analyzeUrl(): void {
        $user = AuthController::getCurrentUser();
        $result = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $url = trim($_POST['url'] ?? '');
            if (empty($url)) {
                $error = 'Please enter a valid website URL.';
            } else {
                $result = ThreatTraceClient::analyzeUrl($url);
            }
        }

        require __DIR__ . '/../../resources/views/drishti/url-analysis.php';
    }

    public static function analyzeIp(): void {
        $user = AuthController::getCurrentUser();
        $result = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ip = trim($_POST['ip_address'] ?? '');
            if (empty($ip)) {
                $error = 'Please enter an IPv4 or IPv6 address.';
            } else {
                $result = ThreatTraceClient::analyzeIp($ip);
            }
        }

        require __DIR__ . '/../../resources/views/drishti/ip-lookup.php';
    }
}
