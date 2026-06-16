<?php
/**
 * SETEC Library — Download API
 * GET /api/download.php?id=N  → streams PDF (login required)
 */

require_once 'config.php';

// Override JSON header — we're streaming a file
header_remove('Content-Type');

requireAuth();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Content-Type: application/json');
    respond(['error' => 'Book ID required'], 400);
}

$stmt = db()->prepare("SELECT title, pdf_file, pdf_url, status FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header('Content-Type: application/json');
    respond(['error' => 'Book not found'], 404);
}
if ($book['status'] !== 'active') {
    header('Content-Type: application/json');
    respond(['error' => 'Book not available'], 403);
}
if (!$book['pdf_file'] && !$book['pdf_url']) {
    header('Content-Type: application/json');
    respond(['error' => 'No PDF available for this book'], 404);
}

if (!$book['pdf_file'] && $book['pdf_url']) {
    $url = trim($book['pdf_url']);
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        header('Content-Type: application/json');
        respond(['error' => 'Invalid PDF URL for this book'], 400);
    }

    db()->prepare("UPDATE books SET downloads = downloads + 1 WHERE id=?")->execute([$id]);
    header('Location: ' . $url, true, 302);
    exit();
}

$filePath = UPLOAD_DIR . 'books/' . $book['pdf_file'];
if (!file_exists($filePath)) {
    header('Content-Type: application/json');
    respond(['error' => 'File not found on server'], 404);
}

// Increment downloads
db()->prepare("UPDATE books SET downloads = downloads + 1 WHERE id=?")->execute([$id]);

// Stream file
$safeTitle = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $book['title']);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $safeTitle . '.pdf"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-cache');
readfile($filePath);
exit();
