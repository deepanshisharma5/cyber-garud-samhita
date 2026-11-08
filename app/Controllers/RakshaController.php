<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class RakshaController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $categories = $db->query("SELECT * FROM cybercrime_categories WHERE status = 'published' ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $govResources = $db->query("SELECT * FROM cybercrime_resources WHERE status = 'verified' ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/raksha/index.php';
    }

    public static function viewCategory(string $slug): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT * FROM cybercrime_categories WHERE slug = ? AND status = 'published'");
        $stmt->execute([$slug]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$category) {
            header('Location: /raksha');
            exit;
        }

        // Fetch related resources
        $resStmt = $db->prepare("SELECT * FROM cybercrime_resources WHERE category_id = ? AND status = 'verified'");
        $resStmt->execute([$category['id']]);
        $resources = $resStmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/raksha/category.php';
    }

    public static function stateDirectory(): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $states = $db->query("SELECT * FROM states ORDER BY state_name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $selectedState = isset($_GET['state_id']) ? (int)$_GET['state_id'] : 1; // Default to UP
        $searchDistrict = trim($_GET['district'] ?? '');

        $sql = "SELECT c.*, s.state_name FROM cyber_cells c JOIN states s ON c.state_id = s.id WHERE 1=1";
        $params = [];
        if ($selectedState > 0) {
            $sql .= " AND c.state_id = ?";
            $params[] = $selectedState;
        }
        if (!empty($searchDistrict)) {
            $sql .= " AND (c.district LIKE ? OR c.name LIKE ?)";
            $params[] = "%{$searchDistrict}%";
            $params[] = "%{$searchDistrict}%";
        }
        $sql .= " ORDER BY c.district ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $cells = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/raksha/state-directory.php';
    }

    public static function helpline1930(): void {
        $user = AuthController::getCurrentUser();
        require __DIR__ . '/../../resources/views/raksha/helpline-1930.php';
    }
}
