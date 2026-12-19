<?php
// Razex – ปุ่มถูกใจ / รายการโปรด (เพิ่มหรือเอาออก สลับกันด้วยการกดครั้งเดียว)
session_start();
require_once __DIR__ . '/../db.php';

$pid = (int)($_POST['product_id'] ?? 0);
$back = (string)($_POST['back'] ?? '');
// อนุญาตเฉพาะลิงก์ภายในของเว็บไซต์เท่านั้น กันการ redirect ไปโดเมนอื่น
if (!preg_match('/^[A-Za-z0-9_.\-?=&]+$/', $back) || strpos($back, '..') !== false) {
    $back = 'product.php?id=' . $pid;
}
$dest = '../' . $back;

if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $pid <= 0) { header('Location: ' . $dest); exit; }

$uid = (int)$_SESSION['user_id'];
$list = json_read('wishlist.json');
$removed = false;
$kept = [];
foreach ($list as $w) {
    if ((int)$w['user_id'] === $uid && (int)$w['product_id'] === $pid) { $removed = true; continue; }
    $kept[] = $w;
}
if (!$removed) {
    $kept[] = ['user_id' => $uid, 'product_id' => $pid, 'created_at' => date('Y-m-d H:i:s')];
}
json_write('wishlist.json', array_values($kept));

$sep = strpos($back, '?') !== false ? '&' : '?';
header('Location: ' . $dest . $sep . 'wish=' . ($removed ? 'removed' : 'added'));
exit;
