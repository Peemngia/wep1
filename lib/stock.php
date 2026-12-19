<?php
require_once __DIR__ . '/../db.php';

/**
 * คลังสต็อกรายบรรทัด (โค้ด / บัญชี / ไลน์สินค้า) ต่อสินค้า
 * - ข้อมูลเก็บใน stock_items.json: [{id, product_id, content, sold, order_id, created_at}]
 * - สินค้าที่เคยนำเข้าคลังจะมี products[].use_pool = true
 *   ระบบซื้อจะหยิบรายการที่ยังไม่ขายให้ผู้ซื้อทีละบรรทัด (ไม่ใช้ content คงที่ของสินค้า)
 * - ประวัติการเคลื่อนไหวเก็บใน stock_log.json (สูงสุด 1000 รายการล่าสุด)
 */

const STOCK_IMPORT_MAX_LINES = 2000;
const STOCK_LOG_MAX          = 1000;

/** รายการสต็อกทั้งหมด */
function stock_items_all(): array
{
    return array_values(json_read('stock_items.json'));
}

/** จำนวนรายการที่ยังไม่ถูกขายของสินค้านั้น */
function stock_unsold_count(array $items, int $productId): int
{
    $n = 0;
    foreach ($items as $it) {
        if ((int)$it['product_id'] === $productId && empty($it['sold'])) $n++;
    }
    return $n;
}

/** เพิ่มรายการประวัติสต็อก (แก้ไขอาร์เรย์ที่ส่งเข้ามาโดยตรง) */
function stock_log_push(array &$log, array $entry): void
{
    $entry['id']         = json_next_id($log);
    $entry['created_at'] = date('Y-m-d H:i:s');
    $log[] = $entry;
    if (count($log) > STOCK_LOG_MAX) $log = array_slice($log, -STOCK_LOG_MAX);
}

/**
 * แยกข้อความที่แอดมินวางมาเป็นรายการสต็อก (1 บรรทัด = 1 ชิ้น)
 * ตัดบรรทัดว่างและช่องว่างหัวท้าย และจำกัดความยาวบรรทัด
 */
function stock_parse_lines(string $raw): array
{
    $out = [];
    foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $out[] = mb_substr($line, 0, 1000);
        if (count($out) >= STOCK_IMPORT_MAX_LINES) break;
    }
    return $out;
}

/**
 * นำเข้าสต็อกเข้าคลังของสินค้า
 * คืนค่า ['status' => ..., 'message' => ..., 'added' => n]
 */
function stock_import(int $productId, array $lines, string $adminName): array
{
    if (!$lines) return ['status' => 'error', 'message' => 'ไม่พบรายการสต็อกที่จะนำเข้า'];

    return db_transaction(function () use ($productId, $lines, $adminName) {
        $products = json_read('products.json');
        $pIdx = null;
        foreach ($products as $i => $p) {
            if ((int)$p['id'] === $productId) { $pIdx = $i; break; }
        }
        if ($pIdx === null) return ['status' => 'error', 'message' => 'ไม่พบสินค้าที่เลือก'];

        $items = json_read('stock_items.json');
        $next  = json_next_id($items);
        $now   = date('Y-m-d H:i:s');
        foreach ($lines as $line) {
            $items[] = [
                'id'         => $next++,
                'product_id' => $productId,
                'content'    => $line,
                'sold'       => false,
                'order_id'   => null,
                'created_at' => $now,
            ];
        }

        $products[$pIdx]['use_pool'] = true;
        $products[$pIdx]['stock']    = stock_unsold_count($items, $productId);
        json_write('stock_items.json', $items);
        json_write('products.json', $products);

        $log = json_read('stock_log.json');
        stock_log_push($log, [
            'product_id'   => $productId,
            'product_name' => $products[$pIdx]['name'],
            'action'       => 'import',
            'qty'          => count($lines),
            'by'           => $adminName,
        ]);
        json_write('stock_log.json', $log);

        return ['status' => 'success', 'message' => 'นำเข้าสต็อก ' . count($lines) . ' รายการสำเร็จ', 'added' => count($lines)];
    });
}

/** ลบเฉพาะรายการที่ยังไม่ถูกขายของสินค้า (ใช้แก้ไขข้อมูลที่นำเข้าผิด) */
function stock_clear_unsold(int $productId, string $adminName): array
{
    return db_transaction(function () use ($productId, $adminName) {
        $products = json_read('products.json');
        $pIdx = null;
        foreach ($products as $i => $p) {
            if ((int)$p['id'] === $productId) { $pIdx = $i; break; }
        }
        if ($pIdx === null) return ['status' => 'error', 'message' => 'ไม่พบสินค้าที่เลือก'];

        $items   = json_read('stock_items.json');
        $removed = 0;
        $kept    = [];
        foreach ($items as $it) {
            if ((int)$it['product_id'] === $productId && empty($it['sold'])) { $removed++; continue; }
            $kept[] = $it;
        }

        $products[$pIdx]['stock'] = stock_unsold_count($kept, $productId);
        json_write('stock_items.json', $kept);
        json_write('products.json', $products);

        $log = json_read('stock_log.json');
        stock_log_push($log, [
            'product_id'   => $productId,
            'product_name' => $products[$pIdx]['name'],
            'action'       => 'clear',
            'qty'          => $removed,
            'by'           => $adminName,
        ]);
        json_write('stock_log.json', $log);

        return ['status' => 'success', 'message' => 'ลบสต็อกที่ยังไม่ขาย ' . $removed . ' รายการแล้ว'];
    });
}
