<?php
/**
 * SETEC Library — Categories API
 * GET    /api/categories.php       → list all
 * GET    /api/categories.php?id=N  → single
 * POST   /api/categories.php       → create  [admin]
 * PUT    /api/categories.php?id=N  → update  [admin]
 * DELETE /api/categories.php?id=N  → delete  [admin]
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

function getAll(): void {
    $stmt = db()->query("SELECT c.*, (SELECT COUNT(*) FROM books WHERE category_id=c.id AND status='active') AS book_count FROM categories c ORDER BY c.name_en");
    respond(['categories' => $stmt->fetchAll()]);
}

function getOne(int $id): void {
    $stmt = db()->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([$id]);
    $cat = $stmt->fetch();
    if (!$cat) respond(['error' => 'Category not found'], 404);
    respond(['category' => $cat]);
}

function create(): void {
    $data = bodyJson() ?: $_POST;
    $en   = trim($data['name_en'] ?? '');
    $km   = trim($data['name_km'] ?? '');
    if (!$en || !$km) respond(['error' => 'Both name_en and name_km required'], 400);

    $stmt = db()->prepare("INSERT INTO categories (name_en,name_km) VALUES (?,?)");
    $stmt->execute([$en, $km]);
    respond(['message' => 'Category created', 'id' => db()->lastInsertId()], 201);
}

function update(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);
    $data = bodyJson() ?: $_POST;
    $en   = trim($data['name_en'] ?? '');
    $km   = trim($data['name_km'] ?? '');
    if (!$en || !$km) respond(['error' => 'Both name_en and name_km required'], 400);

    db()->prepare("UPDATE categories SET name_en=?, name_km=? WHERE id=?")->execute([$en, $km, $id]);
    respond(['message' => 'Category updated']);
}

function remove(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);
    // Unlink books (set null via FK constraint)
    db()->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
    respond(['message' => 'Category deleted']);
}
