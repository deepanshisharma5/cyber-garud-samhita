<?php
// Cyber Garud Samhita - Front Controller & Central Router

// If using PHP built-in server and file exists, serve it directly
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $fullPath = __DIR__ . $path;
    if ($path !== '/' && file_exists($fullPath) && !is_dir($fullPath)) {
        return false;
    }
}

// Session configuration
$isVercel = (bool)(getenv('VERCEL') ?: getenv('NOW_REGION'));
$sessionPath = $isVercel ? '/tmp/sessions' : (__DIR__ . '/../storage/sessions');
if (!is_dir($sessionPath)) {
    @mkdir($sessionPath, 0755, true);
}
if (is_dir($sessionPath)) {
    @session_save_path($sessionPath);
}
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Autoloader for App namespace
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Ensure Database & Schema are ready
require_once __DIR__ . '/../database/Database.php';
\App\Database\Database::getConnection();

// Parse Request
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');
if (empty($uri)) $uri = '/';

// 1. API v1 Router (/api/v1/...)
if (str_starts_with($uri, '/api/v1')) {
    $endpoint = substr($uri, 7); // Strip '/api/v1'
    \App\Controllers\ApiController::handle($endpoint, $method);
    exit;
}

// 2. Web Application Routes
switch (true) {
    // Home
    case ($uri === '/'):
        $currentUser = \App\Controllers\AuthController::getCurrentUser();
        require __DIR__ . '/../resources/views/home.php';
        break;

    // Authentication
    case ($uri === '/login'):
        if ($method === 'POST') {
            \App\Controllers\AuthController::handleLogin();
        } else {
            require __DIR__ . '/../resources/views/auth/login.php';
        }
        break;

    case ($uri === '/register'):
        if ($method === 'POST') {
            \App\Controllers\AuthController::handleRegister();
        } else {
            require __DIR__ . '/../resources/views/auth/register.php';
        }
        break;

    case ($uri === '/logout'):
        \App\Controllers\AuthController::handleLogout();
        break;

    // Dashboard
    case ($uri === '/dashboard'):
        \App\Controllers\DashboardController::index();
        break;

    // GYAAN Academy
    case ($uri === '/gyaan'):
        \App\Controllers\GyaanController::index();
        break;

    case (preg_match('#^/gyaan/lesson/(\d+)$#', $uri, $m)):
        \App\Controllers\GyaanController::viewLesson((int)$m[1]);
        break;

    case (preg_match('#^/gyaan/lesson/(\d+)/complete$#', $uri, $m)):
        \App\Controllers\GyaanController::completeLesson((int)$m[1]);
        break;

    case (preg_match('#^/gyaan/quiz/(\d+)$#', $uri, $m)):
        \App\Controllers\GyaanController::viewQuiz((int)$m[1]);
        break;

    case (preg_match('#^/gyaan/quiz/(\d+)/submit$#', $uri, $m)):
        \App\Controllers\GyaanController::submitQuiz((int)$m[1]);
        break;

    // DRISHTI Threat Intelligence
    case ($uri === '/drishti'):
        \App\Controllers\DrishtiController::index();
        break;

    case ($uri === '/drishti/email'):
        \App\Controllers\DrishtiController::analyzeEmail();
        break;

    case ($uri === '/drishti/url'):
        \App\Controllers\DrishtiController::analyzeUrl();
        break;

    case ($uri === '/drishti/ip'):
        \App\Controllers\DrishtiController::analyzeIp();
        break;

    // RAKSHA Help Desk
    case ($uri === '/raksha'):
        \App\Controllers\RakshaController::index();
        break;

    case (preg_match('#^/raksha/category/([a-zA-Z0-9_-]+)$#', $uri, $m)):
        \App\Controllers\RakshaController::viewCategory($m[1]);
        break;

    case ($uri === '/raksha/state-directory'):
        \App\Controllers\RakshaController::stateDirectory();
        break;

    case ($uri === '/raksha/helpline-1930'):
        \App\Controllers\RakshaController::helpline1930();
        break;

    // ANVESHAN Digital Forensics
    case ($uri === '/anveshan'):
        \App\Controllers\AnveshanController::index();
        break;

    case ($uri === '/anveshan/case/create'):
        \App\Controllers\AnveshanController::createCase();
        break;

    case (preg_match('#^/anveshan/case/(\d+)$#', $uri, $m)):
        \App\Controllers\AnveshanController::viewCase((int)$m[1]);
        break;

    case (preg_match('#^/anveshan/case/(\d+)/evidence/upload$#', $uri, $m)):
        \App\Controllers\AnveshanController::uploadEvidence((int)$m[1]);
        break;

    case (preg_match('#^/anveshan/evidence/(\d+)/verify$#', $uri, $m)):
        \App\Controllers\AnveshanController::verifyEvidence((int)$m[1]);
        break;

    case (preg_match('#^/anveshan/case/(\d+)/report$#', $uri, $m)):
        \App\Controllers\AnveshanController::generateReport((int)$m[1]);
        break;

    case (preg_match('#^/anveshan/report/(\d+)$#', $uri, $m)):
        \App\Controllers\AnveshanController::viewReport((int)$m[1]);
        break;

    // CyberSaathi Assistant
    case ($uri === '/cybersaathi'):
        \App\Controllers\CyberSaathiController::index();
        break;

    case ($uri === '/cybersaathi/send'):
        \App\Controllers\CyberSaathiController::sendMessage();
        break;

    case ($uri === '/cybersaathi/analyze'):
        \App\Controllers\CyberSaathiController::analyzeMessage();
        break;

    // Certifications Hub
    case ($uri === '/certifications'):
        \App\Controllers\CertificationsController::index();
        break;

    // Interactive Toolkit
    case ($uri === '/toolkit'):
        \App\Controllers\ToolkitController::index();
        break;

    case ($uri === '/toolkit/scan-url'):
        \App\Controllers\ToolkitController::scanUrl();
        break;

    case ($uri === '/toolkit/calculate-hash'):
        \App\Controllers\ToolkitController::calculateHash();
        break;

    // Quizzes & Gamification
    case ($uri === '/gamification'):
        \App\Controllers\GamificationController::index();
        break;

    case ($uri === '/gamification/certificate'):
        \App\Controllers\GamificationController::generateCertificate();
        break;

    // Security Alerts
    case ($uri === '/alerts'):
        \App\Controllers\AlertsController::index();
        break;

    // Administration
    case ($uri === '/admin'):
        \App\Controllers\AdminController::index();
        break;

    case ($uri === '/admin/lessons/create'):
        \App\Controllers\AdminController::createLesson();
        break;

    case ($uri === '/admin/roles/update'):
        \App\Controllers\AdminController::updateRole();
        break;

    // Search
    case ($uri === '/search'):
        \App\Controllers\SearchController::search();
        break;

    // Fallback: 404
    default:
        http_response_code(404);
        $pageTitle = "404 Page Not Found | Cyber Garud Samhita";
        $currentUser = \App\Controllers\AuthController::getCurrentUser();
        require __DIR__ . '/../resources/views/layouts/header.php';
        require __DIR__ . '/../resources/views/layouts/navbar.php';
        echo '<div class="container py-5 text-center"><div class="cgs-card p-5"><i class="bi bi-shield-x display-1 text-danger mb-3 d-block"></i><h2>404 - Page Not Found</h2><p class="text-muted">The requested cybersecurity resource or page does not exist.</p><a href="/" class="btn btn-cgs-primary mt-3">Return to Portal Home</a></div></div>';
        require __DIR__ . '/../resources/views/layouts/footer.php';
        break;
}
