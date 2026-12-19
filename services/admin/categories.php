<?php
session_start();
require_once __DIR__ . '/../../db.php';
header('Content-Type: application/json');

function adminCheck() {
    if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'ไม่ได้เข้าสู่ระบบ']); exit; }
    $users = json_read('users.json');
    foreach ($users as $u) {
        if ($u['id'] == $_SESSION['user_id'] && ($u['role'] ?? 0) == 1) return;
    }
    echo json_encode(['status'=>'error','message'=>'ไม่มีสิทธิ์']); exit;
}
adminCheck();

$action = $_POST['action'] ?? '';
$categories = json_read('categories.json');

if ($action === 'add') {
    $name = trim($_POST['name'] ?? '');
    if (!$name) { echo json_encode(['status'=>'error','message'=>'กรุณาใส่ชื่อหมวดหมู่']); exit; }
    $newId = empty($categories) ? 1 : (max(array_column($categories,'id')) + 1);
    $categories[] = [
        'id'          => $newId,
        'name'        => $name,
        'description' => trim($_POST['description'] ?? ''),
        'icon'        => trim($_POST['icon'] ?? 'fa-tag'),
        'image_url'   => trim($_POST['image_url'] ?? ''),
        'featured'    => false,
    ];
    json_write('categories.json', $categories);
    echo json_encode(['status'=>'success','message'=>'เพิ่มหมวดหมู่สำเร็จ']);

} elseif ($action === 'edit') {
    $id = (int)($_POST['id'] ?? 0);
    foreach ($categories as &$c) {
        if ($c['id'] == $id) {
            $c['name']        = trim($_POST['name'] ?? $c['name']);
            $c['description'] = trim($_POST['description'] ?? ($c['description'] ?? ''));
            $c['icon']        = trim($_POST['icon'] ?? ($c['icon'] ?? 'fa-tag'));
            $c['image_url']   = trim($_POST['image_url'] ?? ($c['image_url'] ?? ''));
            break;
        }
    }
    unset($c);
    json_write('categories.json', $categories);
    echo json_encode(['status'=>'success','message'=>'แก้ไขหมวดหมู่สำเร็จ']);

} elseif ($action === 'toggle_featured') {
    $id = (int)($_POST['id'] ?? 0);
    $feat = ($_POST['featured'] ?? '0') === '1';
    foreach ($categories as &$c) {
        if ($c['id'] == $id) { $c['featured'] = $feat; break; }
    }
    unset($c);
    json_write('categories.json', $categories);
    echo json_encode(['status'=>'success']);

} elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $categories = array_values(array_filter($categories, fn($c) => $c['id'] != $id));
    json_write('categories.json', $categories);
    echo json_encode(['status'=>'success','message'=>'ลบหมวดหมู่แล้ว']);

} else {
    echo json_encode(['status'=>'error','message'=>'action ไม่ถูกต้อง']);
}
