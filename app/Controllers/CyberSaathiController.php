<?php
namespace App\Controllers;

use App\Services\AI\CyberSaathiService;
use App\Database\Database;
use PDO;

class CyberSaathiController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        $db = Database::getConnection();

        $recentChats = [];
        if ($user) {
            $stmt = $db->prepare("SELECT * FROM chat_sessions WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
            $stmt->execute([$user['id']]);
            $recentChats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require __DIR__ . '/../../resources/views/cybersaathi/index.php';
    }

    public static function sendMessage(): void {
        $user = AuthController::getCurrentUser();
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $message = trim($input['message'] ?? '');
        $language = trim($input['language'] ?? 'en');
        $sessionId = trim($input['session_id'] ?? '') ?: null;

        if (empty($message)) {
            echo json_encode(['success' => false, 'error' => 'Message cannot be empty.']);
            exit;
        }

        $userId = $user['id'] ?? null;
        $result = CyberSaathiService::processMessage($message, $language, $userId, $sessionId);

        echo json_encode([
            'success' => true,
            'data' => $result
        ]);
        exit;
    }

    public static function analyzeMessage(): void {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $message = trim($input['message'] ?? '');

        if (empty($message)) {
            echo json_encode(['success' => false, 'error' => 'Please provide message text to analyze.']);
            exit;
        }

        $result = CyberSaathiService::analyzeSuspiciousMessage($message);
        echo json_encode([
            'success' => true,
            'data' => $result
        ]);
        exit;
    }
}
