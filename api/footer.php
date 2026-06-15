<?php
/**
 * SETEC Library — Footer Settings API
 * GET /api/footer.php      → get all footer settings (public)
 * PUT /api/footer.php      → update settings [admin] — body: { about_en, about_km, address_en, ... }
 */

require_once 'config.php';

switch (method()) {
    case 'GET':
        getFooter(); break;
    case 'PUT': case 'POST':
        requireAdmin(); updateFooter(); break;
    default:
        respond(['error' => 'Method not allowed'], 405);
}

function getFooter(): void {
    $stmt = db()->query("SELECT section_key, content_en, content_km FROM footer_settings");
    $rows = $stmt->fetchAll();
    $out  = [];
    foreach ($rows as $r) $out[$r['section_key']] = ['en' => $r['content_en'], 'km' => $r['content_km']];
    respond(['footer' => $out]);
}

function updateFooter(): void {
    $data = bodyJson() ?: $_POST;
    $stmt = db()->prepare("INSERT INTO footer_settings (section_key,content_en,content_km) VALUES (?,?,?) ON DUPLICATE KEY UPDATE content_en=VALUES(content_en), content_km=VALUES(content_km)");

    // Accept flat keys like: about_en, about_km, address_en, address_km, phone_en, phone_km, email_en, email_km, copyright_en, copyright_km
    $keys = ['about', 'address', 'phone', 'email', 'copyright'];
    foreach ($keys as $key) {
        $en = $data["{$key}_en"] ?? null;
        $km = $data["{$key}_km"] ?? null;
        if ($en !== null || $km !== null) {
            $stmt->execute([$key, $en, $km]);
        }
    }
    respond(['message' => 'Footer updated']);
}
