<?php
namespace App\Controllers;

use App\Database\Database;
use App\Services\Forensics\EvidenceService;
use App\Services\Forensics\ReportService;
use PDO;
use Exception;

class AnveshanController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();
        $cases = $db->query("SELECT i.*, 
            (SELECT count(*) FROM evidence_records WHERE investigation_id = i.id) as evidence_count,
            (SELECT count(*) FROM investigation_reports WHERE investigation_id = i.id) as report_count
            FROM investigations i 
            WHERE i.owner_user_id = {$user['id']} OR i.assigned_to = {$user['id']}
            ORDER BY i.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/anveshan/index.php';
    }

    public static function createCase(): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $type = trim($_POST['investigation_type'] ?? 'email');

            if (empty($title)) {
                $_SESSION['flash_error'] = 'Please enter an investigation title.';
                header('Location: /anveshan');
                exit;
            }

            $db = Database::getConnection();
            $publicId = 'INV-2026-' . strtoupper(bin2hex(random_bytes(3)));
            $now = date('Y-m-d H:i:s');

            $stmt = $db->prepare("INSERT INTO investigations (public_id, owner_user_id, title, description, investigation_type, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'open', ?, ?)");
            $stmt->execute([$publicId, $user['id'], $title, $desc, $type, $now, $now]);
            $caseId = $db->lastInsertId();

            $db->prepare("INSERT INTO investigation_events (investigation_id, actor_id, event_type, details_json, occurred_at) VALUES (?, ?, 'case_opened', ?, ?)")
                ->execute([$caseId, $user['id'], json_encode(['title' => $title, 'type' => $type]), $now]);

            $_SESSION['flash_success'] = "Investigation {$publicId} initialized successfully.";
            header("Location: /anveshan/case/{$caseId}");
            exit;
        }

        header('Location: /anveshan');
        exit;
    }

    public static function viewCase(int $id): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM investigations WHERE id = ? AND (owner_user_id = ? OR assigned_to = ? OR ? IN ('administrator', 'analyst'))");
        $stmt->execute([$id, $user['id'], $user['id'], $user['role']]);
        $case = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$case) {
            $_SESSION['flash_error'] = 'Investigation not found or unauthorized access.';
            header('Location: /anveshan');
            exit;
        }

        // Fetch Evidence
        $evStmt = $db->prepare("SELECT er.*, eh.algorithm, eh.digest as sha256_hash 
            FROM evidence_records er
            LEFT JOIN evidence_objects eo ON er.id = eo.evidence_id AND eo.object_role = 'original'
            LEFT JOIN evidence_hashes eh ON eo.id = eh.evidence_object_id
            WHERE er.investigation_id = ?
            ORDER BY er.id DESC");
        $evStmt->execute([$id]);
        $evidence = $evStmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Timeline Events
        $timelineStmt = $db->prepare("SELECT * FROM investigation_events WHERE investigation_id = ? ORDER BY occurred_at DESC");
        $timelineStmt->execute([$id]);
        $timeline = $timelineStmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Chain of Custody
        $custodyStmt = $db->prepare("SELECT coc.*, u.name as handler_name 
            FROM chain_of_custody_events coc
            JOIN evidence_records er ON coc.evidence_id = er.id
            LEFT JOIN users u ON coc.handler_id = u.id
            WHERE er.investigation_id = ?
            ORDER BY coc.occurred_at DESC");
        $custodyStmt->execute([$id]);
        $custody = $custodyStmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Reports
        $repStmt = $db->prepare("SELECT * FROM investigation_reports WHERE investigation_id = ? ORDER BY created_at DESC");
        $repStmt->execute([$id]);
        $reports = $repStmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/anveshan/case.php';
    }

    public static function uploadEvidence(int $caseId): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['evidence_file']['tmp_name'])) {
            try {
                $description = trim($_POST['source_description'] ?? 'Uploaded electronic evidence');
                $res = EvidenceService::registerEvidence($caseId, $user['id'], $_FILES['evidence_file'], $description);
                $_SESSION['flash_success'] = "Evidence '{$res['filename']}' registered and cryptographically hashed with SHA-256.";
            } catch (Exception $e) {
                $_SESSION['flash_error'] = "Evidence intake failed: " . $e->getMessage();
            }
        }

        header("Location: /anveshan/case/{$caseId}");
        exit;
    }

    public static function verifyEvidence(int $evidenceId): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            echo json_encode(['success' => false, 'error' => 'Authentication required']);
            exit;
        }

        try {
            $res = EvidenceService::verifyIntegrity($evidenceId, $user['id']);
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'data' => $res]);
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    public static function generateReport(int $caseId): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        try {
            $report = ReportService::generateReport($caseId, $user['id']);
            $_SESSION['flash_success'] = "Forensic Report {$report['report_public_id']} generated successfully.";
            header("Location: /anveshan/report/{$report['report_db_id']}");
        } catch (Exception $e) {
            $_SESSION['flash_error'] = "Report generation failed: " . $e->getMessage();
            header("Location: /anveshan/case/{$caseId}");
        }
        exit;
    }

    public static function viewReport(int $reportId): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT r.*, i.public_id as case_public_id, u.name as author_name 
            FROM investigation_reports r
            JOIN investigations i ON r.investigation_id = i.id
            JOIN users u ON r.created_by = u.id
            WHERE r.id = ?");
        $stmt->execute([$reportId]);
        $report = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$report) {
            header('Location: /anveshan');
            exit;
        }

        $reportData = json_decode($report['summary_json'], true) ?: [];

        require __DIR__ . '/../../resources/views/anveshan/report-view.php';
    }
}
