<?php
require_once __DIR__ . '/_guard.php';

$action = $_POST['action'] ?? '';
$list   = json_read('qa.json');

if ($action === 'add') {
    $q = trim($_POST['q'] ?? '');
    $a = trim($_POST['a'] ?? '');
    if ($q === '' || $a === '') out(['status' => 'error', 'message' => 'กรุณากรอกคำถามและคำตอบ']);
    $list[] = ['id' => json_next_id($list), 'q' => $q, 'a' => $a];
    json_write('qa.json', $list);
    out(['status' => 'success', 'message' => 'เพิ่ม Q&A แล้ว']);
}

if ($action === 'edit') {
    $id = (int)($_POST['id'] ?? 0);
    $q  = trim($_POST['q'] ?? '');
    $a  = trim($_POST['a'] ?? '');
    if ($q === '' || $a === '') out(['status' => 'error', 'message' => 'กรุณากรอกคำถามและคำตอบ']);
    foreach ($list as $i => $row) {
        if ((int)$row['id'] === $id) { $list[$i]['q'] = $q; $list[$i]['a'] = $a; }
    }
    json_write('qa.json', $list);
    out(['status' => 'success', 'message' => 'บันทึกแล้ว']);
}

if ($action === 'delete') {
    $id   = (int)($_POST['id'] ?? 0);
    $list = array_values(array_filter($list, fn($r) => (int)$r['id'] !== $id));
    json_write('qa.json', $list);
    out(['status' => 'success', 'message' => 'ลบแล้ว']);
}

out(['status' => 'error', 'message' => 'action ไม่ถูกต้อง']);
