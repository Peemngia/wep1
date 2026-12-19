<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
session_start();
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['authenticated'=>false]); exit; }
require_once __DIR__ . '/../db.php';
$account = null;
foreach (json_read('users.json') as $user) {
    if ((int)($user['id'] ?? 0) === (int)$_SESSION['user_id']) { $account = $user; break; }
}
if ($account === null) { http_response_code(404); echo json_encode(['authenticated'=>false]); exit; }
$avatar = trim((string)($account['avatar_url'] ?? ''));
if (!preg_match('#^https://[^\s"\'()<>]+$#i', $avatar) && !preg_match('#^uploads/[A-Za-z0-9_./-]+\.(?:png|jpe?g|webp|gif)$#i', $avatar)) $avatar = '';
echo json_encode([
    'authenticated'=>true,
    'balance'=>round((float)($account['balance'] ?? 0), 2),
    'username'=>(string)($account['username'] ?? 'บัญชีผู้ใช้'),
    'avatar_url'=>$avatar
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
