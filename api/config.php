<?php
/**
 * SETEC Library — API Config
 * Shared DB connection, CORS, session, and helper functions.
 */

// ─── Database credentials ────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'setec_library');
// ────────────────────────────────────────────────────────────────────────────

define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('UPLOAD_URL', '/setec-library/uploads/');  // Adjust to your base path

// CORS + JSON headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

session_start();

// ─── DB singleton ────────────────────────────────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        } catch (PDOException $e) {
            respond(['error' => 'DB error: ' . $e->getMessage()], 500);
        }
    }
    return $pdo;
}

// ─── Response helper ─────────────────────────────────────────────────────────
function respond(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

// ─── Auth guards ─────────────────────────────────────────────────────────────
function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function requireAuth(): void {
    if (!currentUser()) respond(['error' => 'Login required'], 401);
}

function requireAdmin(): void {
    $u = currentUser();
    if (!$u || $u['role'] !== 'admin') respond(['error' => 'Admin access required'], 403);
}

// ─── File upload helper ───────────────────────────────────────────────────────
function uploadFile(array $file, string $subDir, array $allowedMime): string {
    if ($file['error'] !== UPLOAD_ERR_OK) respond(['error' => 'Upload error code ' . $file['error']], 400);

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowedMime, true)) respond(['error' => "File type not allowed: $mime"], 400);

    $ext   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $name  = uniqid('', true) . '_' . time() . '.' . $ext;
    $dir   = UPLOAD_DIR . $subDir . '/';

    if (!is_dir($dir)) mkdir($dir, 0755, true);

    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
        respond(['error' => 'Failed to save file'], 500);
    }
    return $name;
}

// ─── Routing helper ───────────────────────────────────────────────────────────
function method(): string {
    // Browsers can't send PUT/DELETE in forms, so allow ?_method=PUT override
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_method'])) {
        return strtoupper($_POST['_method']);
    }
    return $_SERVER['REQUEST_METHOD'];
}

function bodyJson(): array {
    $raw = file_get_contents('php://input');
    return $raw ? (json_decode($raw, true) ?? []) : [];
}
