<?php
require_once __DIR__ . '/_guard.php';

$action = $_POST['action'] ?? '';

if ($action === 'save') {
    $ids = json_decode($_POST['ids'] ?? '[]', true);
    if (!is_array($ids)) out(['status' => 'error', 'message' => 'ข้อมูลไม่ถูกต้อง']);
    $valid = array_map(fn($p) => (int)$p['id'], json_read('products.json'));
    $clean = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => in_array($id, $valid, true))));
    $clean = array_slice($clean, 0, 12);
    json_write('recom.json', $clean);
    out(['status' => 'success', 'message' => 'บันทึกสินค้าแนะนำ ' . count($clean) . ' รายการแล้ว']);
}

out(['status' => 'error', 'message' => 'action ไม่ถูกต้อง']);
