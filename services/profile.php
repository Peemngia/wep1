<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบ']);
    exit;
}

$action = trim($_POST['action'] ?? '');
$users  = json_read('users.json');
$uid    = $_SESSION['user_id'];

$idx = null;
foreach ($users as $i => $u) {
    if ($u['id'] == $uid) { $idx = $i; break; }
}

if ($idx === null) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูลผู้ใช้']);
    exit;
}

if ($action === 'edit') {
    $newUsername = trim($_POST['username'] ?? '');
    $newEmail    = trim($_POST['email'] ?? '');

    if (empty($newUsername) || empty($newEmail)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
        exit;
    }

    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'รูปแบบอีเมลไม่ถูกต้อง']);
        exit;
    }

    foreach ($users as $i => $u) {
        if ($i !== $idx) {
            if ($u['username'] === $newUsername) {
                echo json_encode(['status' => 'error', 'message' => 'ชื่อผู้ใช้นี้ถูกใช้แล้ว']);
                exit;
            }
            if ($u['email'] === $newEmail) {
                echo json_encode(['status' => 'error', 'message' => 'อีเมลนี้ถูกใช้แล้ว']);
                exit;
            }
        }
    }

    $users[$idx]['username'] = $newUsername;
    $users[$idx]['email']    = $newEmail;
    json_write('users.json', $users);

    $_SESSION['username'] = $newUsername;
    $_SESSION['email']    = $newEmail;

    echo json_encode(['status' => 'success', 'message' => 'อัปเดตโปรไฟล์สำเร็จ']);
    exit;
}

if ($action === 'change_password') {
    $currentPass = trim($_POST['current_pass'] ?? '');
    $newPass     = trim($_POST['new_pass'] ?? '');

    if (empty($currentPass) || empty($newPass)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
        exit;
    }

    if (!password_verify($currentPass, $users[$idx]['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง']);
        exit;
    }

    if (strlen($newPass) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัว']);
        exit;
    }

    $users[$idx]['password'] = password_hash($newPass, PASSWORD_DEFAULT);
    json_write('users.json', $users);

    echo json_encode(['status' => 'success', 'message' => 'เปลี่ยนรหัสผ่านสำเร็จ']);
    exit;
}

if ($action === 'update_avatar') {
    $avatarUrl = trim($_POST['avatar_url'] ?? '');
    if (!empty($avatarUrl) && !filter_var($avatarUrl, FILTER_VALIDATE_URL)) {
        echo json_encode(['status' => 'error', 'message' => 'URL รูปภาพไม่ถูกต้อง']);
        exit;
    }
    $users[$idx]['avatar_url'] = $avatarUrl;
    json_write('users.json', $users);
    $_SESSION['avatar_url'] = $avatarUrl;
    echo json_encode(['status' => 'success', 'message' => 'อัปเดตรูปโปรไฟล์สำเร็จ']);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'คำสั่งไม่ถูกต้อง']);
