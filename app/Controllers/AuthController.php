<?php
namespace App\Controllers;

use App\Database\Database;
use PDO;

class AuthController {
    public static function initSession(): void {
        if (session_status() === PHP_SESSION_NONE) {
            $isVercel = (bool)(getenv('VERCEL') ?: getenv('NOW_REGION'));
            $sessionPath = $isVercel ? '/tmp/sessions' : (__DIR__ . '/../../storage/sessions');
            if (!is_dir($sessionPath)) {
                @mkdir($sessionPath, 0755, true);
            }
            if (is_dir($sessionPath) && is_writable($sessionPath)) {
                @session_save_path($sessionPath);
            }
            @session_start();
        }
    }

    public static function getCurrentUser(): ?array {
        self::initSession();
        if (!empty($_SESSION['user_id'])) {
            return [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Citizen User',
                'email' => $_SESSION['user_email'] ?? '',
                'role' => $_SESSION['user_role'] ?? 'registered_user',
                'theme' => $_SESSION['user_theme'] ?? 'light'
            ];
        }
        return null;
    }

    public static function handleLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['flash_error'] = 'Please enter both email address and password.';
            header('Location: /login');
            exit;
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT u.*, r.name as role_name 
            FROM users u
            LEFT JOIN user_roles ur ON u.id = ur.user_id
            LEFT JOIN roles r ON ur.role_id = r.id
            WHERE u.email = ? AND u.status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            self::initSession();
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role_name'] ?: 'registered_user';

            // Fetch theme preference
            $pref = $db->query("SELECT theme FROM user_preferences WHERE user_id = {$user['id']}")->fetchColumn();
            $_SESSION['user_theme'] = $pref ?: 'light';

            // Audit log
            $db->prepare("INSERT INTO audit_logs (actor_user_id, action, occurred_at) VALUES (?, 'user_login', datetime('now'))")
                ->execute([$user['id']]);

            $_SESSION['flash_success'] = "Welcome back, {$user['name']}!";
            header('Location: /dashboard');
            exit;
        }

        $_SESSION['flash_error'] = 'Invalid credentials. Please verify your email and password.';
        header('Location: /login');
        exit;
    }

    public static function handleRegister(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /register');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        if (strlen($name) < 2) {
            $_SESSION['flash_error'] = 'Full name must be at least 2 characters.';
            header('Location: /register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Please provide a valid email address.';
            header('Location: /register');
            exit;
        }

        if (strlen($password) < 8) {
            $_SESSION['flash_error'] = 'Password must be at least 8 characters long.';
            header('Location: /register');
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['flash_error'] = 'Password confirmation does not match.';
            header('Location: /register');
            exit;
        }

        $db = Database::getConnection();

        // Check unique
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $_SESSION['flash_error'] = 'An account with this email address already exists.';
            header('Location: /register');
            exit;
        }

        $now = date('Y-m-d H:i:s');
        $publicId = 'usr_' . bin2hex(random_bytes(8));
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $ins = $db->prepare("INSERT INTO users (public_id, name, email, password_hash, email_verified_at, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'active', ?, ?)");
        $ins->execute([$publicId, $name, $email, $hash, $now, $now, $now]);
        $newId = $db->lastInsertId();

        // Assign registered_user role
        $roleId = $db->query("SELECT id FROM roles WHERE name = 'registered_user'")->fetchColumn() ?: 5;
        $db->prepare("INSERT INTO user_roles (user_id, role_id, assigned_at) VALUES (?, ?, ?)")
            ->execute([$newId, $roleId, $now]);

        // Default preferences
        $db->prepare("INSERT INTO user_preferences (user_id, language, theme, timezone) VALUES (?, 'en', 'light', 'Asia/Kolkata')")
            ->execute([$newId]);

        // Audit log
        $db->prepare("INSERT INTO audit_logs (actor_user_id, action, occurred_at) VALUES (?, 'user_registered', ?)")
            ->execute([$newId, $now]);

        // Award first beginner badge
        $badgeId = $db->query("SELECT id FROM badges WHERE code = 'cyber_beginner'")->fetchColumn();
        if ($badgeId) {
            $db->prepare("INSERT OR IGNORE INTO user_badges (user_id, badge_id, awarded_at) VALUES (?, ?, ?)")
                ->execute([$newId, $badgeId, $now]);
        }

        self::initSession();
        $_SESSION['user_id'] = $newId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'registered_user';
        $_SESSION['user_theme'] = 'light';
        $_SESSION['flash_success'] = 'Account created successfully! Welcome to Cyber Garud Samhita.';

        header('Location: /dashboard');
        exit;
    }

    public static function handleLogout(): void {
        self::initSession();
        if (!empty($_SESSION['user_id'])) {
            $db = Database::getConnection();
            $db->prepare("INSERT INTO audit_logs (actor_user_id, action, occurred_at) VALUES (?, 'user_logout', datetime('now'))")
                ->execute([$_SESSION['user_id']]);
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        session_destroy();
        header('Location: /');
        exit;
    }
}
