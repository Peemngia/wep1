<?php
session_start();
require_once __DIR__ . '/../../db.php';
header('Content-Type: application/json');

function adminCheck() {
    if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'ไม่ได้เข้าสู่ระบบ']); exit; }
    $users = json_read('users.json');
    foreach ($users as $u) {
        if ($u['id'] == $_SESSION['user_id']) {
            if (($u['role'] ?? 0) != 1) { echo json_encode(['status'=>'error','message'=>'ไม่มีสิทธิ์']); exit; }
            return;
        }
    }
    echo json_encode(['status'=>'error','message'=>'ไม่มีสิทธิ์']); exit;
}
adminCheck();

$action = $_POST['action'] ?? '';
$products = json_read('products.json');

if ($action === 'add') {
    $name = trim($_POST['name'] ?? '');
    if (!$name) { echo json_encode(['status'=>'error','message'=>'กรุณาใส่ชื่อสินค้า']); exit; }
    $newId = empty($products) ? 1 : (max(array_column($products,'id')) + 1);
    $products[] = [
        'id'          => $newId,
        'category_id' => (int)($_POST['category_id'] ?? 0),
        'name'        => $name,
        'description' => trim($_POST['description'] ?? ''),
        'price'       => (float)($_POST['price'] ?? 0),
        'image_url'   => trim($_POST['image_url'] ?? ''),
        'stock'       => (int)($_POST['stock'] ?? 0),
        'content'     => trim($_POST['content'] ?? ''),
        'type'        => trim($_POST['type'] ?? ''),
        'featured'    => false,
        'active'      => true,
    ];
    json_write('products.json', $products);
    echo json_encode(['status'=>'success','message'=>'เพิ่มสินค้าสำเร็จ']);

} elseif ($action === 'edit') {
    $id = (int)($_POST['id'] ?? 0);
    foreach ($products as &$p) {
        if ($p['id'] == $id) {
            $p['name']        = trim($_POST['name'] ?? $p['name']);
            $p['description'] = trim($_POST['description'] ?? $p['description']);
            $p['price']       = (float)($_POST['price'] ?? $p['price']);
            $p['image_url']   = trim($_POST['image_url'] ?? $p['image_url']);
            $p['category_id'] = (int)($_POST['category_id'] ?? $p['category_id']);
            $p['type']        = trim($_POST['type'] ?? ($p['type'] ?? ''));
            $p['active']      = ($_POST['active'] ?? '1') == '1';
            $p['content']     = trim($_POST['content'] ?? ($p['content'] ?? ''));
            break;
        }
    }
    unset($p);
    json_write('products.json', $products);
    echo json_encode(['status'=>'success','message'=>'แก้ไขสินค้าสำเร็จ']);

} elseif ($action === 'add_stock') {
    $id = (int)($_POST['product_id'] ?? 0);
    $amount = (int)($_POST['amount'] ?? 0);
    if ($amount <= 0) { echo json_encode(['status'=>'error','message'=>'จำนวนต้องมากกว่า 0']); exit; }
    foreach ($products as &$p) {
        if ($p['id'] == $id) {
            if (!empty($p['use_pool'])) {
                // สินค้าที่ใช้คลังรายบรรทัดต้องนำเข้าผ่านเมนูนำเข้าสต็อกเท่านั้น เพื่อให้จำนวนตรงกับรายการจริง
                unset($p);
                echo json_encode(['status'=>'error','message'=>'สินค้านี้ใช้คลังรายบรรทัด กรุณานำเข้าสต็อกที่เมนู "นำเข้าสต็อก"']);
                exit;
            }
            $p['stock'] = ($p['stock'] ?? 0) + $amount;
            break;
        }
    }
    unset($p);
    json_write('products.json', $products);
    echo json_encode(['status'=>'success','message'=>"เพิ่มสต็อก $amount ชิ้น"]);

} elseif ($action === 'toggle_featured') {
    $id = (int)($_POST['id'] ?? 0);
    $feat = ($_POST['featured'] ?? '0') === '1';
    foreach ($products as &$p) {
        if ($p['id'] == $id) { $p['featured'] = $feat; break; }
    }
    unset($p);
    json_write('products.json', $products);
    echo json_encode(['status'=>'success']);

} elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $products = array_values(array_filter($products, fn($p) => $p['id'] != $id));
    json_write('products.json', $products);
    echo json_encode(['status'=>'success','message'=>'ลบสินค้าแล้ว']);

} else {
    echo json_encode(['status'=>'error','message'=>'action ไม่ถูกต้อง']);
}
