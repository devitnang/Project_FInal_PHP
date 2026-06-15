<?php
/**
 * SETEC Library — Social Media Links API
 * GET    /api/social.php              → list all links (public)
 * POST   /api/social.php              → create a new link [admin]
 * PUT    /api/social.php?id=N         → update a link [admin]
 * DELETE /api/social.php?id=N         → delete a link [admin]
 * POST   /api/social.php?action=reorder → update sort_order [admin]
 */

require_once 'config.php';

// Ensure table exists
db()->exec("CREATE TABLE IF NOT EXISTS `social_links` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `platform`    VARCHAR(60)  NOT NULL,
    `icon`        VARCHAR(80)  NOT NULL,
    `url`         VARCHAR(500) NOT NULL,
    `color`       VARCHAR(20)  NOT NULL DEFAULT '#1877f2',
    `sort_order`  INT          NOT NULL DEFAULT 0,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Seed defaults if empty
$cnt = db()->query("SELECT COUNT(*) FROM social_links")->fetchColumn();
if ($cnt == 0) {
    $defaults = [
        ['Facebook',  'fa-brands fa-facebook-f',  'https://facebook.com',  '#1877f2', 1],
        ['GitHub',    'fa-brands fa-github',       'https://github.com',    '#24292e', 2],
        ['Instagram', 'fa-brands fa-instagram',    'https://instagram.com', '#e1306c', 3],
        ['LinkedIn',  'fa-brands fa-linkedin-in',  'https://linkedin.com',  '#0077b5', 4],
        ['Twitter',   'fa-brands fa-twitter',      'https://twitter.com',   '#1da1f2', 5],
        ['YouTube',   'fa-brands fa-youtube',      'https://youtube.com',   '#ff0000', 6],
    ];
    $stmt = db()->prepare("INSERT INTO social_links (platform,icon,url,color,sort_order) VALUES (?,?,?,?,?)");
    foreach ($defaults as $r) $stmt->execute($r);
}

$method = method();
$action = $_GET['action'] ?? '';
$id     = (int)($_GET['id'] ?? 0);

switch ($method) {
    case 'GET':
        getLinks(); break;
    case 'POST':
        requireAdmin();
        if ($action === 'reorder') reorderLinks();
        else createLink();
        break;
    case 'PUT':
        requireAdmin(); updateLink($id); break;
    case 'DELETE':
        requireAdmin(); deleteLink($id); break;
    default:
        respond(['error' => 'Method not allowed'], 405);
}

function getLinks(): void {
    $rows = db()->query("SELECT * FROM social_links ORDER BY sort_order ASC, id ASC")->fetchAll();
    respond(['links' => $rows]);
}

function createLink(): void {
    $d = bodyJson() ?: $_POST;
    $platform = trim($d['platform'] ?? '');
    $icon     = trim($d['icon']     ?? '');
    $url      = trim($d['url']      ?? '');
    $color    = trim($d['color']    ?? '#1877f2');
    $is_active= isset($d['is_active']) ? (int)$d['is_active'] : 1;

    if (!$platform || !$icon || !$url) respond(['error' => 'platform, icon, url required'], 422);

    $sort = (int)db()->query("SELECT COALESCE(MAX(sort_order),0)+1 FROM social_links")->fetchColumn();
    $stmt = db()->prepare("INSERT INTO social_links (platform,icon,url,color,sort_order,is_active) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$platform, $icon, $url, $color, $sort, $is_active]);
    respond(['message' => 'Created', 'id' => (int)db()->lastInsertId()], 201);
}

function updateLink(int $id): void {
    if (!$id) respond(['error' => 'id required'], 422);
    $d = bodyJson() ?: $_POST;
    $fields = []; $vals = [];
    foreach (['platform','icon','url','color','is_active','sort_order'] as $f) {
        if (isset($d[$f])) { $fields[] = "$f=?"; $vals[] = $d[$f]; }
    }
    if (!$fields) respond(['error' => 'Nothing to update'], 422);
    $vals[] = $id;
    db()->prepare("UPDATE social_links SET " . implode(',', $fields) . " WHERE id=?")->execute($vals);
    respond(['message' => 'Updated']);
}

function deleteLink(int $id): void {
    if (!$id) respond(['error' => 'id required'], 422);
    db()->prepare("DELETE FROM social_links WHERE id=?")->execute([$id]);
    respond(['message' => 'Deleted']);
}

function reorderLinks(): void {
    $d = bodyJson();
    $order = $d['order'] ?? [];
    if (!is_array($order)) respond(['error' => 'order must be array'], 422);
    $stmt = db()->prepare("UPDATE social_links SET sort_order=? WHERE id=?");
    foreach ($order as $i => $linkId) {
        $stmt->execute([$i + 1, (int)$linkId]);
    }
    respond(['message' => 'Reordered']);
}
