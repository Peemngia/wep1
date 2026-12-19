<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../lib/stock.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'salt' => 'nologin', 'message' => 'กรุณาเข้าสู่ระบบก่อนซื้อสินค้า']);
    exit;
}

$product_id = intval($_POST['id'] ?? 0);
$count      = intval($_POST['count'] ?? 1);

if ($product_id <= 0 || $count <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'salt' => 'salt', 'message' => 'ข้อมูลสินค้าไม่ถูกต้อง']);
    exit;
}

$uid = (int)$_SESSION['user_id'];

try {
    // ทั้งการตัดยอด ตัดสต็อก และบันทึกคำสั่งซื้อ อยู่ใน transaction เดียว ป้องกันการซื้อพร้อมกันจนสต็อกติดลบ
    $result = db_transaction(function () use ($product_id, $count, $uid) {
        $products = json_read('products.json');
        $pIndex   = null;
        foreach ($products as $i => $p) {
            if ((int)$p['id'] === $product_id) { $pIndex = $i; break; }
        }
        if ($pIndex === null) {
            return ['http' => 404, 'status' => 'error', 'salt' => 'salt', 'message' => 'ไม่พบสินค้าที่ต้องการ'];
        }
        $product = $products[$pIndex];

        if (empty($product['active'] ?? true)) {
            return ['http' => 400, 'status' => 'error', 'salt' => 'salt', 'message' => 'สินค้านี้ปิดการขายชั่วคราว'];
        }

        $usePool = !empty($product['use_pool']);
        $items   = $usePool ? json_read('stock_items.json') : [];

        // ตรวจสต็อก
        $available = $usePool ? stock_unsold_count($items, $product_id) : (int)($product['stock'] ?? 0);
        if ($available < $count) {
            return ['http' => 400, 'status' => 'error', 'salt' => 'salt', 'message' => 'สินค้าคงเหลือไม่เพียงพอ (เหลือ ' . $available . ' ชิ้น)'];
        }

        // ตรวจยอดเงิน
        $total = round((float)$product['price'] * $count, 2);
        $users = json_read('users.json');
        $uIdx  = null;
        foreach ($users as $i => $u) {
            if ((int)$u['id'] === $uid) { $uIdx = $i; break; }
        }
        if ($uIdx === null) {
            return ['http' => 200, 'status' => 'error', 'salt' => 'salt', 'message' => 'ไม่พบข้อมูลผู้ใช้'];
        }

        $balance = (float)($users[$uIdx]['balance'] ?? 0);
        if ($balance < $total) {
            return [
                'http'    => 200,
                'status'  => 'error',
                'salt'    => 'nofund',
                'message' => 'ยอดเงินไม่เพียงพอ! ยอดของคุณ ฿' . number_format($balance, 2) . ' ต้องการ ฿' . number_format($total, 2),
                'balance' => $balance,
                'needed'  => $total,
            ];
        }

        // หักยอดและตัดสต็อก
        $orders  = json_read('orders.json');
        $orderId = json_next_id($orders);

        if ($usePool) {
            // หยิบรายการที่ยังไม่ขายตามลำดับที่นำเข้า แล้วทำเครื่องหมายว่าขายแล้ว
            $picked = [];
            foreach ($items as $k => $it) {
                if (count($picked) >= $count) break;
                if ((int)$it['product_id'] === $product_id && empty($it['sold'])) {
                    $items[$k]['sold']     = true;
                    $items[$k]['order_id'] = $orderId;
                    $picked[] = $it['content'];
                }
            }
            $deliveredContent = implode("\n", $picked);
            $products[$pIndex]['stock'] = stock_unsold_count($items, $product_id);
            json_write('stock_items.json', $items);
        } else {
            $deliveredContent = (string)($product['content'] ?? '');
            $products[$pIndex]['stock'] = $available - $count;
        }

        $users[$uIdx]['balance'] = round($balance - $total, 2);
        json_write('users.json', $users);
        json_write('products.json', $products);

        $orders[] = [
            'id'           => $orderId,
            'user_id'      => $uid,
            'username'     => $_SESSION['username'] ?? '',
            'product_id'   => $product_id,
            'product_name' => $product['name'],
            'price'        => $product['price'],
            'count'        => $count,
            'total'        => $total,
            'content'      => $deliveredContent,
            'created_at'   => date('Y-m-d H:i:s'),
        ];
        json_write('orders.json', $orders);

        if ($usePool) {
            $log = json_read('stock_log.json');
            stock_log_push($log, [
                'product_id'   => $product_id,
                'product_name' => $product['name'],
                'action'       => 'sell',
                'qty'          => $count,
                'by'           => 'order #' . $orderId,
            ]);
            json_write('stock_log.json', $log);
        }

        return [
            'http'        => 200,
            'status'      => 'success',
            'salt'        => 'prize',
            'message'     => 'ซื้อสินค้า "' . $product['name'] . '" สำเร็จแล้ว!',
            'content'     => $deliveredContent,
            'new_balance' => $users[$uIdx]['balance'],
        ];
    });

    $code = $result['http'];
    unset($result['http']);
    if ($code !== 200) http_response_code($code);
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'salt' => 'salt', 'message' => 'ระบบขัดข้องชั่วคราว กรุณาลองใหม่อีกครั้ง']);
}
