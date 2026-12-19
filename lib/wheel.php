<?php
require_once __DIR__ . '/../db.php';

/**
 * วงล้อเสี่ยงโชค (ระบบสุ่มฝั่งเซิร์ฟเวอร์)
 * - wheel_prizes.json   รายการรางวัล: {id, name, color, type(prize|zonk), image, credit, weight}
 * - wheel_settings.json ค่าการหมุน: spin_cost (หักยอดต่อการหมุน), daily_limit (0 = ไม่จำกัด)
 * - spin_history.json   ประวัติการหมุน (เก็บ 5000 รายการล่าสุด)
 * ผลรางวัลถูกสุ่มบนเซิร์ฟเวอร์ตามน้ำหนัก (weight) และเครดิตจะถูกเพิ่มเข้า users.balance ทันที
 */

const WHEEL_HISTORY_MAX = 5000;

function wheel_default_settings(): array
{
    return ['spin_cost' => 0.0, 'daily_limit' => 0];
}

/** รางวัลเริ่มต้น: อ่านจาก wheel_data.json (ครั้งแรกที่ยังไม่เคยบันทึกจากหลังบ้าน) */
function wheel_default_prizes(): array
{
    $file = __DIR__ . '/../wheel_data.json';
    $raw  = is_file($file) ? json_decode((string)file_get_contents($file), true) : [];
    $out  = [];
    foreach (is_array($raw) ? $raw : [] as $i => $item) {
        $name   = (string)($item['name'] ?? ('รางวัลที่ ' . ($i + 1)));
        $type   = (($item['type'] ?? 'prize') === 'zonk') ? 'zonk' : 'prize';
        $credit = 0.0;
        if ($type === 'prize' && preg_match('/เครดิต\s*(\d+(?:\.\d+)?)/u', $name, $m)) {
            $credit = (float)$m[1];
        }
        $out[] = [
            'id'     => (int)($item['id'] ?? ($i + 1)),
            'name'   => $name,
            'color'  => preg_match('/^#[0-9a-fA-F]{6}$/', (string)($item['color'] ?? '')) ? $item['color'] : '#39c3fe',
            'type'   => $type,
            'image'  => (string)($item['image'] ?? ''),
            'credit' => $credit,
            'weight' => 10,
        ];
    }
    return $out;
}

/** รายการรางวัลที่ใช้งานจริง */
function wheel_prizes(): array
{
    $saved = json_read('wheel_prizes.json');
    return $saved ? array_values($saved) : wheel_default_prizes();
}

function wheel_settings(): array
{
    $saved = json_read('wheel_settings.json');
    return array_merge(wheel_default_settings(), is_array($saved) ? $saved : []);
}

/**
 * ตรวจค่าที่แอดมินส่งมาก่อนบันทึกรางวัล
 * คืนค่า ['ok' => bool, 'message' => string, 'prize' => array]
 */
function wheel_clean_prize(array $in, int $id): array
{
    $name = trim((string)($in['name'] ?? ''));
    if ($name === '' || mb_strlen($name) > 100) {
        return ['ok' => false, 'message' => 'กรุณาใส่ชื่อรางวัล (ไม่เกิน 100 ตัวอักษร)'];
    }
    $type = (($in['type'] ?? 'prize') === 'zonk') ? 'zonk' : 'prize';

    $color = trim((string)($in['color'] ?? ''));
    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = '#39c3fe';

    $credit = $type === 'prize' ? round(max(0, (float)($in['credit'] ?? 0)), 2) : 0.0;
    if ($credit > 1000000) {
        return ['ok' => false, 'message' => 'จำนวนเครดิตสูงเกินไป'];
    }

    $weight = (int)($in['weight'] ?? 0);
    if ($weight < 1 || $weight > 100000) {
        return ['ok' => false, 'message' => 'น้ำหนักความน่าจะเป็นต้องอยู่ระหว่าง 1 ถึง 100000'];
    }

    $image = trim((string)($in['image'] ?? ''));
    if ($image !== '' && !filter_var($image, FILTER_VALIDATE_URL)) {
        return ['ok' => false, 'message' => 'ลิงก์รูปภาพไม่ถูกต้อง'];
    }
    if ($image !== '' && !preg_match('/^https?:\/\//i', $image)) {
        return ['ok' => false, 'message' => 'ลิงก์รูปภาพต้องขึ้นต้นด้วย http หรือ https'];
    }

    return [
        'ok'    => true,
        'prize' => [
            'id'     => $id,
            'name'   => $name,
            'color'  => $color,
            'type'   => $type,
            'image'  => $image,
            'credit' => $credit,
            'weight' => $weight,
        ],
    ];
}

/** เพิ่มหรือแก้ไขรางวัล (id = 0 คือเพิ่มใหม่) */
function wheel_save_prize(int $id, array $input): array
{
    return db_transaction(function () use ($id, $input) {
        $prizes = wheel_prizes();
        $newId  = $id;
        if ($id === 0) {
            $newId = $prizes ? max(array_column($prizes, 'id')) + 1 : 1;
        }
        $clean = wheel_clean_prize($input, $newId);
        if (!$clean['ok']) return ['status' => 'error', 'message' => $clean['message']];

        $found = false;
        foreach ($prizes as $i => $p) {
            if ((int)$p['id'] === $newId) { $prizes[$i] = $clean['prize']; $found = true; break; }
        }
        if (!$found) $prizes[] = $clean['prize'];

        if (count($prizes) > 50) {
            return ['status' => 'error', 'message' => 'รองรับรางวัลสูงสุด 50 รายการ'];
        }
        json_write('wheel_prizes.json', array_values($prizes));
        return ['status' => 'success', 'message' => $found ? 'แก้ไขรางวัลสำเร็จ' : 'เพิ่มรางวัลสำเร็จ'];
    });
}

function wheel_delete_prize(int $id): array
{
    return db_transaction(function () use ($id) {
        $prizes = wheel_prizes();
        $left   = array_values(array_filter($prizes, fn($p) => (int)$p['id'] !== $id));
        if (count($left) < 2) {
            return ['status' => 'error', 'message' => 'วงล้อต้องมีรางวัลอย่างน้อย 2 รายการ'];
        }
        json_write('wheel_prizes.json', $left);
        return ['status' => 'success', 'message' => 'ลบรางวัลแล้ว'];
    });
}

function wheel_save_settings(float $cost, int $dailyLimit): array
{
    if ($cost < 0 || $cost > 1000000) return ['status' => 'error', 'message' => 'ค่าใช้จ่ายต่อการหมุนไม่ถูกต้อง'];
    if ($dailyLimit < 0 || $dailyLimit > 1000) return ['status' => 'error', 'message' => 'จำนวนหมุนต่อวันต้องอยู่ระหว่าง 0 ถึง 1000'];
    json_write('wheel_settings.json', ['spin_cost' => round($cost, 2), 'daily_limit' => $dailyLimit]);
    return ['status' => 'success', 'message' => 'บันทึกการตั้งค่าวงล้อแล้ว'];
}

/**
 * หมุนวงล้อให้ผู้ใช้ 1 ครั้ง (ทำใน transaction เดียวกับการตัดเงินและเพิ่มเครดิต)
 * คืนค่า index ของรางวัลในลำดับวงล้อ เพื่อให้หน้าเว็บหมุนไปหยุดตรงช่องนั้น
 */
function wheel_spin(int $uid, string $username): array
{
    return db_transaction(function () use ($uid, $username) {
        $prizes = wheel_prizes();
        if (count($prizes) < 2) {
            return ['status' => 'error', 'message' => 'ยังไม่ได้ตั้งค่ารางวัลวงล้อ'];
        }

        $users = json_read('users.json');
        $uIdx  = null;
        foreach ($users as $i => $u) {
            if ((int)$u['id'] === $uid) { $uIdx = $i; break; }
        }
        if ($uIdx === null) return ['status' => 'error', 'message' => 'ไม่พบข้อมูลผู้ใช้'];

        $settings = wheel_settings();
        $history  = json_read('spin_history.json');

        $limit = (int)$settings['daily_limit'];
        if ($limit > 0) {
            $today = date('Y-m-d');
            $used  = 0;
            foreach ($history as $h) {
                if ((int)$h['user_id'] === $uid && strpos((string)$h['created_at'], $today) === 0) $used++;
            }
            if ($used >= $limit) {
                return ['status' => 'error', 'salt' => 'limit', 'message' => 'วันนี้หมุนครบ ' . $limit . ' ครั้งแล้ว กลับมาใหม่พรุ่งนี้'];
            }
        }

        $cost    = (float)$settings['spin_cost'];
        $balance = (float)($users[$uIdx]['balance'] ?? 0);
        if ($balance < $cost) {
            return ['status' => 'error', 'salt' => 'nofund', 'message' => 'ยอดเงินไม่พอสำหรับการหมุน (ต้องใช้ ฿' . number_format($cost, 2) . ')'];
        }

        // สุ่มตามน้ำหนัก
        $total = 0;
        foreach ($prizes as $p) $total += max(1, (int)$p['weight']);
        $roll  = random_int(1, $total);
        $acc   = 0;
        $index = 0;
        foreach ($prizes as $i => $p) {
            $acc += max(1, (int)$p['weight']);
            if ($roll <= $acc) { $index = $i; break; }
        }
        $prize  = $prizes[$index];
        $credit = $prize['type'] === 'prize' ? (float)$prize['credit'] : 0.0;

        $newBalance = round($balance - $cost + $credit, 2);
        $users[$uIdx]['balance'] = $newBalance;
        json_write('users.json', $users);

        $history[] = [
            'id'         => json_next_id($history),
            'user_id'    => $uid,
            'username'   => $username,
            'prize_id'   => (int)$prize['id'],
            'prize_name' => $prize['name'],
            'type'       => $prize['type'],
            'credit'     => $credit,
            'cost'       => $cost,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        if (count($history) > WHEEL_HISTORY_MAX) $history = array_slice($history, -WHEEL_HISTORY_MAX);
        json_write('spin_history.json', $history);

        return [
            'status'      => 'success',
            'index'       => $index,
            'prize'       => [
                'name'   => $prize['name'],
                'type'   => $prize['type'],
                'credit' => $credit,
            ],
            'new_balance' => $newBalance,
        ];
    });
}
