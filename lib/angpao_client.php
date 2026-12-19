<?php
require_once __DIR__ . '/config.php';

/**
 * รับซองอั่งเปา TrueMoney เข้าวอลเลทของร้าน
 * คืนค่า: ['ok' => bool, 'amount' => float, 'voucher' => string, 'message' => string]
 */
function angpao_redeem(string $shopPhone, string $giftLink): array
{
    $url = 'https://foryou.xworms.xyz/api.php?' . http_build_query([
        'phone'    => $shopPhone,
        'giftLink' => $giftLink,
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 70,
    ]);
    $body = curl_exec($ch);
    curl_close($ch);

    if ($body === false) {
        return ['ok' => false, 'amount' => 0, 'voucher' => '', 'message' => 'เชื่อมต่อระบบซองอั่งเปาไม่ได้ กรุณาลองใหม่'];
    }
    $json = json_decode($body, true);
    if (!is_array($json)) {
        return ['ok' => false, 'amount' => 0, 'voucher' => '', 'message' => 'ระบบซองอั่งเปาตอบกลับผิดรูปแบบ'];
    }

    if (!empty($json['success'])) {
        $amount  = (float)($json['amount'] ?? 0);
        $voucher = (string)($json['voucherCode'] ?? '');
        if ($amount <= 0 || $voucher === '') {
            return ['ok' => false, 'amount' => 0, 'voucher' => '', 'message' => 'ข้อมูลซองไม่สมบูรณ์'];
        }
        return ['ok' => true, 'amount' => $amount, 'voucher' => $voucher, 'message' => ''];
    }

    $map = [
        'MISSING_PARAM'          => 'ข้อมูลไม่ครบถ้วน',
        'INVALID_PHONE'          => 'เบอร์วอลเลทของร้านตั้งค่าไม่ถูกต้อง',
        'INVALID_LINK_FORMAT'    => 'รูปแบบลิงก์ซองไม่ถูกต้อง',
        'VOUCHER_OUT_OF_STOCK'   => 'ซองอั่งเปานี้ถูกใช้ไปแล้ว',
        'VOUCHER_EXPIRED'        => 'ซองอั่งเปานี้หมดอายุแล้ว',
        'VOUCHER_NOT_FOUND'      => 'ไม่พบซองอั่งเปานี้',
        'CANNOT_GET_OWN_VOUCHER' => 'ไม่สามารถรับซองของตัวเองได้',
        'BLOCKED'                => 'ระบบซองอั่งเปาถูกบล็อกชั่วคราว กรุณาลองใหม่ภายหลัง',
        'NETWORK_ERROR'          => 'เชื่อมต่อ TrueMoney ไม่ได้ กรุณาลองใหม่',
        'TIMEOUT_ERROR'          => 'หมดเวลาการเชื่อมต่อ กรุณาลองใหม่',
    ];
    $code = (string)($json['error'] ?? '');
    return [
        'ok'      => false,
        'amount'  => 0,
        'voucher' => '',
        'message' => $map[$code] ?? 'รับซองอั่งเปาไม่สำเร็จ',
    ];
}
