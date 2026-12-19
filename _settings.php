<?php
if (!defined('DATA_DIR')) require_once __DIR__ . '/db.php';
$_st = json_read('settings.json');
$siteName     = htmlspecialchars($_st['site_name'] ?? 'Razex Studio');
$siteLogo     = htmlspecialchars($_st['logo'] ?? 'https://img2.pic.in.th/-Razex.webp');
$colorPrimary = htmlspecialchars($_st['color_primary'] ?? '#39c3fe');
$colorSec     = htmlspecialchars($_st['color_secondary'] ?? '#007bff');
$shopInfo     = htmlspecialchars($_st['shop_info'] ?? '');
$announcement = htmlspecialchars($_st['announcement'] ?? '');
$facebookUrl  = htmlspecialchars($_st['facebook'] ?? '');
$walletNumber = htmlspecialchars($_st['wallet'] ?? '');
$bankName     = htmlspecialchars($_st['bank_name'] ?? 'ไม่ได้ตั้งค่า');
$bankType     = htmlspecialchars($_st['bank_type'] ?? 'ไม่ได้ตั้งค่า');
$bankAccount  = htmlspecialchars($_st['bank_account'] ?? '-');
unset($_st);
