<?php
namespace App\Controllers;

use App\Services\Security\UrlScannerService;

class ToolkitController {
    public static function index(): void {
        $user = AuthController::getCurrentUser();
        require __DIR__ . '/../../resources/views/toolkit/index.php';
    }

    public static function scanUrl(): void {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $url = trim($input['url'] ?? '');

        if (empty($url)) {
            echo json_encode(['valid' => false, 'error' => 'URL cannot be empty.']);
            exit;
        }

        $res = UrlScannerService::scanUrl($url);
        echo json_encode($res);
        exit;
    }

    public static function calculateHash(): void {
        header('Content-Type: application/json');
        if (!empty($_FILES['file']['tmp_name'])) {
            $bytes = file_get_contents($_FILES['file']['tmp_name']);
            $filename = $_FILES['file']['name'];
        } elseif (isset($_POST['text'])) {
            $bytes = $_POST['text'];
            $filename = 'Raw Text';
        } else {
            echo json_encode(['success' => false, 'error' => 'No file or text provided.']);
            exit;
        }

        echo json_encode([
            'success' => true,
            'filename' => htmlspecialchars($filename),
            'size_bytes' => strlen($bytes),
            'sha256' => hash('sha256', $bytes),
            'sha1' => hash('sha1', $bytes),
            'md5' => hash('md5', $bytes)
        ]);
        exit;
    }
}
