<?php
/**
 * SETEC Library — Stream PDF for inline viewing
 * GET /api/view.php?id=N
 *
 * Supports HTTP Range requests (RFC 7233) so the browser's PDF viewer
 * can seek/jump pages instantly without downloading the whole file.
 */
session_start();

// ─── Auth guard ───────────────────────────────────────────────────────────────
if (!isset($_SESSION['user'])) {
    $base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    header('Location: ' . $base . '/index.php?auth=1');
    exit();
}

// ─── DB ───────────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'setec_library');
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

// ─── Validate ID ──────────────────────────────────────────────────────────────
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { http_response_code(400); exit('Bad request'); }

// ─── Fetch book ───────────────────────────────────────────────────────────────
$stmt = db()->prepare("SELECT title, pdf_file, status FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book || $book['status'] !== 'active' || !$book['pdf_file']) {
    http_response_code(404); exit('Not found');
}

$filePath = UPLOAD_DIR . 'books/' . $book['pdf_file'];
if (!file_exists($filePath)) {
    http_response_code(404); exit('File not found on server');
}

// ─── Increment views (only on first request, not on range sub-requests) ───────
if (!isset($_SERVER['HTTP_RANGE'])) {
    db()->prepare("UPDATE books SET views = views + 1 WHERE id=?")->execute([$id]);
}

// ─── Prepare file info ────────────────────────────────────────────────────────
$fileSize  = filesize($filePath);
$mtime     = filemtime($filePath);
$etag      = '"' . md5($filePath . $mtime . $fileSize) . '"';
$safeTitle = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $book['title']);

// ─── Cache validation (304 Not Modified) ─────────────────────────────────────
$ifNoneMatch   = $_SERVER['HTTP_IF_NONE_MATCH']   ?? '';
$ifModSince    = $_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? '';
if (($ifNoneMatch && $ifNoneMatch === $etag) ||
    ($ifModSince  && strtotime($ifModSince) >= $mtime)) {
    http_response_code(304);
    exit();
}

// ─── Flush any PHP output buffering ──────────────────────────────────────────
while (ob_get_level()) { ob_end_clean(); }
set_time_limit(0);

// ─── Range request support (HTTP 206 Partial Content) ─────────────────────────
$start = 0;
$end   = $fileSize - 1;
$statusCode = 200;

if (isset($_SERVER['HTTP_RANGE'])) {
    // Parse: bytes=START-END
    if (preg_match('/bytes=(\d*)-(\d*)/i', $_SERVER['HTTP_RANGE'], $m)) {
        $reqStart = $m[1] !== '' ? (int)$m[1] : 0;
        $reqEnd   = $m[2] !== '' ? (int)$m[2] : $fileSize - 1;

        if ($reqStart > $fileSize - 1 || $reqEnd > $fileSize - 1 || $reqStart > $reqEnd) {
            header('HTTP/1.1 416 Range Not Satisfiable');
            header('Content-Range: bytes */' . $fileSize);
            exit();
        }

        $start      = $reqStart;
        $end        = $reqEnd;
        $statusCode = 206;
    }
}

$length = $end - $start + 1;

// ─── Send headers ─────────────────────────────────────────────────────────────
http_response_code($statusCode);
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $safeTitle . '.pdf"');
header('Content-Length: ' . $length);
header('Accept-Ranges: bytes');
header('Content-Range: bytes ' . $start . '-' . $end . '/' . $fileSize);
header('ETag: ' . $etag);
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
header('Cache-Control: private, max-age=86400');
header('X-Content-Type-Options: nosniff');

// ─── Stream the file (chunked for memory efficiency) ─────────────────────────
$fp = fopen($filePath, 'rb');
fseek($fp, $start);

$remaining = $length;
$chunkSize = 1024 * 64; // 64 KB chunks

while ($remaining > 0 && !feof($fp) && !connection_aborted()) {
    $read = min($chunkSize, $remaining);
    echo fread($fp, $read);
    flush();
    $remaining -= $read;
}

fclose($fp);
exit();
