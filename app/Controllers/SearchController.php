<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class SearchController {
    public static function search(): void {
        $user = AuthController::getCurrentUser();
        $query = trim($_GET['q'] ?? '');

        $results = [
            'gyaan' => [],
            'raksha' => [],
            'alerts' => [],
            'courses' => []
        ];

        if (!empty($query)) {
            $db = Database::getConnection();
            $term = "%{$query}%";

            // 1. GYAAN lessons
            $stmt = $db->prepare("SELECT l.id, l.title, l.introduction, m.title as module_title 
                FROM learning_lessons l 
                JOIN learning_modules m ON l.module_id = m.id 
                WHERE l.title LIKE ? OR l.content LIKE ? OR l.introduction LIKE ? LIMIT 6");
            $stmt->execute([$term, $term, $term]);
            $results['gyaan'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 2. RAKSHA categories & resources
            $stmt = $db->prepare("SELECT slug, name, description, urgency_guidance 
                FROM cybercrime_categories 
                WHERE name LIKE ? OR description LIKE ? OR urgency_guidance LIKE ? LIMIT 6");
            $stmt->execute([$term, $term, $term]);
            $results['raksha'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 3. Security alerts
            $stmt = $db->prepare("SELECT id, title, body, severity, source_name 
                FROM security_alerts 
                WHERE title LIKE ? OR body LIKE ? LIMIT 4");
            $stmt->execute([$term, $term]);
            $results['alerts'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 4. Courses
            $stmt = $db->prepare("SELECT c.id, c.title, c.skill_level, c.official_url, p.provider_name 
                FROM courses c 
                JOIN course_providers p ON c.provider_id = p.id 
                WHERE c.title LIKE ? OR p.provider_name LIKE ? LIMIT 4");
            $stmt->execute([$term, $term]);
            $results['courses'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require __DIR__ . '/../../resources/views/search/index.php';
    }
}
