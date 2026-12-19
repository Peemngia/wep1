<?php
// Razex – รับรีวิวสินค้า (เฉพาะผู้ที่เคยซื้อสินค้านั้น และรีวิวได้ 1 ครั้งต่อสินค้า)
session_start();
require_once __DIR__ . '/../db.php';

$pid = (int)($_POST['product_id'] ?? 0);
$back = '../product.php?id=' . $pid;

function review_back(string $back, string $msg): void
{
    header('Location: ' . $back . (strpos($back, '?') ? '&' : '?') . 'review=' . $msg . '#reviews');
    exit;
}

if (!isset($_SESSION['user_id'])) review_back('../login.php', 'login');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $pid <= 0) review_back($back, 'bad');

$uid = (int)$_SESSION['user_id'];
$rating = (int)($_POST['rating'] ?? 0);
$comment = trim((string)($_POST['comment'] ?? ''));
$comment = mb_substr(strip_tags($comment), 0, 500);

if ($rating < 1 || $rating > 5) review_back($back, 'bad');

// ต้องเคยซื้อสินค้านี้แล้ว
$bought = false;
foreach (json_read('orders.json') as $o) {
    if ((int)$o['user_id'] === $uid && (int)$o['product_id'] === $pid) { $bought = true; break; }
}
if (!$bought) review_back($back, 'nobuy');

$reviews = json_read('reviews.json');
$found = false;
foreach ($reviews as $i => $r) {
    if ((int)$r['user_id'] === $uid && (int)$r['product_id'] === $pid) {
        $reviews[$i]['rating']     = $rating;
        $reviews[$i]['comment']    = $comment;
        $reviews[$i]['updated_at'] = date('Y-m-d H:i:s');
        $found = true;
        break;
    }
}
if (!$found) {
    $reviews[] = [
        'id'         => json_next_id($reviews),
        'product_id' => $pid,
        'user_id'    => $uid,
        'username'   => (string)($_SESSION['username'] ?? ''),
        'rating'     => $rating,
        'comment'    => $comment,
        'created_at' => date('Y-m-d H:i:s'),
    ];
}
json_write('reviews.json', array_values($reviews));
review_back($back, 'ok');
