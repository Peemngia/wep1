<?php
// ส่งค่าเพลงและรูปพื้นหลังให้ services/js/bgm.js (ตั้งค่าได้จากหน้า admin.php (แท็บ พื้นหลัง & เพลง))
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/../db.php';

$st = json_read('settings.json');
$colorPrimary = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($st['color_primary'] ?? '')) ? strtolower((string)$st['color_primary']) : '#39c3fe';
$colorSecondary = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($st['color_secondary'] ?? '')) ? strtolower((string)$st['color_secondary']) : '#0d99ff';

echo json_encode([
    'enabled'    => (int)($st['music_enabled'] ?? 1) === 1,
    'url'        => preg_match('#^https://(?:www\.)?(?:youtube\.com|youtu\.be)/#i', (string)($st['music_url'] ?? '')) ? (string)$st['music_url'] : '',
    'volume'     => (float)($st['music_volume'] ?? 0.5),
    'title'      => (string)($st['music_title'] ?? 'เพลงพื้นหลัง'),
    'bg_url'     => (string)($st['bg_url'] ?? ''),
    'bg_overlay' => (float)($st['bg_overlay'] ?? 0.6),
    'color_primary' => $colorPrimary,
    'color_secondary' => $colorSecondary,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
