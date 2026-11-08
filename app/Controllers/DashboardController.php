<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class DashboardController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();

        // 1. Total lessons and user completed
        $totalLessons = (int)$db->query("SELECT count(*) FROM learning_lessons WHERE status = 'published'")->fetchColumn();
        $completedLessons = (int)$db->query("SELECT count(*) FROM learning_progress WHERE user_id = {$user['id']} AND status = 'completed'")->fetchColumn();
        $progressPct = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        // 2. Quizzes completed and avg score
        $qStmt = $db->query("SELECT count(*) as total, coalesce(avg(score), 0) as avg_score FROM quiz_attempts WHERE user_id = {$user['id']}");
        $qStats = $qStmt->fetch(PDO::FETCH_ASSOC);

        // 3. Active investigations
        $activeCases = (int)$db->query("SELECT count(*) FROM investigations WHERE owner_user_id = {$user['id']} OR assigned_to = {$user['id']}")->fetchColumn();

        // 4. Badges earned
        $badges = (int)$db->query("SELECT count(*) FROM user_badges WHERE user_id = {$user['id']}")->fetchColumn();

        // 5. Recent Alerts
        $alerts = $db->query("SELECT * FROM security_alerts WHERE status = 'published' ORDER BY published_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

        // 6. Recent Case Activities
        $recentCases = $db->query("SELECT * FROM investigations WHERE owner_user_id = {$user['id']} ORDER BY created_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

        // 7. Recent Lessons
        $lessons = $db->query("SELECT l.*, m.title as module_title, 
            (SELECT status FROM learning_progress WHERE user_id = {$user['id']} AND lesson_id = l.id) as progress_status
            FROM learning_lessons l
            JOIN learning_modules m ON l.module_id = m.id
            WHERE l.status = 'published'
            ORDER BY l.module_id ASC, l.sort_order ASC LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/dashboard.php';
    }
}
