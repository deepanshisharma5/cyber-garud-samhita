<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class GyaanController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $modules = $db->query("SELECT m.*, 
            (SELECT count(*) FROM learning_lessons WHERE module_id = m.id AND status = 'published') as lesson_count
            FROM learning_modules m 
            WHERE m.status = 'published' 
            ORDER BY m.level ASC")->fetchAll(PDO::FETCH_ASSOC);

        $selectedLevel = isset($_GET['level']) ? (int)$_GET['level'] : 0;
        $search = trim($_GET['q'] ?? '');

        $sql = "SELECT l.*, m.title as module_title, m.level as module_level,
            (SELECT status FROM learning_progress WHERE user_id = " . ($user['id'] ?? 0) . " AND lesson_id = l.id) as user_status
            FROM learning_lessons l
            JOIN learning_modules m ON l.module_id = m.id
            WHERE l.status = 'published'";
        
        $params = [];
        if ($selectedLevel > 0) {
            $sql .= " AND m.level = ?";
            $params[] = $selectedLevel;
        }
        if (!empty($search)) {
            $sql .= " AND (l.title LIKE ? OR l.introduction LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        $sql .= " ORDER BY m.level ASC, l.sort_order ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/gyaan/index.php';
    }

    public static function viewLesson(int $id): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT l.*, m.title as module_title, m.level as module_level,
            (SELECT status FROM learning_progress WHERE user_id = " . ($user['id'] ?? 0) . " AND lesson_id = l.id) as user_status
            FROM learning_lessons l
            JOIN learning_modules m ON l.module_id = m.id
            WHERE l.id = ? AND l.status = 'published'");
        $stmt->execute([$id]);
        $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$lesson) {
            header('Location: /gyaan');
            exit;
        }

        // Fetch associated quiz if any
        $quizStmt = $db->prepare("SELECT * FROM quizzes WHERE module_id = ? AND status = 'published' LIMIT 1");
        $quizStmt->execute([$lesson['module_id']]);
        $quiz = $quizStmt->fetch(PDO::FETCH_ASSOC);

        // Fetch next lesson in order
        $nextStmt = $db->prepare("SELECT id, title FROM learning_lessons WHERE module_id = ? AND id > ? AND status = 'published' ORDER BY id ASC LIMIT 1");
        $nextStmt->execute([$lesson['module_id'], $id]);
        $nextLesson = $nextStmt->fetch(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/gyaan/lesson.php';
    }

    public static function completeLesson(int $id): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            echo json_encode(['success' => false, 'error' => 'Authentication required']);
            exit;
        }

        $db = Database::getConnection();
        $now = date('Y-m-d H:i:s');

        $stmt = $db->prepare("INSERT INTO learning_progress (user_id, lesson_id, status, completed_at) 
            VALUES (?, ?, 'completed', ?)
            ON CONFLICT(user_id, lesson_id) DO UPDATE SET status = 'completed', completed_at = ?");
        $stmt->execute([$user['id'], $id, $now, $now]);

        // Check if user earned 'cyber_beginner' badge
        $badgeId = $db->query("SELECT id FROM badges WHERE code = 'cyber_beginner'")->fetchColumn();
        if ($badgeId) {
            $db->prepare("INSERT OR IGNORE INTO user_badges (user_id, badge_id, awarded_at) VALUES (?, ?, ?)")
                ->execute([$user['id'], $badgeId, $now]);
        }

        // Check total completed
        $completedCount = (int)$db->query("SELECT count(*) FROM learning_progress WHERE user_id = {$user['id']} AND status = 'completed'")->fetchColumn();
        if ($completedCount >= 5) {
            $champBadge = $db->query("SELECT id FROM badges WHERE code = 'digital_guardian'")->fetchColumn();
            if ($champBadge) {
                $db->prepare("INSERT OR IGNORE INTO user_badges (user_id, badge_id, awarded_at) VALUES (?, ?, ?)")
                    ->execute([$user['id'], $champBadge, $now]);
            }
        }

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'completed_count' => $completedCount]);
            exit;
        }

        header("Location: /gyaan/lesson/{$id}");
        exit;
    }

    public static function viewQuiz(int $id): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT q.*, m.title as module_title FROM quizzes q JOIN learning_modules m ON q.module_id = m.id WHERE q.id = ?");
        $stmt->execute([$id]);
        $quiz = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$quiz) {
            header('Location: /gyaan');
            exit;
        }

        $qStmt = $db->prepare("SELECT id, question_text, options_json, points FROM quiz_questions WHERE quiz_id = ? ORDER BY id ASC");
        $qStmt->execute([$id]);
        $questions = $qStmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/gyaan/quiz.php';
    }

    public static function submitQuiz(int $id): void {
        $user = AuthController::getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
        $stmt->execute([$id]);
        $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalPoints = 0;
        $earnedPoints = 0;
        $feedback = [];

        foreach ($questions as $q) {
            $totalPoints += $q['points'];
            $submitted = $_POST['question_' . $q['id']] ?? '';
            $isCorrect = (strtoupper($submitted) === strtoupper($q['correct_option']));
            if ($isCorrect) {
                $earnedPoints += $q['points'];
            }
            $feedback[$q['id']] = [
                'correct' => $isCorrect,
                'correct_option' => $q['correct_option'],
                'explanation' => $q['explanation']
            ];
        }

        $scorePct = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100) : 0;
        $now = date('Y-m-d H:i:s');

        // Save attempt
        $ins = $db->prepare("INSERT INTO quiz_attempts (user_id, quiz_id, score, total_score, status, started_at, submitted_at) VALUES (?, ?, ?, ?, 'completed', ?, ?)");
        $ins->execute([$user['id'], $id, $scorePct, 100, $now, $now]);

        // Award badge if score >= 80%
        if ($scorePct >= 80) {
            $badge = $db->query("SELECT id FROM badges WHERE code = 'phishing_detective'")->fetchColumn();
            if ($badge) {
                $db->prepare("INSERT OR IGNORE INTO user_badges (user_id, badge_id, awarded_at) VALUES (?, ?, ?)")
                    ->execute([$user['id'], $badge, $now]);
            }
        }

        $_SESSION['quiz_result_' . $id] = [
            'score' => $scorePct,
            'earned' => $earnedPoints,
            'total' => $totalPoints,
            'feedback' => $feedback
        ];

        header("Location: /gyaan/quiz/{$id}");
        exit;
    }
}
