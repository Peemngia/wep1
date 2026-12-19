<?php
/**
 * อ่านค่าตั้งค่า: ลำดับความสำคัญ Environment Variable > config/secrets.php > ค่าเริ่มต้น
 */
function cfg(string $key, $default = null)
{
    static $secrets = null;
    if ($secrets === null) {
        $file    = __DIR__ . '/../config/secrets.php';
        $secrets = is_file($file) ? (require $file) : [];
        if (!is_array($secrets)) $secrets = [];
    }
    $env = getenv($key);
    if ($env !== false && $env !== '') return $env;
    return $secrets[$key] ?? $default;
}

/**
 * เบอร์วอลเลทร้าน: ใช้ค่าที่แอดมินตั้งไว้หลังบ้าน (settings.wallet) ก่อน
 * ถ้ายังไม่ได้ตั้ง จะใช้ SHOP_WALLET_PHONE จาก config/secrets.php
 */
function shop_wallet(): string
{
    if (!function_exists('json_read')) require_once __DIR__ . '/../db.php';
    $st = json_read('settings.json');
    $w  = preg_replace('/[^0-9]/', '', (string)($st['wallet'] ?? ''));
    if (preg_match('/^0\d{9}$/', $w)) return $w;
    $fallback = preg_replace('/[^0-9]/', '', (string)cfg('SHOP_WALLET_PHONE', ''));
    return preg_match('/^0\d{9}$/', $fallback) ? $fallback : '';
}
