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
$topups = json_read('topup_history.json');

if ($action === 'approve') {
    $id     = (int)($_POST['id'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    if ($amount <= 0) { echo json_encode(['status'=>'error','message'=>'กรุณาระบุจำนวนเงิน']); exit; }

    $userId = null;
    foreach ($topups as &$t) {
        if ($t['id'] == $id) {
            if ($t['status'] === 'approved') { echo json_encode(['status'=>'error','message'=>'อนุมัติแล้ว']); exit; }
            $t['status'] = 'approved';
            $t['amount'] = $amount;
            $t['approved_at'] = date('Y-m-d H:i:s');
            $userId = $t['user_id'];
            break;
        }
    }
    unset($t);

    if ($userId) {
        $users = json_read('users.json');
        foreach ($users as &$u) {
            if ($u['id'] == $userId) { $u['balance'] = ($u['balance'] ?? 0) + $amount; break; }
        }
        unset($u);
        json_write('users.json', $users);
    }
    json_write('topup_history.json', $topups);
    echo json_encode(['status'=>'success','message'=>"อนุมัติและเติม $amount บาทสำเร็จ"]);

} elseif ($action === 'reject') {
    $id = (int)($_POST['id'] ?? 0);
    foreach ($topups as &$t) {
        if ($t['id'] == $id) {
            $t['status'] = 'rejected';
            $t['rejected_at'] = date('Y-m-d H:i:s');
            break;
        }
    }
    unset($t);
    json_write('topup_history.json', $topups);
    echo json_encode(['status'=>'success','message'=>'ปฏิเสธรายการแล้ว']);

} elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $topups = array_values(array_filter($topups, fn($t) => $t['id'] != $id));
    json_write('topup_history.json', $topups);
    echo json_encode(['status'=>'success','message'=>'ลบรายการแล้ว']);

} else {
    echo json_encode(['status'=>'error','message'=>'action ไม่ถูกต้อง']);
}
