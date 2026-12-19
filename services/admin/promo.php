<?php
require_once __DIR__ . '/_guard.php';

$action = $_POST['action'] ?? '';
$list   = json_read('promo_codes.json');

if ($action === 'add') {
    $code  = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', trim($_POST['code'] ?? '')));
    $owner = trim($_POST['owner'] ?? '');
    $pct   = (float)($_POST['bonus_percent'] ?? 0);
    if ($code === '' || $pct <= 0 || $pct > 100) out(['status' => 'error', 'message' => 'กรุณากรอกโค้ดและเปอร์เซ็นต์ (1-100)']);
    foreach ($list as $p) {
        if (strtoupper($p['code']) === $code) out(['status' => 'error', 'message' => 'มีโค้ดนี้อยู่แล้ว']);
    }
    $list[] = [
        'id' => json_next_id($list), 'code' => $code, 'owner' => $owner,
        'bonus_percent' => $pct, 'active' => true, 'uses' => 0, 'total_bonus' => 0,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    json_write('promo_codes.json', $list);
    out(['status' => 'success', 'message' => "เพิ่มโค้ด $code สำเร็จ"]);
}

if ($action === 'toggle') {
    $id = (int)($_POST['id'] ?? 0);
    foreach ($list as $i => $p) {
        if ((int)$p['id'] === $id) $list[$i]['active'] = empty($p['active']);
    }
    json_write('promo_codes.json', $list);
    out(['status' => 'success', 'message' => 'อัปเดตสถานะแล้ว']);
}

if ($action === 'delete') {
    $id   = (int)($_POST['id'] ?? 0);
    $list = array_values(array_filter($list, fn($p) => (int)$p['id'] !== $id));
    json_write('promo_codes.json', $list);
    out(['status' => 'success', 'message' => 'ลบโค้ดแล้ว']);
}

out(['status' => 'error', 'message' => 'action ไม่ถูกต้อง']);
