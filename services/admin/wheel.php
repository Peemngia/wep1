<?php
session_start();
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../lib/wheel.php';
header('Content-Type: application/json; charset=UTF-8');

function adminCheck(): array {
    if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'ไม่ได้เข้าสู่ระบบ']); exit; }
    foreach (json_read('users.json') as $u) {
        if ((int)$u['id'] === (int)$_SESSION['user_id'] && (int)($u['role'] ?? 0) === 1) return $u;
    }
    echo json_encode(['status'=>'error','message'=>'ไม่มีสิทธิ์']); exit;
}
adminCheck();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'ต้องใช้วิธี POST']); exit;
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'save_prize') {
        $id = (int)($_POST['id'] ?? 0);
        echo json_encode(wheel_save_prize($id, $_POST), JSON_UNESCAPED_UNICODE);

    } elseif ($action === 'delete_prize') {
        echo json_encode(wheel_delete_prize((int)($_POST['id'] ?? 0)), JSON_UNESCAPED_UNICODE);

    } elseif ($action === 'save_settings') {
        $cost  = (float)($_POST['spin_cost'] ?? 0);
        $limit = (int)($_POST['daily_limit'] ?? 0);
        echo json_encode(wheel_save_settings($cost, $limit), JSON_UNESCAPED_UNICODE);

    } elseif ($action === 'reset_defaults') {
        db_transaction(function () {
            json_write('wheel_prizes.json', wheel_default_prizes());
        });
        echo json_encode(['status'=>'success','message'=>'รีเซ็ตรางวัลเป็นค่าเริ่มต้นแล้ว'], JSON_UNESCAPED_UNICODE);

    } else {
        echo json_encode(['status'=>'error','message'=>'action ไม่ถูกต้อง']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'ระบบขัดข้องชั่วคราว กรุณาลองใหม่อีกครั้ง']);
}
