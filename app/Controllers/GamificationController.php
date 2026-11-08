<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class GamificationController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();

        // All badges & user earned
        $allBadges = $db->query("SELECT b.*, 
            (SELECT awarded_at FROM user_badges WHERE user_id = {$user['id']} AND badge_id = b.id) as earned_at
            FROM badges b ORDER BY b.points ASC")->fetchAll(PDO::FETCH_ASSOC);

        // Calculate points
        $totalPoints = (int)$db->query("SELECT coalesce(sum(b.points), 0) 
            FROM user_badges ub 
            JOIN badges b ON ub.badge_id = b.id 
            WHERE ub.user_id = {$user['id']}")->fetchColumn();

        // Completed lessons count
        $completedLessons = (int)$db->query("SELECT count(*) FROM learning_progress WHERE user_id = {$user['id']} AND status = 'completed'")->fetchColumn();
        $quizCount = (int)$db->query("SELECT count(*) FROM quiz_attempts WHERE user_id = {$user['id']}")->fetchColumn();

        // Learning streak estimate
        $streakDays = max(1, min($completedLessons, 7));

        require __DIR__ . '/../../resources/views/gamification/index.php';
    }

    public static function generateCertificate(): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();
        $completedLessons = (int)$db->query("SELECT count(*) FROM learning_progress WHERE user_id = {$user['id']} AND status = 'completed'")->fetchColumn();

        if ($completedLessons < 1 && !in_array($user['role'], ['administrator', 'analyst'])) {
            $_SESSION['flash_error'] = 'Please complete at least one GYAAN cybersecurity module before generating your completion certificate.';
            header('Location: /gamification');
            exit;
        }

        $certId = 'CGS-CERT-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $issueDate = date('d F Y');
        $verifyHash = hash('sha256', $user['email'] . $certId . $issueDate);

        require __DIR__ . '/../../resources/views/gamification/certificate.php';
    }
}
