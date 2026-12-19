<?php
session_start();
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../lib/stock.php';
header('Content-Type: application/json; charset=UTF-8');

function adminCheck(): array {
    if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'ไม่ได้เข้าสู่ระบบ']); exit; }
    foreach (json_read('users.json') as $u) {
        if ((int)$u['id'] === (int)$_SESSION['user_id'] && (int)($u['role'] ?? 0) === 1) return $u;
    }
    echo json_encode(['status'=>'error','message'=>'ไม่มีสิทธิ์']); exit;
}
$admin = adminCheck();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'ต้องใช้วิธี POST']); exit;
}

$action  = $_POST['action'] ?? '';
$adminName = (string)($admin['username'] ?? 'admin');

try {
    if ($action === 'import') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $lines     = stock_parse_lines((string)($_POST['lines'] ?? ''));
        echo json_encode(stock_import($productId, $lines, $adminName), JSON_UNESCAPED_UNICODE);

    } elseif ($action === 'clear_unsold') {
        echo json_encode(stock_clear_unsold((int)($_POST['product_id'] ?? 0), $adminName), JSON_UNESCAPED_UNICODE);

    } else {
        echo json_encode(['status'=>'error','message'=>'action ไม่ถูกต้อง']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'ระบบขัดข้องชั่วคราว กรุณาลองใหม่อีกครั้ง']);
}
