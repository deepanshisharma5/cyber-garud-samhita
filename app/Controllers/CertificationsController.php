<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class CertificationsController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $level = trim($_GET['level'] ?? '');
        $cost = trim($_GET['cost'] ?? '');
        $providerType = trim($_GET['type'] ?? '');
        $search = trim($_GET['q'] ?? '');

        $sql = "SELECT c.*, p.provider_name, p.official_website as provider_website, p.country 
            FROM courses c
            JOIN course_providers p ON c.provider_id = p.id
            WHERE c.status = 'published'";
        
        $params = [];
        if (!empty($level)) {
            $sql .= " AND c.skill_level = ?";
            $params[] = $level;
        }
        if ($cost === 'free') {
            $sql .= " AND c.cost_information LIKE '%Free%'";
        } elseif ($cost === 'paid') {
            $sql .= " AND c.cost_information NOT LIKE '%Free%'";
        }
        if ($providerType === 'india') {
            $sql .= " AND p.country = 'India'";
        } elseif ($providerType === 'international') {
            $sql .= " AND p.country = 'International'";
        }
        if (!empty($search)) {
            $sql .= " AND (c.title LIKE ? OR p.provider_name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= " ORDER BY c.id ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $providers = $db->query("SELECT * FROM course_providers ORDER BY provider_name ASC")->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/certifications/index.php';
    }
}
