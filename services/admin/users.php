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
$users = json_read('users.json');

if ($action === 'add_point') {
    $id     = (int)($_POST['id'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    foreach ($users as &$u) {
        if ($u['id'] == $id) {
            $u['balance'] = max(0, ($u['balance'] ?? 0) + $amount);
            break;
        }
    }
    unset($u);
    json_write('users.json', $users);
    echo json_encode(['status'=>'success','message'=>($amount >= 0 ? "เพิ่ม" : "ลด") . " ยอด " . abs($amount) . " บาทสำเร็จ"]);

} elseif ($action === 'set_role') {
    $id   = (int)($_POST['id'] ?? 0);
    $role = (int)($_POST['role'] ?? 0);
    foreach ($users as &$u) {
        if ($u['id'] == $id) { $u['role'] = $role; break; }
    }
    unset($u);
    json_write('users.json', $users);
    echo json_encode(['status'=>'success','message'=>'อัปเดต Role สำเร็จ']);

} elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id == $_SESSION['user_id']) { echo json_encode(['status'=>'error','message'=>'ไม่สามารถลบตัวเองได้']); exit; }
    $users = array_values(array_filter($users, fn($u) => $u['id'] != $id));
    json_write('users.json', $users);
    echo json_encode(['status'=>'success','message'=>'ลบผู้ใช้แล้ว']);

} else {
    echo json_encode(['status'=>'error','message'=>'action ไม่ถูกต้อง']);
}
