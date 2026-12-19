<?php
session_start();
require_once __DIR__ . '/../../db.php';
header('Content-Type: application/json; charset=utf-8');

function adminCheck() {
    if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'ไม่ได้เข้าสู่ระบบ']); exit; }
    $users = json_read('users.json');
    foreach ($users as $u) {
        if ($u['id'] == $_SESSION['user_id'] && ($u['role'] ?? 0) == 1) return;
    }
    echo json_encode(['status'=>'error','message'=>'ไม่มีสิทธิ์']); exit;
}
adminCheck();

$st = json_read('settings.json');

$st['site_name']       = trim($_POST['site_name'] ?? ($st['site_name'] ?? ''));
$st['logo']            = trim($_POST['logo'] ?? ($st['logo'] ?? ''));
$walletIn = preg_replace('/[^0-9]/', '', $_POST['wallet'] ?? ($st['wallet'] ?? ''));
if ($walletIn !== '' && !preg_match('/^0\d{9}$/', $walletIn)) {
    echo json_encode(['status' => 'error', 'message' => 'เบอร์วอลเลทต้องเป็นตัวเลข 10 หลัก ขึ้นต้นด้วย 0']);
    exit;
}
$st['wallet'] = $walletIn;
$st['facebook']        = trim($_POST['facebook'] ?? ($st['facebook'] ?? ''));
$st['discord_webhook'] = trim($_POST['discord_webhook'] ?? ($st['discord_webhook'] ?? ''));
$st['shop_info']       = trim($_POST['shop_info'] ?? ($st['shop_info'] ?? ''));
$colorPrimary = trim((string)($_POST['color_primary'] ?? ($st['color_primary'] ?? '#39c3fe')));
$colorSecondary = trim((string)($_POST['color_secondary'] ?? ($st['color_secondary'] ?? '#0d99ff')));
if (isset($_POST['color_primary']) && !preg_match('/^#[0-9a-fA-F]{6}$/', $colorPrimary)) {
    http_response_code(422); echo json_encode(['status'=>'error','message'=>'สีหลักไม่ถูกต้อง กรุณาใช้รูปแบบ HEX เช่น #39c3fe'], JSON_UNESCAPED_UNICODE); exit;
}
if (isset($_POST['color_secondary']) && !preg_match('/^#[0-9a-fA-F]{6}$/', $colorSecondary)) {
    http_response_code(422); echo json_encode(['status'=>'error','message'=>'สีรองไม่ถูกต้อง กรุณาใช้รูปแบบ HEX เช่น #0d99ff'], JSON_UNESCAPED_UNICODE); exit;
}
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $colorPrimary)) $colorPrimary = '#39c3fe';
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $colorSecondary)) $colorSecondary = '#0d99ff';
$st['color_primary'] = strtolower($colorPrimary);
$st['color_secondary'] = strtolower($colorSecondary);
$st['announcement']    = trim($_POST['announcement'] ?? ($st['announcement'] ?? ''));
$st['bank_name']       = trim($_POST['bank_name'] ?? ($st['bank_name'] ?? ''));
$st['bank_type']       = trim($_POST['bank_type'] ?? ($st['bank_type'] ?? ''));
$st['bank_account']    = trim($_POST['bank_account'] ?? ($st['bank_account'] ?? ''));

if (isset($_POST['banners'])) {
    $banners = json_decode($_POST['banners'], true);
    $st['banners'] = is_array($banners) ? array_values(array_filter($banners, fn($b) => !empty(trim($b)))) : [];
}

if (isset($_POST['shortcuts'])) {
    $shortcuts = json_decode($_POST['shortcuts'], true);
    $st['shortcuts'] = is_array($shortcuts) ? array_values(array_filter($shortcuts, fn($s) => !empty(trim($s['image'] ?? '')))) : [];
}

if (isset($_POST['promo_images'])) {
    $promos = json_decode($_POST['promo_images'], true);
    if (is_array($promos)) {
        $promos = array_values(array_filter($promos, fn($p) => !empty(trim($p['image'] ?? ''))));
        $st['promo_images'] = array_slice($promos, 0, 5);
    }
}

if (isset($_POST['music_enabled'])) {
    $st['music_enabled'] = $_POST['music_enabled'] === '1' ? 1 : 0;
}
if (isset($_POST['music_url'])) {
    $mu = trim($_POST['music_url']);
    $ok = $mu === '' || (bool)preg_match('#^https://(?:www\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)[A-Za-z0-9_-]{11}(?:[?&][^\s]*)?$#i', $mu);
    if (!$ok) { echo json_encode(['status'=>'error','message'=>'กรุณาใช้ลิงก์วิดีโอ YouTube ที่ถูกต้อง']); exit; }
    $st['music_url'] = $mu;
}
if (isset($_POST['music_volume'])) {
    $st['music_volume'] = max(0, min(1, (float)$_POST['music_volume']));
}

try { $saved = json_write('settings.json', $st) === true; }
catch (Throwable $e) { error_log('settings write failed: ' . $e->getMessage()); $saved = false; }
if (!$saved) { http_response_code(500); echo json_encode(['status'=>'error','message'=>'บันทึกการตั้งค่าไม่สำเร็จ กรุณาตรวจสอบสิทธิ์เขียนข้อมูล']); exit; }
echo json_encode(['status'=>'success','message'=>'บันทึกการตั้งค่าสำเร็จ'], JSON_UNESCAPED_UNICODE);
