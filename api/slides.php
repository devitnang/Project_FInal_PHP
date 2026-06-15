<?php
/**
 * SETEC Library — Slides API
 * GET    /api/slides.php       → list active slides (public)
 * GET    /api/slides.php?all=1 → all slides (admin)
 * POST   /api/slides.php       → create [admin]
 * PUT    /api/slides.php?id=N  → update [admin]
 * DELETE /api/slides.php?id=N  → delete [admin]
 */

require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch (method()) {
    case 'GET':
        getAll(); break;
    case 'POST':
        requireAdmin(); create(); break;
    case 'PUT':
        requireAdmin(); update($id); break;
    case 'DELETE':
        requireAdmin(); remove($id); break;
    default:
        respond(['error' => 'Method not allowed'], 405);
}

function getAll(): void {
    $isAdmin = (currentUser()['role'] ?? '') === 'admin';
    $whereParts = [];
    
    // Status filter
    if (!($isAdmin && isset($_GET['all']))) {
        $whereParts[] = "status='active'";
    }
    
    // Type filter
    $type = $_GET['type'] ?? '';
    if (in_array($type, ['user', 'admin'], true)) {
        $whereParts[] = "type = " . db()->quote($type);
    } else {
        // Default to user side slides if not fetching all as admin
        if (!($isAdmin && isset($_GET['all']))) {
            $whereParts[] = "type = 'user'";
        }
    }
    
    $whereClause = $whereParts ? "WHERE " . implode(' AND ', $whereParts) : "";
    $stmt = db()->query("SELECT * FROM slides $whereClause ORDER BY sort_order ASC");
    respond(['slides' => $stmt->fetchAll()]);
}

function create(): void {
    $en    = trim($_POST['title_en'] ?? '');
    $km    = trim($_POST['title_km'] ?? '');
    $subEn = trim($_POST['subtitle_en'] ?? '');
    $subKm = trim($_POST['subtitle_km'] ?? '');
    $link  = trim($_POST['link'] ?? '');
    $order = (int)($_POST['sort_order'] ?? 0);
    $stat  = in_array($_POST['status'] ?? '', ['active','inactive']) ? $_POST['status'] : 'active';
    $type  = in_array($_POST['type'] ?? '', ['user','admin']) ? $_POST['type'] : 'user';

    $img = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img = uploadFile($_FILES['image'], 'slides', ['image/jpeg','image/png','image/gif','image/webp']);
    }

    db()->prepare("INSERT INTO slides (title_en,title_km,subtitle_en,subtitle_km,image,link,sort_order,status,type) VALUES (?,?, ?,?,?,?,?,?,?)")
        ->execute([$en, $km, $subEn, $subKm, $img, $link, $order, $stat, $type]);
    respond(['message' => 'Slide created', 'id' => db()->lastInsertId()], 201);
}

function update(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);
    $data = !empty($_POST) ? $_POST : bodyJson();

    $sets   = [];
    $params = [];

    foreach (['title_en','title_km','subtitle_en','subtitle_km','link','status','type'] as $f) {
        if (isset($data[$f])) { $sets[] = "$f=?"; $params[] = trim($data[$f]); }
    }
    if (isset($data['sort_order'])) { $sets[] = "sort_order=?"; $params[] = (int)$data['sort_order']; }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img = uploadFile($_FILES['image'], 'slides', ['image/jpeg','image/png','image/gif','image/webp']);
        $sets[] = "image=?"; $params[] = $img;
    }

    if (!$sets) respond(['error' => 'Nothing to update'], 400);
    $params[] = $id;
    db()->prepare("UPDATE slides SET " . implode(',', $sets) . " WHERE id=?")->execute($params);
    respond(['message' => 'Slide updated']);
}

function remove(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);
    $stmt = db()->prepare("SELECT image FROM slides WHERE id=?");
    $stmt->execute([$id]);
    $s = $stmt->fetch();
    if ($s && $s['image']) {
        $path = UPLOAD_DIR . "slides/{$s['image']}";
        if (file_exists($path)) unlink($path);
    }
    db()->prepare("DELETE FROM slides WHERE id=?")->execute([$id]);
    respond(['message' => 'Slide deleted']);
}
