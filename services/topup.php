<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../lib/config.php';
require_once __DIR__ . '/../lib/slip_client.php';
require_once __DIR__ . '/../lib/angpao_client.php';
require_once __DIR__ . '/../lib/topup_ledger.php';
require_once __DIR__ . '/../lib/extras.php';

/**
 * เติมเงินพร้อมโบนัสจากโค้ดผู้แนะนำ (ถ้าผู้ใช้ผูกโค้ดไว้)
 * คืนค่า float = โบนัสที่เพิ่มให้ หรือ false ถ้า reference นี้เคยใช้แล้ว
 */
function credit_with_promo(int $uid, string $uname, string $provider, string $ref, float $amount, string $note)
{
    $p = promo_bonus($uid, $amount);
    $note2 = $p['bonus'] > 0 ? $note . ' + โบนัส ' . $p['code'] . ' ฿' . number_format($p['bonus'], 2) : $note;
    $ok = credit_topup($uid, $uname, $provider, $ref, $amount + $p['bonus'], $note2);
    if (!$ok) return false;
    promo_track($p['code'], $p['bonus']);
    return $p['bonus'];
}

function respond(array $payload): void
{
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
function fail(string $msg): void
{
    respond(['status' => 'error', 'message' => $msg]);
}

if (!isset($_SESSION['user_id'])) {
    fail('กรุณาเข้าสู่ระบบก่อน');
}

$action = trim($_POST['action'] ?? '');
$uid    = (int)$_SESSION['user_id'];
$uname  = (string)($_SESSION['username'] ?? '');

// ---------------------------------------------------------------
// เติมโค้ด (redeem) – ทำเป็นทรานแซกชันเพื่อกันใช้โค้ดซ้ำพร้อมกัน
// ---------------------------------------------------------------
if ($action === 'redeem') {
    $code = strtoupper(trim($_POST['code'] ?? ''));
    if ($code === '') fail('กรุณากรอกโค้ด');

    $result = db_transaction(function ($pdo) use ($code, $uid, $uname) {
        $codes = json_read('redeem_codes.json');
        $cIdx  = null;
        foreach ($codes as $i => $c) {
            if ($c['code'] === $code) { $cIdx = $i; break; }
        }
        if ($cIdx === null)            return ['error' => 'โค้ดไม่ถูกต้อง'];
        if (!empty($codes[$cIdx]['used'])) return ['error' => 'โค้ดนี้ถูกใช้ไปแล้ว'];

        $amount = (float)$codes[$cIdx]['amount'];
        $codes[$cIdx]['used']    = true;
        $codes[$cIdx]['used_by'] = $uid;
        $codes[$cIdx]['used_at'] = date('Y-m-d H:i:s');
        json_write('redeem_codes.json', $codes);

        $users = json_read('users.json');
        foreach ($users as $i => $u) {
            if ((int)$u['id'] === $uid) {
                $users[$i]['balance'] = round((float)($u['balance'] ?? 0) + $amount, 2);
                break;
            }
        }
        json_write('users.json', $users);

        $history   = json_read('topup_history.json');
        $history[] = [
            'id'         => json_next_id($history),
            'user_id'    => $uid,
            'username'   => $uname,
            'type'       => 'redeem',
            'amount'     => $amount,
            'note'       => 'โค้ด: ' . $code,
            'status'     => 'success',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        json_write('topup_history.json', $history);

        return ['amount' => $amount];
    });

    if (isset($result['error'])) fail($result['error']);
    respond([
        'status'      => 'success',
        'message'     => 'เติมโค้ดสำเร็จ! ได้รับ ฿' . number_format($result['amount']) . ' บาท',
        'new_balance' => user_balance($uid),
    ]);
}

// ---------------------------------------------------------------
// ซองอั่งเปา TrueMoney – เรียก API รับซองอัตโนมัติ แล้วเติมยอดให้ทันที
// ---------------------------------------------------------------
if ($action === 'truemoney') {
    $link = trim($_POST['link'] ?? '');
    if ($link === '') fail('กรุณากรอกลิงก์ซองอั่งเปา');
    if (!filter_var($link, FILTER_VALIDATE_URL) || stripos($link, 'gift.truemoney.com') === false) {
        fail('รูปแบบลิงก์ไม่ถูกต้อง');
    }

    // ตรวจรหัสซองจากลิงก์ก่อน เพื่อไม่เรียก API ซ้ำโดยไม่จำเป็น
    $linkCode = null;
    if (preg_match('/[?&]v=([A-Za-z0-9]+)/', $link, $m)) $linkCode = $m[1];
    if ($linkCode && topup_ref_used('angpao', $linkCode)) {
        fail('ซองอั่งเปานี้ถูกใช้ไปแล้ว');
    }

    $shopPhone = shop_wallet();
    if ($shopPhone === '') {
        fail('ระบบรับซองยังไม่ได้ตั้งค่าเบอร์วอลเลทของร้าน กรุณาติดต่อแอดมิน');
    }

    $res = angpao_redeem($shopPhone, $link);
    if (!$res['ok']) fail($res['message']);

    // ใช้ voucherCode จาก API เป็น reference หลัก กันเติมซ้ำ
    $bonus = credit_with_promo($uid, $uname, 'angpao', $res['voucher'], $res['amount'], 'ซองอั่งเปา TrueMoney');
    if ($bonus === false) {
        fail('ซองอั่งเปานี้ถูกใช้ไปแล้ว');
    }

    respond([
        'status'      => 'success',
        'message'     => 'เติมเงินสำเร็จ! ได้รับ ฿' . number_format($res['amount'] + $bonus, 2) . ' บาท' . ($bonus > 0 ? ' (รวมโบนัส ฿' . number_format($bonus, 2) . ')' : ''),
        'new_balance' => user_balance($uid),
    ]);
}

// ---------------------------------------------------------------
// สลิปโอนเงิน – ส่งรูปให้ SlipVerify ตรวจ แล้วเติมยอดตามที่ธนาคารยืนยัน
// ---------------------------------------------------------------
if ($action === 'slip') {
    if (!isset($_FILES['slip']) || $_FILES['slip']['error'] !== UPLOAD_ERR_OK) {
        fail('กรุณาแนบรูปสลิป');
    }

    $tmp  = $_FILES['slip']['tmp_name'];
    $info = @getimagesize($tmp);
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
    if ($info === false || !in_array($info['mime'], $allowedMime, true)) {
        @unlink($tmp);
        fail('ไฟล์ต้องเป็นรูปภาพ JPEG, PNG หรือ WEBP เท่านั้น');
    }

    // ยอดที่ผู้ใช้กรอก (ถ้ากรอก) ต้องตรงกับยอดในสลิป
    $typedAmount = isset($_POST['amount']) && $_POST['amount'] !== '' ? (float)$_POST['amount'] : null;

    // ส่งไฟล์ไปตรวจ แล้ว "ลบไฟล์ทันที" ไม่เก็บรูปสลิปไว้บนเซิร์ฟเวอร์
    $res = slip_verify_v2($tmp, $info['mime']);
    @unlink($tmp);

    if (!$res['ok']) fail($res['message']);

    $amount = $res['amount'];
    if ($typedAmount !== null && $typedAmount > 0 && abs($typedAmount - $amount) > 0.001) {
        fail('ยอดในสลิปไม่ตรงกับจำนวนที่แจ้ง (สลิป ฿' . number_format($amount, 2) . ')');
    }

    $bonus = credit_with_promo($uid, $uname, 'slip', $res['trans_id'], $amount, 'สลิปโอนเงิน');
    if ($bonus === false) {
        fail('สลิปนี้เคยถูกใช้เติมเงินไปแล้ว');
    }

    respond([
        'status'      => 'success',
        'message'     => 'เติมเงินสำเร็จ! ได้รับ ฿' . number_format($amount + $bonus, 2) . ' บาท' . ($bonus > 0 ? ' (รวมโบนัส ฿' . number_format($bonus, 2) . ')' : ''),
        'new_balance' => user_balance($uid),
    ]);
}

// ---------------------------------------------------------------
// ผูกโค้ดผู้แนะนำ – ผูกได้ครั้งเดียว แล้วจะได้โบนัสทุกครั้งที่เติมเงิน
// ---------------------------------------------------------------
if ($action === 'set_promo') {
    $code = strtoupper(trim($_POST['code'] ?? ''));
    if ($code === '') fail('กรุณากรอกโค้ดผู้แนะนำ');
    $valid = false;
    foreach (promo_codes_all() as $p) {
        if (strtoupper((string)$p['code']) === $code && !empty($p['active'])) { $valid = true; break; }
    }
    if (!$valid) fail('โค้ดผู้แนะนำไม่ถูกต้องหรือถูกปิดใช้งาน');

    $r = db_transaction(function ($pdo) use ($uid, $code) {
        $users = json_read('users.json');
        foreach ($users as $i => $u) {
            if ((int)$u['id'] !== $uid) continue;
            if (!empty($u['promo_code'])) return ['error' => 'คุณผูกโค้ดผู้แนะนำไปแล้ว ผูกได้เพียงครั้งเดียว'];
            $users[$i]['promo_code'] = $code;
            json_write('users.json', $users);
            return ['ok' => true];
        }
        return ['error' => 'ไม่พบผู้ใช้'];
    });
    if (isset($r['error'])) fail($r['error']);
    respond(['status' => 'success', 'message' => "ผูกโค้ด $code สำเร็จ! เติมเงินครั้งต่อไปรับโบนัสทันที"]);
}

fail('คำสั่งไม่ถูกต้อง');
