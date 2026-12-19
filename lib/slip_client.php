<?php
require_once __DIR__ . '/config.php';

/**
 * เรียก SlipVerify v2 (ส่งรูปสลิปไปให้ระบบอ่าน QR + OCR อัตโนมัติ)
 * คืนค่า: ['ok' => bool, 'amount' => float, 'trans_id' => string, 'code' => string, 'message' => string]
 */
function slip_verify_v2(string $filePath, string $mime): array
{
    $apiKey = cfg('SLIP_API_KEY');
    if (empty($apiKey)) {
        return fail_result('NOT_CONFIGURED', 'ระบบตรวจสลิปยังไม่ได้ตั้งค่า กรุณาติดต่อแอดมิน');
    }

    $fields = [
        'slip' => new CURLFile($filePath, $mime, 'slip'),
    ];
    // ตรวจผู้รับเงิน: ต้องเป็นวอลเล็ทของร้านเท่านั้น
    $wallet = shop_wallet();
    if ($wallet !== '') $fields['expected_account_no'] = $wallet;

    $ch = curl_init('https://api.nearbyshop.xyz/slipVerify/v2');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $fields,
        CURLOPT_HTTPHEADER     => ['X-API-Key: ' . $apiKey],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 60,
    ]);
    $body = curl_exec($ch);
    curl_close($ch);

    if ($body === false) {
        return fail_result('NETWORK_ERROR', 'เชื่อมต่อระบบตรวจสลิปไม่ได้ กรุณาลองใหม่');
    }
    $json = json_decode($body, true);
    if (!is_array($json)) {
        return fail_result('UPSTREAM_INVALID', 'ระบบตรวจสลิปตอบกลับผิดรูปแบบ');
    }

    if (($json['status'] ?? '') === 'success') {
        $data   = $json['data'] ?? [];
        $amount = (float)($json['extracted_amount'] ?? $data['amount'] ?? 0);
        $transId = (string)($data['trans_id'] ?? '');
        if ($amount <= 0 || $transId === '') {
            return fail_result('SLIP_DATA_INCOMPLETE', 'ข้อมูลสลิปไม่สมบูรณ์');
        }
        return ['ok' => true, 'amount' => $amount, 'trans_id' => $transId, 'code' => '', 'message' => ''];
    }

    return fail_result((string)($json['code'] ?? 'UNKNOWN'), '');
}

/** แปลง error code จาก API เป็นข้อความภาษาไทยที่ปลอดภัยสำหรับแสดงให้ลูกค้า */
function fail_result(string $code, string $message): array
{
    $map = [
        'RECEIVER_NAME_MISMATCH'    => 'ผู้รับเงินในสลิปไม่ตรงกับวอลเล็ทของร้าน',
        'RECEIVER_BANK_MISMATCH'    => 'ผู้รับเงินในสลิปไม่ตรงกับวอลเล็ทของร้าน',
        'RECEIVER_ACCOUNT_MISMATCH' => 'ผู้รับเงินในสลิปไม่ตรงกับวอลเล็ทของร้าน',
        'AMOUNT_MISMATCH'           => 'ยอดเงินในสลิปไม่ตรงกับจำนวนที่แจ้ง',
        'QR_NOT_FOUND'              => 'อ่าน QR Code ในสลิปไม่ได้ กรุณาส่งรูปที่ชัดขึ้น',
        'SLIP_DATA_INCOMPLETE'      => 'ข้อมูลสลิปไม่สมบูรณ์ ไม่สามารถตรวจสอบได้',
        'DUPLICATE_SLIP'            => 'สลิปนี้เคยถูกใช้เติมเงินไปแล้ว',
    ];
    return [
        'ok'       => false,
        'amount'   => 0,
        'trans_id' => '',
        'code'     => $code,
        'message'  => $map[$code] ?? ($message !== '' ? $message : 'ตรวจสอบสลิปไม่สำเร็จ กรุณาลองใหม่'),
    ];
}
