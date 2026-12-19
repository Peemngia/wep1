<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
session_start();
require_once __DIR__ . '/../db.php';

$user  = trim($_POST['user']  ?? '');
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$pass  = trim($_POST['pass']  ?? '');
$pass2 = trim($_POST['pass2'] ?? '');

if ($user === '' || $pass === '' || $pass2 === '') {
    echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
    exit;
}

if ($pass !== $pass2) {
    echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านไม่ตรงกัน']);
    exit;
}

if (strlen($pass) < 6) {
    echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร']);
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'รูปแบบอีเมลไม่ถูกต้อง']);
    exit;
}

$users = json_read('users.json');

foreach ($users as $u) {
    $savedUser = strtolower(trim((string)($u['username'] ?? '')));
    $savedEmail = strtolower(trim((string)($u['email'] ?? '')));
    if ($savedUser === strtolower($user) || ($email !== '' && $savedEmail !== '' && $savedEmail === $email)) {
        echo json_encode(['status' => 'error', 'message' => 'ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้แล้ว'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$newUser = [
    'id'         => json_next_id($users),
    'username'   => $user,
    'email'      => $email,
    'password'   => password_hash($pass, PASSWORD_DEFAULT),
    'balance'    => 0,
    'avatar_url' => '',
    'created_at' => date('Y-m-d H:i:s'),
];

$users[] = $newUser;
try { $saved = json_write('users.json', $users) === true; }
catch (Throwable $e) { error_log('registration write failed: ' . $e->getMessage()); $saved = false; }
if (!$saved) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'บันทึกบัญชีไม่สำเร็จ กรุณาลองใหม่หรือติดต่อผู้ดูแล'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['status' => 'success', 'message' => 'สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ'], JSON_UNESCAPED_UNICODE);
