<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class AlertsController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $severity = trim($_GET['severity'] ?? '');
        $sql = "SELECT * FROM security_alerts WHERE status = 'published'";
        $params = [];
        if (!empty($severity)) {
            $sql .= " AND severity = ?";
            $params[] = ucfirst(strtolower($severity));
        }
        $sql .= " ORDER BY published_at DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $alerts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../resources/views/alerts/index.php';
    }
}
