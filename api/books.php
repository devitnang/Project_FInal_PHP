<?php
/**
 * SETEC Library — Books API
 * GET    /api/books.php           → list (params: search, category, limit, offset)
 * GET    /api/books.php?id=N      → single book (increments views)
 * POST   /api/books.php           → create  [admin]
 * PUT    /api/books.php?id=N      → update  [admin]  (use _method=PUT with multipart)
 * DELETE /api/books.php?id=N      → delete  [admin]
 */

require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch (method()) {
    case 'GET':
        $id ? getOne($id) : getAll();
        break;
    case 'POST':
        requireAdmin(); create();
        break;
    case 'PUT':
        requireAdmin(); update($id);
        break;
    case 'DELETE':
        requireAdmin(); remove($id);
        break;
    default:
        respond(['error' => 'Method not allowed'], 405);
}

// ─── List all books ───────────────────────────────────────────────────────────
function getAll(): void {
    $search   = trim($_GET['search'] ?? '');
    $category = isset($_GET['category']) ? (int)$_GET['category'] : null;
    $isAdmin  = (currentUser()['role'] ?? '') === 'admin';
    $maxLimit = $isAdmin ? 200 : 100;
    $limit    = max(1, min($maxLimit, (int)($_GET['limit'] ?? 12)));
    $offset   = max(0, (int)($_GET['offset'] ?? 0));

    $where  = [];
    $params = [];

    // Public users only see active books; admins see all unless filtered
    if (!$isAdmin || !isset($_GET['all'])) {
        $where[] = "b.status = 'active'";
    }

    if ($search) {
        $where[]  = "(b.title LIKE ? OR b.author LIKE ?)";
        $like     = "%$search%";
        $params[] = $like;
        $params[] = $like;
    }
    if ($category) {
        $where[]  = "b.category_id = ?";
        $params[] = $category;
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    // Total count
    $cStmt = db()->prepare("SELECT COUNT(*) FROM books b $whereSQL");
    $cStmt->execute($params);
    $total = (int)$cStmt->fetchColumn();

    // Data — LIMIT/OFFSET are interpolated directly (already cast to int)
    // because PDO::execute() binds them as strings which MySQL may reject
    $dStmt = db()->prepare("
        SELECT b.id, b.title, b.author, b.published_year, b.cover_image,
               b.pdf_file, b.pdf_url, b.status, b.views, b.downloads, b.description, b.created_at,
               c.id AS category_id, c.name_en AS category_en, c.name_km AS category_km
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        $whereSQL
        ORDER BY b.created_at DESC
        LIMIT {$limit} OFFSET {$offset}
    ");
    $dStmt->execute($params);
    $books = $dStmt->fetchAll();

    respond(['books' => $books, 'total' => $total, 'limit' => $limit, 'offset' => $offset]);
}

// ─── Single book ──────────────────────────────────────────────────────────────
function getOne(int $id): void {
    $stmt = db()->prepare("
        SELECT b.*, c.name_en AS category_en, c.name_km AS category_km
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.id = ?
    ");
    $stmt->execute([$id]);
    $book = $stmt->fetch();
    if (!$book) respond(['error' => 'Book not found'], 404);

    db()->prepare("UPDATE books SET views = views + 1 WHERE id = ?")->execute([$id]);
    $book['views']++;

    respond(['book' => $book]);
}

// ─── Create ───────────────────────────────────────────────────────────────────
function create(): void {
    $title  = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    if (!$title || !$author) respond(['error' => 'Title and author are required'], 400);

    $catId  = isset($_POST['category_id']) && $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
    $year   = isset($_POST['published_year']) && $_POST['published_year'] !== '' ? (int)$_POST['published_year'] : null;
    $desc   = trim($_POST['description'] ?? '');
    $pdfUrl = trim($_POST['pdf_url'] ?? '');
    $pdf    = isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0
              ? uploadFile($_FILES['pdf_file'], 'books', ['application/pdf']) : null;
    $cover  = isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === 0
              ? uploadFile($_FILES['cover_image'], 'covers', ['image/jpeg','image/png','image/gif','image/webp']) : null;

    $stmt = db()->prepare("INSERT INTO books (title,author,category_id,published_year,pdf_file,pdf_url,cover_image,description) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([$title, $author, $catId, $year, $pdf, $pdfUrl ?: null, $cover, $desc]);

    respond(['message' => 'Book created', 'id' => db()->lastInsertId()], 201);
}

// ─── Update ───────────────────────────────────────────────────────────────────
function update(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);

    $data   = !empty($_POST) ? $_POST : bodyJson();
    $sets   = [];
    $params = [];

    foreach (['title','author','description','status'] as $f) {
        if (isset($data[$f]) && $data[$f] !== '') {
            $sets[]   = "$f = ?";
            $params[] = trim($data[$f]);
        }
    }
    if (isset($data['category_id'])) {
        $sets[]   = "category_id = ?";
        $params[] = $data['category_id'] !== '' ? (int)$data['category_id'] : null;
    }
    if (isset($data['published_year']) && $data['published_year'] !== '') {
        $sets[]   = "published_year = ?";
        $params[] = (int)$data['published_year'];
    }
    // pdf_url — save when explicitly sent (even empty string means "clear it")
    if (array_key_exists('pdf_url', $data)) {
        $sets[]   = "pdf_url = ?";
        $params[] = trim($data['pdf_url']) ?: null;
    }

    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0) {
        $pdf      = uploadFile($_FILES['pdf_file'], 'books', ['application/pdf']);
        $sets[]   = "pdf_file = ?";
        $params[] = $pdf;
    }
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === 0) {
        $cover    = uploadFile($_FILES['cover_image'], 'covers', ['image/jpeg','image/png','image/gif','image/webp']);
        $sets[]   = "cover_image = ?";
        $params[] = $cover;
    }

    if (!$sets) respond(['error' => 'Nothing to update'], 400);

    $params[] = $id;
    db()->prepare("UPDATE books SET " . implode(', ', $sets) . " WHERE id = ?")->execute($params);
    respond(['message' => 'Book updated']);
}

// ─── Delete ───────────────────────────────────────────────────────────────────
function remove(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);

    $stmt = db()->prepare("SELECT pdf_file, cover_image FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch();

    if ($book) {
        foreach (['pdf_file' => 'books', 'cover_image' => 'covers'] as $col => $dir) {
            if ($book[$col]) {
                $path = UPLOAD_DIR . "$dir/{$book[$col]}";
                if (file_exists($path)) unlink($path);
            }
        }
        db()->prepare("DELETE FROM books WHERE id = ?")->execute([$id]);
    }

    respond(['message' => 'Book deleted']);
}
