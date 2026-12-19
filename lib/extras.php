<?php
/**
 * ฟีเจอร์รวมจาก Heehub และ SCR บนแกน Razex
 *  - Q&A (คำถามที่พบบ่อย)            -> qa.json
 *  - สินค้าแนะนำ                      -> recom.json
 *  - โค้ดผู้แนะนำ / โบนัสเติมเงิน     -> promo_codes.json  (ผู้ใช้ผูกโค้ดที่ users.json.promo_code)
 * ทุกข้อมูลใช้ json_read/json_write เดิม จึงทำงานทั้งโหมดไฟล์และโหมด MySQL โดยไม่ต้องแก้ schema
 */
require_once __DIR__ . '/../db.php';

function qa_all(): array
{
    return array_values(json_read('qa.json'));
}

function recom_ids(): array
{
    return array_values(array_map('intval', json_read('recom.json')));
}

function promo_codes_all(): array
{
    return array_values(json_read('promo_codes.json'));
}

function user_promo_code(int $uid): string
{
    foreach (json_read('users.json') as $u) {
        if ((int)$u['id'] === $uid) return (string)($u['promo_code'] ?? '');
    }
    return '';
}

/** คืนค่า ['bonus' => float, 'code' => string] สำหรับยอดเติมที่กำหนด */
function promo_bonus(int $uid, float $amount): array
{
    $code = user_promo_code($uid);
    if ($code === '') return ['bonus' => 0.0, 'code' => ''];
    foreach (promo_codes_all() as $p) {
        if (strtoupper((string)$p['code']) === strtoupper($code) && !empty($p['active'])) {
            $pct = max(0.0, min(100.0, (float)($p['bonus_percent'] ?? 0)));
            return ['bonus' => round($amount * $pct / 100, 2), 'code' => (string)$p['code']];
        }
    }
    return ['bonus' => 0.0, 'code' => ''];
}

/** นับจำนวนครั้งและยอดโบนัสที่ใช้ไปของโค้ดผู้แนะนำ (เรียกหลังเติมสำเร็จแล้ว) */
function promo_track(string $code, float $bonus): void
{
    if ($bonus <= 0) return;
    $list = promo_codes_all();
    foreach ($list as $i => $p) {
        if (strtoupper((string)$p['code']) === strtoupper($code)) {
            $list[$i]['uses']        = (int)($p['uses'] ?? 0) + 1;
            $list[$i]['total_bonus'] = round((float)($p['total_bonus'] ?? 0) + $bonus, 2);
            break;
        }
    }
    json_write('promo_codes.json', $list);
}

/**
 * ตัวนับผู้เข้าชม (จาก Heehub: counter / daily)
 * นับ 1 ครั้งต่อเซสชัน แล้วคืนค่า [total, today]
 */
function visit_counter(): array
{
    $c = json_read('counter.json');
    $today = date('Y-m-d');
    if (($c['date'] ?? '') !== $today) {
        $c['date']  = $today;
        $c['today'] = 0;
    }
    $c['total'] = (int)($c['total'] ?? 0);
    $c['today'] = (int)($c['today'] ?? 0);
    if (empty($_SESSION['counted_visit'])) {
        $_SESSION['counted_visit'] = true;
        $c['total']++;
        $c['today']++;
        json_write('counter.json', $c);
    }
    return [$c['total'], $c['today']];
}
