<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../db.php';

$user = trim($_POST['user'] ?? '');
$pass = trim($_POST['pass'] ?? '');

if (empty($user) || empty($pass)) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
    exit;
}

$users = json_read('users.json');
$found = null;
foreach ($users as $u) {
    if ($u['username'] === $user || $u['email'] === $user) {
        $found = $u;
        break;
    }
}

if (!$found || !password_verify($pass, $found['password'])) {
    echo json_encode(['status' => 'error', 'message' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
    exit;
}

$_SESSION['user_id']  = $found['id'];
$_SESSION['username'] = $found['username'];
$_SESSION['email']    = $found['email'];

echo json_encode(['status' => 'success', 'message' => 'เข้าสู่ระบบสำเร็จ']);
