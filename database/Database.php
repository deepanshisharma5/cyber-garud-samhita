<?php
namespace App\Database;

use PDO;
use Exception;

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $isVercel = (bool)(getenv('VERCEL') ?: getenv('NOW_REGION'));
            $customDbPath = getenv('DB_PATH');

            if ($customDbPath) {
                $dbPath = $customDbPath;
            } elseif ($isVercel) {
                // In Vercel serverless environment, local root is read-only.
                // Copy the pre-seeded sqlite template to writable /tmp
                $bundled = __DIR__ . '/../storage/database/cyber_garud.sqlite';
                $dbPath = '/tmp/cyber_garud.sqlite';
                if (!file_exists($dbPath) && file_exists($bundled)) {
                    @copy($bundled, $dbPath);
                }
            } else {
                $dbPath = __DIR__ . '/../storage/database/cyber_garud.sqlite';
            }

            $dbDir = dirname($dbPath);
            if (!is_dir($dbDir)) {
                @mkdir($dbDir, 0755, true);
            }

            $isNew = !file_exists($dbPath);
            self::$instance = new PDO("sqlite:" . $dbPath);
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$instance->exec("PRAGMA foreign_keys = ON;");

            if ($isNew || filesize($dbPath) < 100) {
                self::initSchema(self::$instance);
                self::seedData(self::$instance);
            }
        }
        return self::$instance;
    }

    public static function initSchema(PDO $pdo): void {
        $sql = <<<SQL
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    public_id TEXT UNIQUE NOT NULL,
    name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    email_verified_at TEXT,
    status TEXT NOT NULL DEFAULT 'active',
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT UNIQUE NOT NULL,
    description TEXT
);

CREATE TABLE IF NOT EXISTS permissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT UNIQUE NOT NULL,
    description TEXT
);

CREATE TABLE IF NOT EXISTS user_roles (
    user_id INTEGER NOT NULL,
    role_id INTEGER NOT NULL,
    assigned_by INTEGER,
    assigned_at TEXT NOT NULL,
    PRIMARY KEY (user_id, role_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS role_permissions (
    role_id INTEGER NOT NULL,
    permission_id INTEGER NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS user_preferences (
    user_id INTEGER PRIMARY KEY,
    language TEXT NOT NULL DEFAULT 'en',
    theme TEXT NOT NULL DEFAULT 'light',
    chat_history_enabled INTEGER NOT NULL DEFAULT 1,
    timezone TEXT NOT NULL DEFAULT 'Asia/Kolkata',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    actor_user_id INTEGER,
    action TEXT NOT NULL,
    resource_type TEXT,
    resource_id TEXT,
    ip_truncated TEXT,
    request_id TEXT,
    metadata TEXT,
    occurred_at TEXT NOT NULL,
    FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS learning_modules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT UNIQUE NOT NULL,
    title TEXT NOT NULL,
    level INTEGER NOT NULL DEFAULT 1,
    description TEXT,
    target_audience TEXT,
    status TEXT NOT NULL DEFAULT 'published',
    published_at TEXT,
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS learning_lessons (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    module_id INTEGER NOT NULL,
    title TEXT NOT NULL,
    introduction TEXT,
    content TEXT NOT NULL,
    estimated_duration INTEGER DEFAULT 10,
    video_url TEXT,
    dos_donts TEXT,
    safety_checklist TEXT,
    sort_order INTEGER DEFAULT 0,
    status TEXT NOT NULL DEFAULT 'published',
    created_at TEXT NOT NULL,
    FOREIGN KEY (module_id) REFERENCES learning_modules(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS learning_resources (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    lesson_id INTEGER,
    title TEXT NOT NULL,
    url TEXT NOT NULL,
    source_name TEXT NOT NULL,
    resource_type TEXT DEFAULT 'guide',
    verified_at TEXT,
    status TEXT NOT NULL DEFAULT 'verified',
    FOREIGN KEY (lesson_id) REFERENCES learning_lessons(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS learning_progress (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    lesson_id INTEGER NOT NULL,
    status TEXT NOT NULL DEFAULT 'completed',
    completed_at TEXT NOT NULL,
    UNIQUE(user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES learning_lessons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS quizzes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    module_id INTEGER,
    title TEXT NOT NULL,
    description TEXT,
    passing_score INTEGER DEFAULT 70,
    status TEXT NOT NULL DEFAULT 'published',
    FOREIGN KEY (module_id) REFERENCES learning_modules(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS quiz_questions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quiz_id INTEGER NOT NULL,
    question_text TEXT NOT NULL,
    options_json TEXT NOT NULL,
    correct_option TEXT NOT NULL,
    explanation TEXT,
    points INTEGER DEFAULT 10,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS quiz_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    quiz_id INTEGER NOT NULL,
    score REAL,
    total_score REAL,
    status TEXT NOT NULL DEFAULT 'completed',
    started_at TEXT NOT NULL,
    submitted_at TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS badges (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT UNIQUE NOT NULL,
    name TEXT NOT NULL,
    description TEXT,
    icon TEXT,
    points INTEGER DEFAULT 50
);

CREATE TABLE IF NOT EXISTS user_badges (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    badge_id INTEGER NOT NULL,
    awarded_at TEXT NOT NULL,
    UNIQUE(user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cybercrime_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT UNIQUE NOT NULL,
    name TEXT NOT NULL,
    description TEXT,
    severity TEXT DEFAULT 'high',
    urgency_guidance TEXT,
    status TEXT NOT NULL DEFAULT 'published'
);

CREATE TABLE IF NOT EXISTS countries (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    country_name TEXT NOT NULL,
    country_code TEXT UNIQUE NOT NULL
);

CREATE TABLE IF NOT EXISTS states (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    country_id INTEGER NOT NULL,
    state_name TEXT NOT NULL,
    state_code TEXT NOT NULL,
    FOREIGN KEY (country_id) REFERENCES countries(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cyber_cells (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    country_id INTEGER NOT NULL,
    state_id INTEGER NOT NULL,
    district TEXT,
    department TEXT,
    name TEXT NOT NULL,
    official_website TEXT,
    contact_number TEXT,
    email TEXT,
    address TEXT,
    source_url TEXT,
    last_verified_at TEXT,
    status TEXT NOT NULL DEFAULT 'verified',
    FOREIGN KEY (country_id) REFERENCES countries(id) ON DELETE CASCADE,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cybercrime_resources (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER,
    jurisdiction TEXT DEFAULT 'India',
    title TEXT NOT NULL,
    description TEXT,
    official_url TEXT,
    helpline_number TEXT,
    source_name TEXT NOT NULL,
    last_verified_at TEXT,
    status TEXT NOT NULL DEFAULT 'verified',
    FOREIGN KEY (category_id) REFERENCES cybercrime_categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS investigations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    public_id TEXT UNIQUE NOT NULL,
    owner_user_id INTEGER NOT NULL,
    assigned_to INTEGER,
    title TEXT NOT NULL,
    description TEXT,
    investigation_type TEXT NOT NULL DEFAULT 'email',
    status TEXT NOT NULL DEFAULT 'open',
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    FOREIGN KEY (owner_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS investigation_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    investigation_id INTEGER NOT NULL,
    actor_id INTEGER,
    event_type TEXT NOT NULL,
    details_json TEXT,
    occurred_at TEXT NOT NULL,
    FOREIGN KEY (investigation_id) REFERENCES investigations(id) ON DELETE CASCADE,
    FOREIGN KEY (actor_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS evidence_records (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    investigation_id INTEGER NOT NULL,
    evidence_public_id TEXT UNIQUE NOT NULL,
    source_description TEXT,
    acquisition_method TEXT NOT NULL DEFAULT 'upload',
    original_filename TEXT,
    mime_detected TEXT DEFAULT 'application/octet-stream',
    size_bytes INTEGER NOT NULL DEFAULT 0,
    acquired_at TEXT NOT NULL,
    acquired_by INTEGER NOT NULL,
    status TEXT NOT NULL DEFAULT 'registered',
    created_at TEXT NOT NULL,
    FOREIGN KEY (investigation_id) REFERENCES investigations(id) ON DELETE CASCADE,
    FOREIGN KEY (acquired_by) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS evidence_objects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    evidence_id INTEGER NOT NULL,
    object_role TEXT NOT NULL DEFAULT 'original',
    parent_object_id INTEGER,
    object_key TEXT UNIQUE NOT NULL,
    mime_detected TEXT DEFAULT 'application/octet-stream',
    size_bytes INTEGER NOT NULL DEFAULT 0,
    purpose TEXT,
    created_by INTEGER NOT NULL,
    created_at TEXT NOT NULL,
    immutable INTEGER NOT NULL DEFAULT 1,
    status TEXT NOT NULL DEFAULT 'available',
    FOREIGN KEY (evidence_id) REFERENCES evidence_records(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_object_id) REFERENCES evidence_objects(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS evidence_hashes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    evidence_object_id INTEGER NOT NULL,
    algorithm TEXT NOT NULL DEFAULT 'SHA-256',
    digest TEXT NOT NULL,
    tool_name TEXT DEFAULT 'CyberGarud-ForensicEngine',
    tool_version TEXT DEFAULT '1.0',
    actor_user_id INTEGER,
    purpose TEXT NOT NULL DEFAULT 'acquisition',
    calculated_at TEXT NOT NULL,
    FOREIGN KEY (evidence_object_id) REFERENCES evidence_objects(id) ON DELETE CASCADE,
    FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS chain_of_custody_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    evidence_id INTEGER NOT NULL,
    evidence_object_id INTEGER,
    handler_id INTEGER,
    action TEXT NOT NULL,
    reason TEXT,
    occurred_at TEXT NOT NULL,
    timezone TEXT DEFAULT 'Asia/Kolkata',
    previous_hash TEXT,
    current_hash TEXT,
    storage_location TEXT,
    authorisation_ref TEXT,
    tool_version TEXT,
    event_hash TEXT,
    FOREIGN KEY (evidence_id) REFERENCES evidence_records(id) ON DELETE CASCADE,
    FOREIGN KEY (evidence_object_id) REFERENCES evidence_objects(id) ON DELETE SET NULL,
    FOREIGN KEY (handler_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS evidence_access_records (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    evidence_object_id INTEGER NOT NULL,
    actor_user_id INTEGER,
    action TEXT NOT NULL,
    reason TEXT,
    request_id TEXT,
    authorisation_ref TEXT,
    occurred_at TEXT NOT NULL,
    FOREIGN KEY (evidence_object_id) REFERENCES evidence_objects(id) ON DELETE CASCADE,
    FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS analysis_jobs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    public_id TEXT UNIQUE NOT NULL,
    investigation_id INTEGER,
    evidence_object_id INTEGER,
    input_storage_key TEXT,
    submitted_by INTEGER NOT NULL,
    engine_code TEXT NOT NULL DEFAULT 'threattrace',
    engine_version_requested TEXT,
    idempotency_key TEXT,
    status TEXT NOT NULL DEFAULT 'queued',
    attempt_count INTEGER DEFAULT 0,
    submitted_at TEXT NOT NULL,
    started_at TEXT,
    completed_at TEXT,
    safe_error_code TEXT,
    request_id TEXT,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    FOREIGN KEY (investigation_id) REFERENCES investigations(id) ON DELETE CASCADE,
    FOREIGN KEY (evidence_object_id) REFERENCES evidence_objects(id) ON DELETE SET NULL,
    FOREIGN KEY (submitted_by) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS analysis_results (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    analysis_job_id INTEGER UNIQUE NOT NULL,
    engine_code TEXT NOT NULL,
    engine_version TEXT,
    outcome TEXT NOT NULL DEFAULT 'completed',
    result_json TEXT,
    provenance_json TEXT,
    created_at TEXT NOT NULL,
    FOREIGN KEY (analysis_job_id) REFERENCES analysis_jobs(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS threat_indicators (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    analysis_result_id INTEGER NOT NULL,
    indicator_type TEXT NOT NULL,
    indicator_value TEXT NOT NULL,
    source TEXT NOT NULL,
    confidence TEXT DEFAULT 'high',
    first_seen TEXT,
    FOREIGN KEY (analysis_result_id) REFERENCES analysis_results(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS investigation_reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    investigation_id INTEGER NOT NULL,
    created_by INTEGER NOT NULL,
    title TEXT NOT NULL,
    object_key TEXT NOT NULL,
    sha256 TEXT NOT NULL,
    version INTEGER DEFAULT 1,
    summary_json TEXT,
    created_at TEXT NOT NULL,
    FOREIGN KEY (investigation_id) REFERENCES investigations(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS chat_sessions (
    id TEXT PRIMARY KEY,
    user_id INTEGER,
    session_title TEXT,
    language TEXT DEFAULT 'en',
    retention_expires_at TEXT,
    created_at TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS chat_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    session_id TEXT NOT NULL,
    sender TEXT NOT NULL,
    content TEXT NOT NULL,
    classification TEXT,
    created_at TEXT NOT NULL,
    FOREIGN KEY (session_id) REFERENCES chat_sessions(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS course_providers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    provider_name TEXT NOT NULL,
    official_website TEXT,
    country TEXT DEFAULT 'India',
    description TEXT,
    verification_date TEXT
);

CREATE TABLE IF NOT EXISTS courses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    provider_id INTEGER NOT NULL,
    title TEXT NOT NULL,
    category TEXT,
    skill_level TEXT DEFAULT 'Beginner',
    duration TEXT,
    cost_information TEXT DEFAULT 'Free',
    certification_available INTEGER DEFAULT 1,
    official_url TEXT NOT NULL,
    prerequisites TEXT,
    verified_at TEXT,
    status TEXT NOT NULL DEFAULT 'published',
    FOREIGN KEY (provider_id) REFERENCES course_providers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS certifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    course_id INTEGER,
    issuer TEXT NOT NULL,
    name TEXT NOT NULL,
    credential_type TEXT DEFAULT 'external',
    official_url TEXT,
    verified_at TEXT,
    status TEXT NOT NULL DEFAULT 'published',
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS security_alerts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    body TEXT NOT NULL,
    severity TEXT NOT NULL DEFAULT 'High',
    category TEXT NOT NULL DEFAULT 'Advisory',
    source_name TEXT NOT NULL,
    source_url TEXT,
    alert_type TEXT DEFAULT 'official',
    published_at TEXT NOT NULL,
    verified_at TEXT,
    expires_at TEXT,
    status TEXT NOT NULL DEFAULT 'published'
);

CREATE TABLE IF NOT EXISTS user_notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    type TEXT NOT NULL,
    title TEXT NOT NULL,
    message TEXT NOT NULL,
    payload_json TEXT,
    is_read INTEGER NOT NULL DEFAULT 0,
    read_at TEXT,
    created_at TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS content_revisions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    content_type TEXT NOT NULL,
    content_id INTEGER NOT NULL,
    version INTEGER NOT NULL DEFAULT 1,
    editor_id INTEGER,
    change_summary TEXT,
    created_at TEXT NOT NULL,
    FOREIGN KEY (editor_id) REFERENCES users(id) ON DELETE SET NULL
);
SQL;
        $pdo->exec($sql);
    }

    public static function seedData(PDO $pdo): void {
        require_once __DIR__ . '/seeders/DatabaseSeeder.php';
        \DatabaseSeeder::run($pdo);
    }
}
