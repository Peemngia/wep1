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

$action = $_POST['action'] ?? '';
$codes = json_read('redeem_codes.json');
function saveVoucherCodes(array $codes): bool {
    try { return json_write('redeem_codes.json', $codes) === true; }
    catch (Throwable $e) { error_log('voucher write failed: ' . $e->getMessage()); return false; }
}
function voucherSaveError(): void {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'บันทึกโค้ดไม่สำเร็จ กรุณาตรวจสิทธิ์เขียนโฟลเดอร์ data หรือการเชื่อมต่อฐานข้อมูล'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'add') {
    $code   = strtoupper(trim((string)($_POST['code'] ?? '')));
    $rawAmount = trim((string)($_POST['amount'] ?? ''));
    $amount = filter_var($rawAmount, FILTER_VALIDATE_FLOAT);
    if (!preg_match('/^[A-Z0-9][A-Z0-9_-]{2,63}$/', $code)) { echo json_encode(['status'=>'error','message'=>'โค้ดต้องมี 3–64 ตัว และใช้ได้เฉพาะ A–Z, 0–9, ขีดกลาง หรือขีดล่าง'], JSON_UNESCAPED_UNICODE); exit; }
    if ($amount === false || !is_finite((float)$amount) || (float)$amount <= 0) { echo json_encode(['status'=>'error','message'=>'กรุณากรอกจำนวนเงินมากกว่า 0 บาท'], JSON_UNESCAPED_UNICODE); exit; }
    $amount = (float)$amount;
    foreach ($codes as $c) {
        if (strtoupper((string)($c['code'] ?? '')) === $code) { echo json_encode(['status'=>'error','message'=>'โค้ดนี้มีอยู่แล้ว'], JSON_UNESCAPED_UNICODE); exit; }
    }
    $newId = empty($codes) ? 1 : (max(array_column($codes,'id')) + 1);
    $codes[] = [
        'id'         => $newId,
        'code'       => $code,
        'amount'     => $amount,
        'used'       => false,
        'used_by'    => null,
        'used_at'    => null,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    if (!saveVoucherCodes($codes)) voucherSaveError();
    echo json_encode(['status'=>'success','message'=>"เพิ่มโค้ด $code สำเร็จ"], JSON_UNESCAPED_UNICODE);

} elseif ($action === 'generate') {
    $rawAmount = trim((string)($_POST['amount'] ?? ''));
    $amount = filter_var($rawAmount, FILTER_VALIDATE_FLOAT);
    $rawQty = filter_var($_POST['qty'] ?? null, FILTER_VALIDATE_INT);
    if ($amount === false || !is_finite((float)$amount) || (float)$amount <= 0) { echo json_encode(['status'=>'error','message'=>'กรุณากรอกจำนวนเงินต่อโค้ดมากกว่า 0 บาท'], JSON_UNESCAPED_UNICODE); exit; }
    if ($rawQty === false || $rawQty === null || $rawQty < 1 || $rawQty > 100) { echo json_encode(['status'=>'error','message'=>'จำนวนโค้ดต้องอยู่ระหว่าง 1 ถึง 100'], JSON_UNESCAPED_UNICODE); exit; }
    $amount = (float)$amount; $qty = (int)$rawQty;
    $newId = empty($codes) ? 1 : (max(array_column($codes,'id')) + 1);
    $generated = []; $existing = [];
    foreach ($codes as $old) $existing[strtoupper((string)($old['code'] ?? ''))] = true;
    while (count($generated) < $qty) {
        $code = 'RZX-' . strtoupper(bin2hex(random_bytes(5)));
        if (isset($existing[$code])) continue;
        $existing[$code] = true;
        $codes[] = ['id' => $newId++, 'code' => $code, 'amount' => $amount, 'used' => false, 'used_by' => null, 'used_at' => null, 'created_at' => date('Y-m-d H:i:s')];
        $generated[] = $code;
    }
    if (!saveVoucherCodes($codes)) voucherSaveError();
    echo json_encode(['status'=>'success','message'=>"สร้าง $qty โค้ดสำเร็จ",'codes'=>$generated], JSON_UNESCAPED_UNICODE);

} elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $codes = array_values(array_filter($codes, fn($c) => $c['id'] != $id));
    if (!saveVoucherCodes($codes)) voucherSaveError();
    echo json_encode(['status'=>'success','message'=>'ลบโค้ดแล้ว'], JSON_UNESCAPED_UNICODE);

} else {
    echo json_encode(['status'=>'error','message'=>'action ไม่ถูกต้อง']);
}
