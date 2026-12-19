<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/extras.php';

// โฟลเดอร์รากของเว็บ ใช้เป็น <base> ให้ลิงก์ CSS/JS/AJAX ชี้ไปที่เดิมไม่ว่า URL จะมี / ท้ายหรือไม่
$adminBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/') . '/';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$users    = json_read('users.json');
$currentUser = null;
foreach ($users as $u) {
    if ($u['id'] == $_SESSION['user_id']) { $currentUser = $u; break; }
}
if (!$currentUser || ($currentUser['role'] ?? 0) != 1) {
    header('Location: home.php'); exit;
}

$products   = json_read('products.json');
$qaRows     = qa_all();
$recomIds   = recom_ids();
$promoRows  = promo_codes_all();
$categories = json_read('categories.json');
$orders     = json_read('orders.json');
$topups     = json_read('topup_history.json');
$codes      = json_read('redeem_codes.json');
$st = json_read('settings.json');
$mBgUrl     = (string)($st['bg_url'] ?? '');
$mBgOverlay = (float)($st['bg_overlay'] ?? 0.6);
$mMusicOn   = (int)($st['music_enabled'] ?? 1) === 1;
$mMusicUrl  = (string)($st['music_url'] ?? '');
$mMusicTitle= (string)($st['music_title'] ?? 'เพลงพื้นหลัง');
$mMusicVol  = (int)round(((float)($st['music_volume'] ?? 0.5)) * 100);

$totalRevenue   = array_sum(array_column($orders, 'total'));
$today          = date('Y-m-d');
$month          = date('Y-m');
$ordersToday    = count(array_filter($orders, fn($o) => strpos($o['created_at'], $today) === 0));
$ordersMonth    = count(array_filter($orders, fn($o) => strpos($o['created_at'], $month) === 0));
$pendingTopups  = count(array_filter($topups, fn($t) => ($t['status'] ?? '') === 'pending'));
$totalStock     = array_sum(array_column($products, 'stock'));

require_once __DIR__ . '/lib/stock.php';
require_once __DIR__ . '/lib/wheel.php';
$stockItems    = stock_items_all();
$stockLog      = array_reverse(json_read('stock_log.json'));
$wheelPrizes   = wheel_prizes();
$wheelSettings = wheel_settings();
$wheelTotalW   = max(1, array_sum(array_column($wheelPrizes, 'weight')));
$spinHistory   = array_reverse(json_read('spin_history.json'));

// รายได้ย้อนหลัง 7 วัน (สำหรับกราฟแดชบอร์ด)
$revenueDays = [];
for ($d = 6; $d >= 0; $d--) {
    $revenueDays[date('Y-m-d', strtotime("-{$d} days"))] = 0.0;
}
foreach ($orders as $o) {
    $day = substr((string)($o['created_at'] ?? ''), 0, 10);
    if (isset($revenueDays[$day])) $revenueDays[$day] += (float)($o['total'] ?? $o['price'] ?? 0);
}
$revenueMax = max(1, max($revenueDays));

$catMap = [];
foreach ($categories as $cat) { $catMap[$cat['id']] = $cat['name']; }

// แยกคำนำหน้า ชื่อ และนามสกุล สำหรับบัญชีธนาคาร
$bankName = $st['bank_name'] ?? '';
$titlesList = ['นางสาว', 'ด.ช.', 'ด.ญ.', 'นาย', 'นาง'];
$bankTitle = 'นาย';
$bankFirst = $bankName;
$bankLast = '';

foreach ($titlesList as $t) {
    if (strpos($bankName, $t) === 0) {
        $bankTitle = $t;
        $bankFirst = trim(substr($bankName, strlen($t)));
        break;
    }
}
$parts = explode(' ', $bankFirst, 2);
if (count($parts) == 2) {
    $bankFirst = $parts[0];
    $bankLast = $parts[1];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<base href="<?= htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8') ?>">
<title>Admin Panel - <?= htmlspecialchars($st["site_name"] ?? "Admin") ?></title>
<link rel="stylesheet" href="services/vendor/bootstrap-5.3.0/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="services/vendor/fonts.css" rel="stylesheet">
    <link rel="stylesheet" href="services/styles/theme.css">
    <link rel="stylesheet" href="services/styles/responsive.css">
    <link rel="stylesheet" href="services/styles/admin.css">
    <link rel="stylesheet" href="services/styles/admin-premium.css">
    <style>
    /* ===== แก้ตารางให้เป็นธีมมืดทั้งหมด (Bootstrap ใส่พื้นขาวให้ทุกช่องตาราง) ===== */
    .admin-table {
        --bs-table-bg: transparent;
        --bs-table-accent-bg: transparent;
        --bs-table-striped-bg: rgba(255,255,255,.02);
        --bs-table-hover-bg: rgba(57,195,254,.06);
        --bs-table-border-color: rgba(57,195,254,.12);
        color: rgba(255,255,255,.88) !important;
        background: transparent !important;
    }
    .admin-table > :not(caption) > * > * {
        background-color: transparent !important;
        color: rgba(255,255,255,.88) !important;
        box-shadow: none !important;
    }
    .admin-table > tbody > tr:hover > * { background-color: rgba(57,195,254,.06) !important; }
    .admin-table > thead > tr > th {
        background-color: rgba(57,195,254,.16) !important;
        color: #fff !important;
    }
    .admin-table code { color: var(--main) !important; background: rgba(57,195,254,.1); padding: 2px 6px; border-radius: 6px; }
    .admin-table small, .admin-table .text-muted { color: rgba(255,255,255,.6) !important; }
    .admin-table img { background: rgba(255,255,255,.04); }
    .table-responsive { border-radius: 12px; }
    </style>
</head>
<body data-no-site-music data-no-site-bg>

<!-- TOPBAR -->
<div class="admin-topbar">
    <div class="brand"><i class="fa-solid fa-screwdriver-wrench"></i> Admin Panel</div>
    <div class="topbar-right">
        <span style="color:rgba(255,255,255,.6); font-size:13px;"><i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($currentUser['username']) ?></span>
        <a href="home.php"><i class="fa-solid fa-house me-1"></i>หน้าหลัก</a>
        <a href="logout.php" style="color:#ff6b7a;"><i class="fa-solid fa-right-from-bracket me-1"></i>ออกจากระบบ</a>
    </div>
</div>

<div class="admin-layout">

<!-- SIDEBAR -->
<div class="admin-sidebar">
    <div class="side-group">
        <div class="side-label">ภาพรวม</div>
        <a href="#" class="active" onclick="showSec(event,'dashboard',this)"><i class="fa-solid fa-chart-line"></i>แดชบอร์ด</a>
    </div>

    <div class="side-group">
        <div class="side-label">การเงิน / เติมเงิน</div>
        <a href="#" onclick="showSec(event,'topup',this)" style="position:relative;">
        <i class="fa-solid fa-coins"></i>ตรวจสอบเติมเงิน
        <?php if ($pendingTopups > 0): ?>
        <span class="badge-pending" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);"><?= $pendingTopups ?></span>
        <?php endif; ?>
    </a>
        <a href="#" onclick="showSec(event,'payment',this)"><i class="fa-solid fa-wallet"></i>ช่องทางเติมเงิน</a>
        <a href="#" onclick="showSec(event,'vouchers',this)"><i class="fa-solid fa-ticket"></i>โค้ด Redeem</a>
        <a href="#" onclick="showSec(event,'orders',this)"><i class="fa-solid fa-receipt"></i>ประวัติคำสั่งซื้อ</a>
    </div>

    <div class="side-group">
        <div class="side-label">หน้าร้าน</div>
        <a href="#" onclick="showSec(event,'settings',this)"><i class="fa-solid fa-gear"></i>ตั้งค่าเว็บไซต์</a>
        <a href="#" onclick="showSec(event,'banners',this)"><i class="fa-solid fa-image"></i>แบนเนอร์ (Slider)</a>
        <a href="#" onclick="showSec(event,'shortcuts',this)"><i class="fa-solid fa-link"></i>ปุ่มทางลัด</a>
        <a href="#" onclick="showSec(event,'promos',this)"><i class="fa-solid fa-fire"></i>รูปโปรโมชั่น</a>
        <a href="#" onclick="showSec(event,'media',this)"><i class="fa-solid fa-palette"></i>พื้นหลัง &amp; เพลง</a>
    </div>

    <div class="side-group">
        <div class="side-label">สินค้าและสต็อก</div>
        <a href="#" onclick="showSec(event,'categories',this)"><i class="fa-solid fa-layer-group"></i>จัดการหมวดหมู่</a>
        <a href="#" onclick="showSec(event,'products',this)"><i class="fa-solid fa-box"></i>จัดการสินค้า</a>
        <a href="#" onclick="showSec(event,'stock',this)"><i class="fa-solid fa-warehouse"></i>นำเข้าสต็อก</a>
        <a href="admin_reports.php"><i class="fa-solid fa-chart-column"></i>รายงาน &amp; สต็อกต่ำ / รีวิว</a>
    </div>

    <div class="side-group">
        <div class="side-label">ผู้ใช้และกิจกรรม</div>
        <a href="#" onclick="showSec(event,'users',this)"><i class="fa-solid fa-users"></i>จัดการผู้ใช้</a>
        <a href="#" onclick="showSec(event,'wheel',this)"><i class="fa-solid fa-circle-notch"></i>วงล้อเสี่ยงโชค</a>
        <a href="#" onclick="showSec(event,'qa',this)"><i class="fa-solid fa-circle-question"></i>คำถามที่พบบ่อย (Q&amp;A)</a>
        <a href="#" onclick="showSec(event,'recom',this)"><i class="fa-solid fa-star"></i>สินค้าแนะนำ</a>
        <a href="#" onclick="showSec(event,'promo',this)"><i class="fa-solid fa-user-plus"></i>โค้ดผู้แนะนำ</a>
    </div>
</div>

<!-- MAIN -->
<div class="admin-main">

<!-- ===== DASHBOARD ===== -->
<div id="sec-dashboard" class="admin-section active">
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-chart-line me-2"></i>แดชบอร์ด</h4>
        </div>
        <div class="admin-panel-body">
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-num"><?= count($users) ?></div>
                        <div class="stat-label">ผู้ใช้ทั้งหมด</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card success">
                        <div class="stat-num">฿<?= number_format($totalRevenue, 0) ?></div>
                        <div class="stat-label">รายได้ทั้งหมด</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-num"><?= count($products) ?></div>
                        <div class="stat-label">สินค้าทั้งหมด</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card <?= $pendingTopups > 0 ? 'danger' : '' ?>">
                        <div class="stat-num"><?= $pendingTopups ?></div>
                        <div class="stat-label">รออนุมัติเติมเงิน</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-num"><?= $ordersToday ?></div>
                        <div class="stat-label">คำสั่งซื้อวันนี้</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-num"><?= $ordersMonth ?></div>
                        <div class="stat-label">คำสั่งซื้อเดือนนี้</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-num"><?= count($orders) ?></div>
                        <div class="stat-label">คำสั่งซื้อทั้งหมด</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-num"><?= $totalStock ?></div>
                        <div class="stat-label">สต็อกรวม</div>
                    </div>
                </div>
            </div>
            <div class="mb-2" style="color:rgba(255,255,255,.6); font-size:13px;"><i class="fa-solid fa-chart-column me-2"></i>รายได้ 7 วันล่าสุด (บาท)</div>
            <div class="rev-chart mb-4">
                <?php foreach ($revenueDays as $day => $sum): $h = (int)round($sum / $revenueMax * 100); ?>
                <div class="rev-col" title="<?= $day ?>: ฿<?= number_format($sum, 2) ?>">
                    <div class="rev-val">฿<?= number_format($sum, 0) ?></div>
                    <div class="rev-bar" style="height:<?= max(3, $h) ?>%"></div>
                    <div class="rev-day"><?= date('d/m', strtotime($day)) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="mb-2" style="color:rgba(255,255,255,.6); font-size:13px;"><i class="fa-solid fa-clock-rotate-left me-2"></i>คำสั่งซื้อล่าสุด</div>
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>#</th><th>ผู้ซื้อ</th><th>สินค้า</th><th>ราคา</th><th>วันที่</th></tr></thead>
                    <tbody>
                    <?php foreach(array_slice(array_reverse($orders), 0, 8) as $o): ?>
                    <tr>
                        <td><?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['username']) ?></td>
                        <td><?= htmlspecialchars($o['product_name']) ?></td>
                        <td><?= number_format($o['total']) ?> บาท</td>
                        <td style="white-space:nowrap;"><?= $o['created_at'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($orders)): ?>
                    <tr><td colspan="5" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีรายการ</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== SETTINGS (GENERAL) ===== -->
<div id="sec-settings" class="admin-section">
    
    <div class="admin-panel mb-4">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-gear me-2"></i>ตั้งค่าเว็บไซต์ทั่วไป</h4></div>
        <div class="admin-panel-body">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">ชื่อเว็บไซต์</label>
                    <input type="text" id="st-name" class="form-control" value="<?= htmlspecialchars($st['site_name'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">URL โลโก้ร้านค้า</label>
                    <input type="text" id="st-logo" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($st['logo'] ?? '') ?>" oninput="previewLogo(this.value)">
                    <div id="logo-preview" class="mt-2">
                        <?php if(!empty($st['logo'])): ?>
                            <img src="<?= htmlspecialchars($st['logo']) ?>" style="max-height:60px;border-radius:8px;" onerror="this.style.display='none'">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">สีหลัก</label>
                    <div class="d-flex gap-2">
                        <input type="color" id="st-color1" class="form-control form-control-color" value="<?= htmlspecialchars($st['color_primary'] ?? '#39c3fe') ?>" style="width:50px;padding:2px;">
                        <input type="text" id="st-color1-text" class="form-control" value="<?= htmlspecialchars($st['color_primary'] ?? '#39c3fe') ?>">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">สีรอง</label>
                    <div class="d-flex gap-2">
                        <input type="color" id="st-color2" class="form-control form-control-color" value="<?= htmlspecialchars($st['color_secondary'] ?? '#0d99ff') ?>" style="width:50px;padding:2px;">
                        <input type="text" id="st-color2-text" class="form-control" value="<?= htmlspecialchars($st['color_secondary'] ?? '#0d99ff') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <div class="adm-note mb-2">ตัวอย่างสีปุ่มหลักและปุ่มรอง (บันทึกแล้วจะใช้กับทุกหน้าร้านและหลังบ้าน)</div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" id="st-color-preview-primary" class="btn fw-bold" style="background:<?= htmlspecialchars($st['color_primary'] ?? '#39c3fe') ?>;color:#fff;border:0;">ตัวอย่างปุ่มหลัก</button>
                        <button type="button" id="st-color-preview-secondary" class="btn fw-bold" style="background:<?= htmlspecialchars($st['color_secondary'] ?? '#0d99ff') ?>;color:#fff;border:0;">ตัวอย่างปุ่มรอง</button>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">คำประกาศ (แสดงบนหน้าหลัก)</label>
                    <input type="text" id="st-announcement" class="form-control" placeholder="ประกาศสำคัญ..." value="<?= htmlspecialchars($st['announcement'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">คำอธิบายร้านค้า</label>
                    <textarea id="st-desc" class="form-control" rows="3"><?= htmlspecialchars($st['shop_info'] ?? '') ?></textarea>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Facebook Page URL</label>
                    <input type="text" id="st-fb" class="form-control" placeholder="https://facebook.com/..." value="<?= htmlspecialchars($st['facebook'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Webhook Discord (แจ้งเตือน)</label>
                    <input type="text" id="st-webhook" class="form-control" placeholder="https://discord.com/api/webhooks/..." value="<?= htmlspecialchars($st['discord_webhook'] ?? '') ?>">
                </div>
                <div class="col-12"><hr><div class="adm-note"><i class="fa-solid fa-image me-1"></i>ตั้งค่ารูปพื้นหลังและเพลงได้ที่เมนู <a href="#" onclick="showSec(event,'media',document.querySelector('.admin-sidebar a[onclick*=media]'))" style="color:var(--main)">พื้นหลัง &amp; เพลง</a></div></div>
                <div class="col-12 mt-4">
                    <button class="btn btn-main w-100 fw-bold" onclick="saveGeneralSettings()">
                        <i class="fa-solid fa-floppy-disk me-2"></i>บันทึกการตั้งค่าเว็บไซต์
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ===== พื้นหลัง & เพลง ===== -->
<div id="sec-media" class="admin-section">
    <div class="admin-panel mb-4">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-image me-2"></i>รูปพื้นหลังเว็บไซต์</h4>
            <span class="adm-chip"><i class="fa-solid fa-globe"></i>แสดงทุกหน้าของเว็บ (ไม่รวมหน้าแอดมิน)</span>
        </div>
        <div class="admin-panel-body">
            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <label class="form-label">อัปโหลดรูปจากเครื่อง (JPG / PNG / WEBP / GIF ไม่เกิน 5 MB)</label>
                    <div class="adm-dropzone" id="bg-drop">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <div>ลากไฟล์มาวางที่นี่ หรือคลิกเพื่อเลือกไฟล์</div>
                        <small>แนะนำขนาด 1920×1080 px ขึ้นไป</small>
                    </div>
                    <input type="file" id="bg-file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>

                    <label class="form-label mt-4">หรือใส่ลิงก์รูป (https://...)</label>
                    <div class="input-group">
                        <input type="text" id="bg-url" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($mBgUrl) ?>">
                        <button class="btn btn-secondary" type="button" onclick="mediaUseBgUrl()"><i class="fa-solid fa-link me-1"></i>ใช้ลิงก์นี้</button>
                    </div>

                    <label class="form-label mt-4">ความทึบของฉากทับรูป: <span id="bg-ov-val"><?= (int)round($mBgOverlay * 100) ?></span>%</label>
                    <input type="range" id="bg-ov" class="form-range" min="0" max="90" step="5" value="<?= (int)round($mBgOverlay * 100) ?>">
                    <div class="adm-note">ยิ่งมาก ตัวหนังสือยิ่งอ่านง่าย แต่รูปจะจางลง</div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button class="btn btn-main fw-bold" onclick="mediaSaveBg()"><i class="fa-solid fa-floppy-disk me-1"></i>บันทึกพื้นหลัง</button>
                        <button class="btn btn-adm-del" onclick="mediaRemoveBg()" <?= $mBgUrl === '' ? 'disabled' : '' ?>><i class="fa-solid fa-trash me-1"></i>ลบพื้นหลัง</button>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">ตัวอย่างหน้าเว็บ</label>
                    <div class="adm-preview-bg" id="bg-preview" style="background-image:<?= $mBgUrl !== '' ? 'url(&quot;' . htmlspecialchars($mBgUrl) . '&quot;)' : 'none' ?>;">
                        <div class="adm-overlay" id="bg-preview-ov" style="background: rgba(255,255,255,<?= $mBgOverlay ?>);"></div>
                        <div class="adm-sample"><?= htmlspecialchars($st['site_name'] ?? 'Razex Studio') ?></div>
                    </div>
                    <div class="adm-note mt-2" id="bg-note"><?= $mBgUrl !== '' ? 'กำลังใช้: ' . htmlspecialchars($mBgUrl) : 'ยังไม่ได้ตั้งพื้นหลัง (ใช้สีเดิมของเว็บ)' ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-music me-2"></i>เพลงพื้นหลัง</h4>
            <span class="music-bars <?= $mMusicOn ? 'on' : '' ?>" id="music-bars"><span></span><span></span><span></span></span>
        </div>
        <div class="admin-panel-body">
            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="music-on" <?= $mMusicOn ? 'checked' : '' ?>>
                        <label class="form-check-label" for="music-on">เปิดเพลงพื้นหลังทุกหน้า (เล่นเองเมื่อผู้เข้าชมเปิดเว็บ)</label>
                    </div>

                    <label class="form-label">ชื่อเพลง (แสดงบนหน้าเว็บ)</label>
                    <input type="text" id="music-title" class="form-control" maxlength="80" value="<?= htmlspecialchars($mMusicTitle) ?>" placeholder="เช่น Lofi Chill Night">

                    <label class="form-label mt-4" for="music-url">ลิงก์วิดีโอ YouTube</label>
                    <input type="url" id="music-url" class="form-control" value="<?= htmlspecialchars($mMusicUrl) ?>" placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX">
                    <div class="adm-note mt-2">ระบบเล่นเสียงจาก YouTube โดยตรง และไม่รับอัปโหลดไฟล์ MP3 หรือไฟล์เพลงอื่น</div>
                    <label class="form-label mt-4">ระดับเสียง: <span id="music-vol-val"><?= $mMusicVol ?></span>%</label>
                    <input type="range" id="music-vol" class="form-range" min="0" max="100" value="<?= $mMusicVol ?>" oninput="document.getElementById('music-vol-val').textContent=this.value">

                    <button class="btn btn-main w-100 fw-bold mt-4" onclick="mediaSaveMusic()"><i class="fa-solid fa-floppy-disk me-1"></i>บันทึกการตั้งค่าเพลง</button>
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">เล่นตัวอย่าง</label>
                    <div class="p-3" style="background:rgba(57,195,254,.06);border:1px solid rgba(57,195,254,.18);border-radius:14px;">
                        <div class="fw-semibold mb-2"><i class="fa-solid fa-music me-1" style="color:var(--main)"></i><span id="music-title-view"><?= htmlspecialchars($mMusicTitle) ?></span></div>
                        <a id="music-preview" class="btn btn-secondary" href="https://www.youtube.com" target="_blank" rel="noopener noreferrer">เปิดวิดีโอตัวอย่างบน YouTube</a>
                        <div class="adm-note mt-2">ตัวอย่างนี้เล่นในหน้านี้เท่านั้น บนหน้าเว็บเพลงจะเริ่มเองเมื่อผู้เข้าชมเปิดเว็บ (ถ้าเบราว์เซอร์อนุญาต)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== BANNERS ===== -->
<div id="sec-banners" class="admin-section">
    <!-- แบนเนอร์ -->
    <div class="admin-panel mb-4">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-image me-2"></i>จัดการแบนเนอร์ (Slider)</h4>
            <button class="btn btn-adm-add btn-sm" onclick="addBannerRow()"><i class="fa-solid fa-plus me-1"></i>เพิ่มแบนเนอร์</button>
        </div>
        <div class="admin-panel-body">
            <p style="color:rgba(255,255,255,.5);font-size:12px;"><i class="fa-solid fa-circle-info me-1"></i>ใส่ URL รูปภาพแบนเนอร์ที่ต้องการแสดงในหน้าหลัก</p>
            <div id="banner-list">
                <?php $banners = $st['banners'] ?? []; foreach ($banners as $bi => $burl): ?>
                <div class="d-flex gap-2 mb-2 banner-row">
                    <input type="text" class="form-control banner-url" value="<?= htmlspecialchars($burl) ?>" placeholder="https://...">
                    <?php if(!empty($burl)): ?>
                    <img src="<?= htmlspecialchars($burl) ?>" style="height:36px;width:56px;object-fit:cover;border-radius:6px;flex-shrink:0;" onerror="this.style.display='none'">
                    <?php endif; ?>
                    <button class="btn btn-adm-del btn-sm flex-shrink-0" onclick="this.closest('.banner-row').remove()"><i class="fa-solid fa-trash"></i></button>
                </div>
                <?php endforeach; ?>
                <?php if(empty($banners)): ?>
                <div class="d-flex gap-2 mb-2 banner-row">
                    <input type="text" class="form-control banner-url" placeholder="https://...">
                    <button class="btn btn-adm-del btn-sm flex-shrink-0" onclick="this.closest('.banner-row').remove()"><i class="fa-solid fa-trash"></i></button>
                </div>
                <?php endif; ?>
            </div>
            <button class="btn btn-main w-100 mt-2 fw-bold" onclick="saveBanners()">
                <i class="fa-solid fa-floppy-disk me-2"></i>บันทึกแบนเนอร์
            </button>
        </div>
    </div>

</div>

<!-- ===== SHORTCUTS ===== -->
<div id="sec-shortcuts" class="admin-section">
    <!-- ปุ่มทางลัด -->
    <div class="admin-panel mb-4">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-link me-2"></i>ปุ่มทางลัด (Shortcut Buttons)</h4>
            <button class="btn btn-adm-add btn-sm" onclick="addShortcutRow()"><i class="fa-solid fa-plus me-1"></i>เพิ่มปุ่ม</button>
        </div>
        <div class="admin-panel-body">
            <p style="color:rgba(255,255,255,.5);font-size:12px;"><i class="fa-solid fa-circle-info me-1"></i>ปุ่มลัดที่แสดงในหน้าหลักพร้อมรูปภาพและลิงก์</p>
            <div id="shortcut-list">
                <?php $shortcuts = $st['shortcuts'] ?? []; foreach ($shortcuts as $sc): ?>
                <div class="row g-2 mb-2 shortcut-row align-items-center">
                    <div class="col-5"><input type="text" class="form-control sc-image" value="<?= htmlspecialchars($sc['image'] ?? '') ?>" placeholder="URL รูปภาพ https://..."></div>
                    <div class="col-5"><input type="text" class="form-control sc-link" value="<?= htmlspecialchars($sc['link'] ?? '') ?>" placeholder="ลิงก์ เช่น shop.php"></div>
                    <div class="col-2 d-flex justify-content-end"><button class="btn btn-adm-del btn-sm" onclick="this.closest('.shortcut-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($shortcuts)): ?>
                <div class="row g-2 mb-2 shortcut-row align-items-center">
                    <div class="col-5"><input type="text" class="form-control sc-image" placeholder="URL รูปภาพ https://..."></div>
                    <div class="col-5"><input type="text" class="form-control sc-link" placeholder="ลิงก์ เช่น shop.php"></div>
                    <div class="col-2 d-flex justify-content-end"><button class="btn btn-adm-del btn-sm" onclick="this.closest('.shortcut-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                </div>
                <?php endif; ?>
            </div>
            <button class="btn btn-main w-100 mt-2 fw-bold" onclick="saveShortcuts()">
                <i class="fa-solid fa-floppy-disk me-2"></i>บันทึกปุ่มทางลัด
            </button>
        </div>
    </div>

</div>

<!-- ===== PROMOS ===== -->
<div id="sec-promos" class="admin-section">
    <!-- รูปภาพโปรโมชั่น -->
    <div class="admin-panel mb-4">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-fire me-2"></i>รูปภาพโปรโมชั่น (สูงสุด 5 รูป)</h4>
            <button class="btn btn-adm-add btn-sm" onclick="addPromoRow()"><i class="fa-solid fa-plus me-1"></i>เพิ่มรูป</button>
        </div>
        <div class="admin-panel-body">
            <p style="color:rgba(255,255,255,.5);font-size:12px;"><i class="fa-solid fa-circle-info me-1"></i>รูปภาพประเภทสินค้า/โปรโมชั่น แสดงในหน้าหลัก (สูงสุด 5 รูป)</p>
            <div id="promo-list">
                <?php $promos = $st['promo_images'] ?? []; foreach ($promos as $pr): ?>
                <div class="row g-2 mb-2 promo-row align-items-center">
                    <div class="col-5"><input type="text" class="form-control pr-image" value="<?= htmlspecialchars($pr['image'] ?? '') ?>" placeholder="URL รูปภาพ https://..."></div>
                    <div class="col-5"><input type="text" class="form-control pr-link" value="<?= htmlspecialchars($pr['link'] ?? '') ?>" placeholder="ลิงก์ เช่น shop.php"></div>
                    <div class="col-2 d-flex justify-content-end"><button class="btn btn-adm-del btn-sm" onclick="this.closest('.promo-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($promos)): ?>
                <div class="row g-2 mb-2 promo-row align-items-center">
                    <div class="col-5"><input type="text" class="form-control pr-image" placeholder="URL รูปภาพ https://..."></div>
                    <div class="col-5"><input type="text" class="form-control pr-link" placeholder="ลิงก์ เช่น shop.php"></div>
                    <div class="col-2 d-flex justify-content-end"><button class="btn btn-adm-del btn-sm" onclick="this.closest('.promo-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                </div>
                <?php endif; ?>
            </div>
            <button class="btn btn-main w-100 mt-2 fw-bold" onclick="savePromos()">
                <i class="fa-solid fa-floppy-disk me-2"></i>บันทึกรูปโปรโมชั่น
            </button>
        </div>
    </div>
</div>

<!-- ===== PAYMENT SETTINGS ===== -->
<div id="sec-payment" class="admin-section">
    <div class="admin-panel mb-4">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-wallet me-2"></i>ตั้งค่าช่องทางการเติมเงิน</h4></div>
        <div class="admin-panel-body">
            <div class="row g-3">
                <!-- TrueWallet -->
                <div class="col-12">
                    <div class="p-3 mb-2" style="background: rgba(255,255,255,.03); border-radius: 10px; border: 1px solid rgba(57,195,254,.15);">
                        <h5 style="font-size: 15px; color: var(--main); margin-bottom: 15px;">ระบบอั่งเปา TrueWallet</h5>
                        <label class="form-label">เบอร์ TrueWallet สำหรับรับเงิน</label>
                        <input type="text" id="st-wallet" class="form-control" placeholder="0812345678" value="<?= htmlspecialchars($st['wallet'] ?? '') ?>">
                    </div>
                </div>
                
                <!-- Bank Account -->
                <div class="col-12">
                    <div class="p-3" style="background: rgba(255,255,255,.03); border-radius: 10px; border: 1px solid rgba(57,195,254,.15);">
                        <h5 style="font-size: 15px; color: var(--main); margin-bottom: 15px;">ระบบโอนเงินผ่านธนาคาร</h5>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">ชื่อธนาคาร</label>
                                <input type="text" id="st-bank-type" class="form-control" placeholder="เช่น กสิกรไทย (KBank)" value="<?= htmlspecialchars($st['bank_type'] ?? '') ?>">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">เลขบัญชี</label>
                                <input type="text" id="st-bank-account" class="form-control" placeholder="xxx-x-xxxxx-x" value="<?= htmlspecialchars($st['bank_account'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">ชื่อบัญชี (แยกส่วนชัดเจน)</label>
                                <div class="d-flex gap-2 flex-wrap flex-sm-nowrap">
                                    <select id="st-bank-title" class="form-select" style="width: 120px; flex-shrink: 0;">
                                        <option value="นาย" <?= $bankTitle === 'นาย' ? 'selected' : '' ?>>นาย</option>
                                        <option value="นาง" <?= $bankTitle === 'นาง' ? 'selected' : '' ?>>นาง</option>
                                        <option value="นางสาว" <?= $bankTitle === 'นางสาว' ? 'selected' : '' ?>>นางสาว</option>
                                        <option value="ด.ช." <?= $bankTitle === 'ด.ช.' ? 'selected' : '' ?>>ด.ช.</option>
                                        <option value="ด.ญ." <?= $bankTitle === 'ด.ญ.' ? 'selected' : '' ?>>ด.ญ.</option>
                                    </select>
                                    <input type="text" id="st-bank-firstname" class="form-control" placeholder="ชื่อจริง" value="<?= htmlspecialchars($bankFirst) ?>" style="flex: 1;">
                                    <input type="text" id="st-bank-lastname" class="form-control" placeholder="นามสกุล" value="<?= htmlspecialchars($bankLast) ?>" style="flex: 1;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <button class="btn btn-main w-100 fw-bold" onclick="savePaymentSettings()">
                        <i class="fa-solid fa-floppy-disk me-2"></i>บันทึกการตั้งค่าเติมเงิน
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== CATEGORIES ===== -->
<div id="sec-categories" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-layer-group me-2"></i>จัดการหมวดหมู่</h4>
            <button class="btn btn-adm-add btn-sm px-3" onclick="openModal('modal-add-cat')"><i class="fa-solid fa-plus me-1"></i>เพิ่มหมวดหมู่</button>
        </div>
        <div class="admin-panel-body">
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>#</th><th>ไอคอน</th><th>ชื่อหมวดหมู่</th><th>คำอธิบาย</th><th>จำนวนสินค้า</th><th>จัดการ</th></tr></thead>
                    <tbody>
                    <?php foreach($categories as $cat):
                        $cnt = count(array_filter($products, fn($p) => ($p['category_id'] ?? 0) == $cat['id']));
                    ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><i class="fa-solid <?= htmlspecialchars($cat['icon'] ?? 'fa-tag') ?>" style="color:var(--main);font-size:18px;"></i></td>
                        <td><?= htmlspecialchars($cat['name'] ?? '') ?></td>
                        <td style="max-width:200px;"><small><?= htmlspecialchars($cat['description'] ?? '') ?></small></td>
                        <td><span style="color:var(--main);font-weight:700;"><?= $cnt ?></span></td>
                        <td class="d-flex gap-1 flex-wrap">
                            <button class="btn btn-adm-edit btn-sm" onclick="openEditCat(<?= htmlspecialchars(json_encode($cat)) ?>)"><i class="fa-solid fa-pen"></i> แก้ไข</button>
                            <button class="btn btn-adm-del btn-sm" onclick="deleteCat(<?= $cat['id'] ?>)"><i class="fa-solid fa-trash"></i> ลบ</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($categories)): ?>
                    <tr><td colspan="6" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีหมวดหมู่</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== PRODUCTS ===== -->
<div id="sec-products" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-box me-2"></i>จัดการสินค้า</h4>
            <button class="btn btn-adm-add btn-sm px-3" onclick="openModal('modal-add-product')"><i class="fa-solid fa-plus me-1"></i>เพิ่มสินค้า</button>
        </div>
        <div class="admin-panel-body">
            <input type="search" class="form-control adm-search" data-target="tbl-products" placeholder="ค้นหาชื่อสินค้า / หมวดหมู่">
            <div class="table-responsive">
                <table class="table admin-table" id="tbl-products">
                    <thead><tr><th>#</th><th>รูป</th><th>ชื่อสินค้า</th><th>หมวดหมู่</th><th>ราคา</th><th>สต็อก</th><th>จัดการ</th></tr></thead>
                    <tbody>
                    <?php foreach($products as $p):
                        $catName = $catMap[$p['category_id'] ?? 0] ?? '-';
                    ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?php if(!empty($p['image_url'])): ?><img src="<?= htmlspecialchars($p['image_url']) ?>" width="44" height="44" style="object-fit:cover;border-radius:8px;" onerror="this.style.display='none'"><?php else: ?><span style="color:rgba(255,255,255,.3);">-</span><?php endif; ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><small><?= htmlspecialchars($catName) ?></small></td>
                        <td><?= number_format($p['price'], 0) ?> บาท</td>
                        <td><span class="badge bg-<?= ($p['stock'] ?? 0) > 0 ? 'success' : 'danger' ?>"><?= $p['stock'] ?? 0 ?></span></td>
                        <td class="d-flex gap-1 flex-wrap">
                            <button class="btn btn-sm btn-main" onclick="openAddStock(<?= $p['id'] ?>,'<?= addslashes(htmlspecialchars($p['name'])) ?>')"><i class="fa-solid fa-cubes"></i></button>
                            <button class="btn btn-adm-edit btn-sm" onclick="openEditProduct(<?= htmlspecialchars(json_encode($p)) ?>)"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn btn-adm-del btn-sm" onclick="deleteProduct(<?= $p['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($products)): ?>
                    <tr><td colspan="7" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีสินค้า</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== USERS ===== -->
<div id="sec-users" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-users me-2"></i>จัดการผู้ใช้</h4></div>
        <div class="admin-panel-body">
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>#</th><th>ชื่อผู้ใช้</th><th>อีเมล</th><th>ยอดเงิน</th><th>Role</th><th>สมัครเมื่อ</th><th>จัดการ</th></tr></thead>
                    <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?php if(!empty($u['avatar_url'])): ?>
                                <img src="<?= htmlspecialchars($u['avatar_url']) ?>" width="28" height="28" style="border-radius:50%;object-fit:cover;" onerror="this.style.display='none'">
                                <?php endif; ?>
                                <?= htmlspecialchars($u['username']) ?>
                            </div>
                        </td>
                        <td><small><?= htmlspecialchars($u['email'] ?? '') ?></small></td>
                        <td style="color:#5dd879;">฿<?= number_format($u['balance'] ?? 0, 2) ?></td>
                        <td><span class="badge-<?= ($u['role'] ?? 0) == 1 ? 'admin' : 'user' ?>"><?= ($u['role'] ?? 0) == 1 ? 'admin' : 'user' ?></span></td>
                        <td><small><?= substr($u['created_at'] ?? '', 0, 10) ?></small></td>
                        <td class="d-flex gap-1">
                            <button class="btn btn-adm-edit btn-sm" onclick="openEditUser(<?= htmlspecialchars(json_encode($u)) ?>)"><i class="fa-solid fa-pen"></i> แก้ไข</button>
                            <?php if(($u['id'] ?? 0) != $_SESSION['user_id']): ?>
                            <button class="btn btn-adm-del btn-sm" onclick="deleteUser(<?= $u['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== VOUCHERS ===== -->
<div id="sec-vouchers" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-ticket me-2"></i>จัดการโค้ด Redeem</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-main" onclick="openModal('modal-gen-voucher')"><i class="fa-solid fa-wand-magic-sparkles me-1"></i>สร้างอัตโนมัติ</button>
                <button class="btn btn-adm-add btn-sm px-3" onclick="openModal('modal-add-voucher')"><i class="fa-solid fa-plus me-1"></i>เพิ่มโค้ด</button>
            </div>
        </div>
        <div class="admin-panel-body">
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>#</th><th>โค้ด</th><th>จำนวน (บาท)</th><th>สถานะ</th><th>ใช้โดย</th><th>วันที่สร้าง</th><th>ลบ</th></tr></thead>
                    <tbody>
                    <?php foreach($codes as $v): ?>
                    <tr>
                        <td><?= $v['id'] ?></td>
                        <td><code style="color:var(--main);font-size:13px;"><?= htmlspecialchars($v['code']) ?></code></td>
                        <td><?= number_format($v['amount'], 0) ?> บาท</td>
                        <td><span class="badge-<?= $v['used'] ? 'used' : 'unused' ?>"><?= $v['used'] ? 'ใช้แล้ว' : 'ยังไม่ได้ใช้' ?></span></td>
                        <td><?= $v['used'] ? htmlspecialchars($v['used_by'] ?? '-') : '-' ?></td>
                        <td><small><?= substr($v['created_at'] ?? '', 0, 10) ?></small></td>
                        <td><button class="btn btn-adm-del btn-sm" onclick="deleteVoucher(<?= $v['id'] ?>)"><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($codes)): ?>
                    <tr><td colspan="7" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีโค้ด</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== Q&A (รวมจาก Heehub) ===== -->
<div id="sec-qa" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-circle-question me-2"></i>คำถามที่พบบ่อย (Q&amp;A)</h4></div>
        <div class="admin-panel-body">
            <div class="mb-3">
                <input type="text" id="qa-new-q" class="form-control mb-2" placeholder="คำถาม">
                <textarea id="qa-new-a" class="form-control mb-2" rows="3" placeholder="คำตอบ"></textarea>
                <button class="btn btn-adm-add btn-sm px-3" onclick="addQa()"><i class="fa-solid fa-plus me-1"></i>เพิ่ม Q&amp;A</button>
            </div>
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>#</th><th>คำถาม</th><th>คำตอบ</th><th>แก้ไข</th><th>ลบ</th></tr></thead>
                    <tbody>
                    <?php foreach ($qaRows as $row): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td><?= htmlspecialchars($row['q']) ?></td>
                        <td><small><?= htmlspecialchars(mb_strimwidth($row['a'], 0, 80, '…')) ?></small></td>
                        <td><button class="btn btn-sm btn-main" onclick='editQa(<?= (int)$row['id'] ?>, <?= json_encode($row['q'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, <?= json_encode($row['a'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button></td>
                        <td><button class="btn btn-adm-del btn-sm" onclick="deleteQa(<?= (int)$row['id'] ?>)"><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($qaRows)): ?>
                    <tr><td colspan="5" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มี Q&amp;A</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== สินค้าแนะนำ (รวมจาก Heehub) ===== -->
<div id="sec-recom" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-star me-2"></i>สินค้าแนะนำ (สูงสุด 12 รายการ)</h4>
            <button class="btn btn-sm btn-main" onclick="saveRecom()"><i class="fa-solid fa-floppy-disk me-1"></i>บันทึก</button>
        </div>
        <div class="admin-panel-body">
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>เลือก</th><th>#</th><th>สินค้า</th><th>ราคา</th><th>สถานะ</th></tr></thead>
                    <tbody>
                    <?php foreach ($products as $pr): ?>
                    <tr>
                        <td><input type="checkbox" class="recom-chk" value="<?= (int)$pr['id'] ?>" <?= in_array((int)$pr['id'], $recomIds, true) ? 'checked' : '' ?>></td>
                        <td><?= (int)$pr['id'] ?></td>
                        <td><?= htmlspecialchars($pr['name']) ?></td>
                        <td><?= number_format((float)($pr['price'] ?? 0), 0) ?> บาท</td>
                        <td><?= ($pr['active'] ?? true) ? '<span class="badge-unused">เปิดขาย</span>' : '<span class="badge-used">ปิด</span>' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== โค้ดผู้แนะนำ / โบนัสเติมเงิน (รวมจาก SCR) ===== -->
<div id="sec-promo" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-user-plus me-2"></i>โค้ดผู้แนะนำ (โบนัสเติมเงิน)</h4></div>
        <div class="admin-panel-body">
            <div class="row g-2 mb-3">
                <div class="col-md-4"><input type="text" id="pr-code" class="form-control" placeholder="โค้ด เช่น YTNAME"></div>
                <div class="col-md-4"><input type="text" id="pr-owner" class="form-control" placeholder="ชื่อผู้แนะนำ / ช่อง"></div>
                <div class="col-md-2"><input type="number" id="pr-pct" class="form-control" placeholder="โบนัส %" min="1" max="100" step="0.01"></div>
                <div class="col-md-2"><button class="btn btn-adm-add w-100" onclick="addPromo()"><i class="fa-solid fa-plus me-1"></i>เพิ่ม</button></div>
            </div>
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>#</th><th>โค้ด</th><th>ผู้แนะนำ</th><th>โบนัส</th><th>ใช้แล้ว</th><th>โบนัสรวม</th><th>สถานะ</th><th>ลบ</th></tr></thead>
                    <tbody>
                    <?php foreach ($promoRows as $pc): ?>
                    <tr>
                        <td><?= (int)$pc['id'] ?></td>
                        <td><code style="color:var(--main);"><?= htmlspecialchars($pc['code']) ?></code></td>
                        <td><?= htmlspecialchars($pc['owner'] ?? '-') ?></td>
                        <td><?= rtrim(rtrim(number_format((float)$pc['bonus_percent'], 2), '0'), '.') ?>%</td>
                        <td><?= (int)($pc['uses'] ?? 0) ?> ครั้ง</td>
                        <td><?= number_format((float)($pc['total_bonus'] ?? 0), 2) ?> บาท</td>
                        <td><button class="btn btn-sm <?= !empty($pc['active']) ? 'btn-main' : 'btn-adm-del' ?>" onclick="togglePromo(<?= (int)$pc['id'] ?>)"><?= !empty($pc['active']) ? 'เปิด' : 'ปิด' ?></button></td>
                        <td><button class="btn btn-adm-del btn-sm" onclick="deletePromo(<?= (int)$pc['id'] ?>)"><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($promoRows)): ?>
                    <tr><td colspan="8" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีโค้ดผู้แนะนำ</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== TOPUP ===== -->
<div id="sec-topup" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-coins me-2"></i>ตรวจสอบการเติมเงิน</h4></div>
        <div class="admin-panel-body">
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>#</th><th>ผู้ใช้</th><th>ประเภท</th><th>หมายเหตุ</th><th>จำนวน</th><th>สถานะ</th><th>วันที่</th><th>จัดการ</th></tr></thead>
                    <tbody>
                    <?php foreach(array_reverse($topups) as $t): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['username'] ?? '') ?></td>
                        <td>
                            <?php if(($t['type'] ?? '') === 'truemoney'): ?>
                            <span style="color:#f90;font-size:12px;"><i class="fa-solid fa-envelope me-1"></i>อั่งเปา</span>
                            <?php elseif(($t['type'] ?? '') === 'slip'): ?>
                            <span style="color:#5dd879;font-size:12px;"><i class="fa-solid fa-file-image me-1"></i>สลิป</span>
                            <?php else: ?>
                            <span style="font-size:12px;"><?= htmlspecialchars($t['type'] ?? '') ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="max-width:180px;">
                            <?php if(!empty($t['slip_path'])): ?>
                            <a href="<?= htmlspecialchars($t['slip_path']) ?>" target="_blank" style="color:var(--main);font-size:12px;"><i class="fa-solid fa-image me-1"></i>ดูสลิป</a>
                            <?php elseif(!empty($t['link'])): ?>
                            <a href="<?= htmlspecialchars($t['link']) ?>" target="_blank" style="color:var(--main);font-size:12px;"><i class="fa-solid fa-link me-1"></i>ลิงก์</a>
                            <?php else: ?>
                            <small style="color:rgba(255,255,255,.4);"><?= htmlspecialchars(substr($t['note'] ?? '', 0, 30)) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= $t['amount'] > 0 ? '฿' . number_format($t['amount'], 2) : '<span style="color:rgba(255,255,255,.4);">-</span>' ?></td>
                        <td>
                            <span class="badge-<?= $t['status'] ?? 'pending' ?>">
                                <?= match($t['status'] ?? 'pending') {
                                    'pending'  => 'รอตรวจสอบ',
                                    'approved' => 'อนุมัติแล้ว',
                                    'rejected' => 'ปฏิเสธ',
                                    default    => $t['status']
                                } ?>
                            </span>
                        </td>
                        <td><small><?= substr($t['created_at'] ?? '', 0, 16) ?></small></td>
                        <td>
                            <?php if(($t['status'] ?? '') === 'pending'): ?>
                            <div class="d-flex gap-1 flex-wrap">
                                <button class="btn btn-adm-add btn-sm" onclick="approveTopup(<?= $t['id'] ?>, <?= (float)$t['amount'] ?>)"><i class="fa-solid fa-check"></i> อนุมัติ</button>
                                <button class="btn btn-adm-del btn-sm" onclick="rejectTopup(<?= $t['id'] ?>)"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <?php else: ?>
                            <button class="btn btn-sm" style="background:rgba(255,255,255,.08);color:rgba(255,255,255,.4);border-radius:6px;font-size:11px;" onclick="deleteTopup(<?= $t['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($topups)): ?>
                    <tr><td colspan="8" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีรายการ</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== ORDERS ===== -->
<div id="sec-orders" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-receipt me-2"></i>ประวัติคำสั่งซื้อ</h4></div>
        <div class="admin-panel-body">
            <input type="search" class="form-control adm-search" data-target="tbl-orders" placeholder="ค้นหาผู้ซื้อ / สินค้า">
            <div class="table-responsive">
                <table class="table admin-table" id="tbl-orders">
                    <thead><tr><th>#</th><th>ผู้ซื้อ</th><th>สินค้า</th><th>จำนวน</th><th>รวม</th><th>วันที่</th></tr></thead>
                    <tbody>
                    <?php foreach(array_reverse($orders) as $o): ?>
                    <tr>
                        <td><?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['username']) ?></td>
                        <td><?= htmlspecialchars($o['product_name']) ?></td>
                        <td><?= $o['count'] ?? 1 ?></td>
                        <td style="color:#5dd879;">฿<?= number_format($o['total'] ?? $o['price'], 2) ?></td>
                        <td><small><?= $o['created_at'] ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($orders)): ?>
                    <tr><td colspan="6" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีรายการ</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== STOCK ===== -->
<div id="sec-stock" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-warehouse me-2"></i>นำเข้าสต็อก</h4></div>
        <div class="admin-panel-body">
            <p class="adm-hint">วางโค้ดหรือบัญชี 1 บรรทัดต่อ 1 ชิ้น ระบบจะส่งให้ลูกค้าทีละบรรทัดตอนซื้อ สินค้าที่นำเข้าแล้วจะใช้คลังนี้แทนข้อความคงที่ของสินค้า</p>
            <div class="row g-3">
                <div class="col-12 col-md-5">
                    <label class="form-label">สินค้า <span class="text-danger">*</span></label>
                    <select id="imp-product" class="form-select">
                        <?php foreach ($products as $p): ?>
                        <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">รายการสต็อก (1 บรรทัด = 1 ชิ้น, สูงสุด 2000 บรรทัดต่อครั้ง) <span class="text-danger">*</span></label>
                    <textarea id="imp-lines" class="form-control" rows="7" placeholder="user001:pass001&#10;user002:pass002&#10;CODE-ABCD-1234"></textarea>
                </div>
                <div class="col-12">
                    <button class="btn btn-adm-add" onclick="importStock()" <?= empty($products) ? 'disabled' : '' ?>><i class="fa-solid fa-upload me-1"></i>นำเข้าสต็อก</button>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-panel mt-3">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-boxes-stacked me-2"></i>สรุปคลังสินค้า</h4></div>
        <div class="admin-panel-body">
            <input type="search" class="form-control adm-search" data-target="tbl-stock" placeholder="ค้นหาสินค้า">
            <div class="table-responsive">
                <table class="table admin-table" id="tbl-stock">
                    <thead><tr><th>สินค้า</th><th>โหมดสต็อก</th><th>คงเหลือในคลัง</th><th>ขายแล้ว</th><th>จัดการ</th></tr></thead>
                    <tbody>
                    <?php foreach ($products as $p):
                        $pid    = (int)$p['id'];
                        $unsold = stock_unsold_count($stockItems, $pid);
                        $sold   = 0;
                        foreach ($stockItems as $it) { if ((int)$it['product_id'] === $pid && !empty($it['sold'])) $sold++; }
                        $pool   = !empty($p['use_pool']);
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= $pool ? '<span class="badge bg-info text-dark">คลังรายบรรทัด</span>' : '<span class="badge bg-secondary">ข้อความคงที่</span>' ?></td>
                        <td><span class="badge bg-<?= $unsold > 0 ? 'success' : 'danger' ?>"><?= $pool ? $unsold : ($p['stock'] ?? 0) ?></span></td>
                        <td><?= $sold ?></td>
                        <td>
                            <?php if ($pool): ?>
                            <button class="btn btn-adm-del btn-sm" onclick="clearUnsold(<?= $pid ?>)"><i class="fa-solid fa-broom me-1"></i>ล้างที่ยังไม่ขาย</button>
                            <?php else: ?>
                            <small style="color:rgba(255,255,255,.4);">ใช้จำนวนสต็อกในหน้าสินค้า</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                    <tr><td colspan="5" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีสินค้า</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="admin-panel mt-3">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-clock-rotate-left me-2"></i>ประวัติการเคลื่อนไหวสต็อก</h4></div>
        <div class="admin-panel-body">
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>วันที่</th><th>สินค้า</th><th>รายการ</th><th>จำนวน</th><th>โดย</th></tr></thead>
                    <tbody>
                    <?php
                    $stockActionLabel = ['import' => 'นำเข้า', 'clear' => 'ล้างคลัง', 'sell' => 'ขาย'];
                    foreach (array_slice($stockLog, 0, 200) as $log): ?>
                    <tr>
                        <td><small><?= htmlspecialchars((string)$log['created_at']) ?></small></td>
                        <td><?= htmlspecialchars((string)$log['product_name']) ?></td>
                        <td><?= $stockActionLabel[$log['action']] ?? htmlspecialchars((string)$log['action']) ?></td>
                        <td><?= (int)$log['qty'] ?></td>
                        <td><small><?= htmlspecialchars((string)$log['by']) ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($stockLog)): ?>
                    <tr><td colspan="5" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีประวัติ</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== WHEEL ===== -->
<div id="sec-wheel" class="admin-section">
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h4><i class="fa-solid fa-circle-notch me-2"></i>วงล้อเสี่ยงโชค</h4>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-sm btn-outline-light" onclick="resetWheel()"><i class="fa-solid fa-rotate-left me-1"></i>รีเซ็ตรางวัล</button>
                <button class="btn btn-adm-add btn-sm px-3" onclick="openWheelPrize(null)"><i class="fa-solid fa-plus me-1"></i>เพิ่มรางวัล</button>
            </div>
        </div>
        <div class="admin-panel-body">
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label class="form-label">ค่าใช้จ่ายต่อการหมุน (เครดิต)</label>
                    <input type="number" id="wh-cost" class="form-control" min="0" step="0.01" value="<?= htmlspecialchars(number_format((float)$wheelSettings['spin_cost'], 2, '.', '')) ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">จำนวนหมุนต่อวันต่อคน (0 = ไม่จำกัด)</label>
                    <input type="number" id="wh-limit" class="form-control" min="0" max="1000" step="1" value="<?= (int)$wheelSettings['daily_limit'] ?>">
                </div>
                <div class="col-12">
                    <button class="btn btn-adm-add" onclick="saveWheelSettings()"><i class="fa-solid fa-floppy-disk me-1"></i>บันทึกการตั้งค่า</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table admin-table" id="tbl-wheel">
                    <thead><tr><th>#</th><th>รูป</th><th>ชื่อรางวัล</th><th>ประเภท</th><th>เครดิต</th><th>น้ำหนัก</th><th>โอกาส</th><th>จัดการ</th></tr></thead>
                    <tbody>
                    <?php foreach ($wheelPrizes as $wp): ?>
                    <tr>
                        <td><?= (int)$wp['id'] ?></td>
                        <td><?php if (!empty($wp['image'])): ?><img src="<?= htmlspecialchars($wp['image']) ?>" width="36" height="36" style="object-fit:contain;" onerror="this.style.display='none'"><?php else: ?><span style="color:rgba(255,255,255,.3);">-</span><?php endif; ?></td>
                        <td><span class="swatch" style="background:<?= htmlspecialchars($wp['color']) ?>"></span><?= htmlspecialchars($wp['name']) ?></td>
                        <td><?= $wp['type'] === 'zonk' ? '<span class="badge bg-secondary">ไม่ได้อะไร</span>' : '<span class="badge bg-success">รางวัล</span>' ?></td>
                        <td style="color:#5dd879;"><?= number_format((float)$wp['credit'], 2) ?></td>
                        <td><?= (int)$wp['weight'] ?></td>
                        <td><?= number_format((int)$wp['weight'] / $wheelTotalW * 100, 2) ?>%</td>
                        <td class="d-flex gap-1 flex-wrap">
                            <button class="btn btn-adm-edit btn-sm" data-prize="<?= htmlspecialchars(json_encode($wp, JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>" onclick="openWheelPrize(JSON.parse(this.dataset.prize))"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn btn-adm-del btn-sm" onclick="deleteWheelPrize(<?= (int)$wp['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="adm-hint mt-2 mb-0">โอกาสออกรางวัลคำนวณจากน้ำหนัก (weight) ยิ่งน้ำหนักมาก ยิ่งออกบ่อย ผลสุ่มทำบนเซิร์ฟเวอร์ และเครดิตจะเข้ายอดเงินของผู้เล่นทันที</p>
        </div>
    </div>

    <div class="admin-panel mt-3">
        <div class="admin-panel-header"><h4><i class="fa-solid fa-list-check me-2"></i>ประวัติการหมุนล่าสุด</h4></div>
        <div class="admin-panel-body">
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>เวลา</th><th>ผู้เล่น</th><th>รางวัล</th><th>เครดิตที่ได้</th><th>ค่าใช้จ่าย</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($spinHistory, 0, 200) as $h): ?>
                    <tr>
                        <td><small><?= htmlspecialchars((string)$h['created_at']) ?></small></td>
                        <td><?= htmlspecialchars((string)$h['username']) ?></td>
                        <td><?= htmlspecialchars((string)$h['prize_name']) ?></td>
                        <td style="color:#5dd879;"><?= number_format((float)$h['credit'], 2) ?></td>
                        <td><?= number_format((float)$h['cost'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($spinHistory)): ?>
                    <tr><td colspan="5" class="text-center" style="color:rgba(255,255,255,.35);">ยังไม่มีการหมุน</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div><!-- end admin-main -->
</div><!-- end admin-layout -->

<!-- ======= MODALS ======= -->

<!-- Add Category -->
<div class="modal fade" id="modal-add-cat" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">เพิ่มหมวดหมู่</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="mb-2"><label class="form-label">ชื่อหมวดหมู่ <span class="text-danger">*</span></label><input type="text" id="cat-name" class="form-control" placeholder="เช่น เช่าเว็บ"></div>
        <div class="mb-2"><label class="form-label">คำอธิบาย</label><input type="text" id="cat-desc" class="form-control" placeholder="คำอธิบายสั้นๆ"></div>
        <div class="mb-2"><label class="form-label">ไอคอน FontAwesome (เช่น fa-globe)</label><input type="text" id="cat-icon" class="form-control" placeholder="fa-globe" value="fa-tag"></div>
        <div class="mb-2"><label class="form-label">URL รูปภาพหมวดหมู่ (ใช้แทนไอคอน)</label><input type="text" id="cat-image" class="form-control" placeholder="https://..."><div id="cat-img-preview" class="mt-2"></div></div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-add" onclick="addCat()"><i class="fa-solid fa-plus me-1"></i>เพิ่ม</button>
    </div>
  </div></div>
</div>

<!-- Edit Category -->
<div class="modal fade" id="modal-edit-cat" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">แก้ไขหมวดหมู่</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <input type="hidden" id="ecat-id">
        <div class="mb-2"><label class="form-label">ชื่อหมวดหมู่</label><input type="text" id="ecat-name" class="form-control"></div>
        <div class="mb-2"><label class="form-label">คำอธิบาย</label><input type="text" id="ecat-desc" class="form-control"></div>
        <div class="mb-2"><label class="form-label">ไอคอน FontAwesome (เช่น fa-globe)</label><input type="text" id="ecat-icon" class="form-control" placeholder="fa-globe"></div>
        <div class="mb-2"><label class="form-label">URL รูปภาพหมวดหมู่ (ใช้แทนไอคอน)</label><input type="text" id="ecat-image" class="form-control" placeholder="https://..."><div id="ecat-img-preview" class="mt-2"></div></div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-edit" onclick="editCat()"><i class="fa-solid fa-pen me-1"></i>บันทึก</button>
    </div>
  </div></div>
</div>

<!-- Add Product -->
<div class="modal fade" id="modal-add-product" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">เพิ่มสินค้าใหม่</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="row g-2">
            <div class="col-12"><label class="form-label">ชื่อสินค้า <span class="text-danger">*</span></label><input type="text" id="p-name" class="form-control" placeholder="ชื่อสินค้า"></div>
            <div class="col-12"><label class="form-label">ลิงก์รูปภาพ</label><input type="text" id="p-image" class="form-control" placeholder="https://..."></div>
            <div class="col-6"><label class="form-label">ราคา (บาท) <span class="text-danger">*</span></label><input type="number" id="p-price" class="form-control" value="0" min="0" step="0.01"></div>
            <div class="col-6"><label class="form-label">สต็อกเริ่มต้น</label><input type="number" id="p-stock" class="form-control" value="0" min="0"></div>
            <div class="col-6"><label class="form-label">หมวดหมู่ <span class="text-danger">*</span></label>
                <select id="p-category" class="form-select">
                    <option value="">เลือกหมวดหมู่</option>
                    <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6"><label class="form-label">ประเภทสินค้า</label>
                <select id="p-type" class="form-select">
                    <option value="">เลือกประเภท</option>
                    <option value="ได้ตรงๆ">ได้ตรงๆ</option>
                    <option value="สุ่มรางวัล">สุ่มรางวัล</option>
                </select>
            </div>
            <div class="col-12"><label class="form-label">คำอธิบายสินค้า</label><textarea id="p-desc" class="form-control" rows="3" placeholder="รายละเอียดสินค้า..."></textarea></div>
            <div class="col-12"><label class="form-label">เนื้อหาสินค้า (Content ที่จะส่งให้ลูกค้า)</label><textarea id="p-content" class="form-control" rows="4" placeholder="Email: ...\nPassword: ..."></textarea></div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-add" onclick="addProduct()"><i class="fa-solid fa-plus me-1"></i>เพิ่มสินค้า</button>
    </div>
  </div></div>
</div>

<!-- Edit Product -->
<div class="modal fade" id="modal-edit-product" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">แก้ไขสินค้า</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <input type="hidden" id="ep-id">
        <div class="row g-2">
            <div class="col-12"><label class="form-label">ชื่อสินค้า</label><input type="text" id="ep-name" class="form-control"></div>
            <div class="col-12"><label class="form-label">ลิงก์รูปภาพ</label><input type="text" id="ep-image" class="form-control" placeholder="https://..."><div id="ep-img-preview" class="mt-2"></div></div>
            <div class="col-6"><label class="form-label">ราคา (บาท)</label><input type="number" id="ep-price" class="form-control" min="0" step="0.01"></div>
            <div class="col-6"><label class="form-label">หมวดหมู่</label>
                <select id="ep-category" class="form-select">
                    <option value="">เลือกหมวดหมู่</option>
                    <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6"><label class="form-label">ประเภทสินค้า</label>
                <select id="ep-type" class="form-select">
                    <option value="">เลือกประเภท</option>
                    <option value="ได้ตรงๆ">ได้ตรงๆ</option>
                    <option value="สุ่มรางวัล">สุ่มรางวัล</option>
                </select>
            </div>
            <div class="col-6"><label class="form-label">สถานะ</label>
                <select id="ep-active" class="form-select">
                    <option value="1">เปิด (แสดงในร้าน)</option>
                    <option value="0">ปิด (ซ่อน)</option>
                </select>
            </div>
            <div class="col-12"><label class="form-label">คำอธิบาย</label><textarea id="ep-desc" class="form-control" rows="3"></textarea></div>
            <div class="col-12"><label class="form-label">เนื้อหาสินค้า (Content)</label><textarea id="ep-content" class="form-control" rows="4"></textarea></div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-edit" onclick="editProduct()"><i class="fa-solid fa-pen me-1"></i>บันทึก</button>
    </div>
  </div></div>
</div>

<!-- Wheel Prize (add / edit) -->
<div class="modal fade" id="modal-wheel-prize" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="wp-title">เพิ่มรางวัลวงล้อ</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <input type="hidden" id="wp-id" value="0">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">ชื่อรางวัล <span class="text-danger">*</span></label>
                <input type="text" id="wp-name" class="form-control" maxlength="100" placeholder="เช่น เครดิต 50 ฿">
            </div>
            <div class="col-6">
                <label class="form-label">ประเภท</label>
                <select id="wp-type" class="form-select">
                    <option value="prize">รางวัล (ได้เครดิต)</option>
                    <option value="zonk">ไม่ได้อะไร (Zonk)</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label">สีช่อง</label>
                <input type="color" id="wp-color" class="form-control form-control-color w-100" value="#39c3fe">
            </div>
            <div class="col-6">
                <label class="form-label">เครดิตที่ได้รับ</label>
                <input type="number" id="wp-credit" class="form-control" min="0" step="0.01" value="0">
            </div>
            <div class="col-6">
                <label class="form-label">น้ำหนักโอกาส <span class="text-danger">*</span></label>
                <input type="number" id="wp-weight" class="form-control" min="1" max="100000" step="1" value="10">
            </div>
            <div class="col-12">
                <label class="form-label">ลิงก์รูปภาพ (ไม่บังคับ)</label>
                <input type="url" id="wp-image" class="form-control" placeholder="https://...">
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-add" onclick="saveWheelPrize()"><i class="fa-solid fa-floppy-disk me-1"></i>บันทึก</button>
    </div>
  </div></div>
</div>

<!-- Add Stock -->
<div class="modal fade" id="modal-add-stock" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">เพิ่มสต็อก: <span id="stock-pname" style="color:var(--main)"></span></h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <input type="hidden" id="stock-pid">
        <label class="form-label">จำนวนที่ต้องการเพิ่ม <span class="text-danger">*</span></label>
        <input type="number" id="stock-amount" class="form-control" value="1" min="1">
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-add" onclick="addStock()"><i class="fa-solid fa-cubes me-1"></i>เพิ่มสต็อก</button>
    </div>
  </div></div>
</div>

<!-- Edit User -->
<div class="modal fade" id="modal-edit-user" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">แก้ไขผู้ใช้: <span id="eu-username" style="color:var(--main)"></span></h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <input type="hidden" id="eu-id">
        <div class="mb-3">
            <label class="form-label">เพิ่ม/ลด ยอดเงิน (บาท)</label>
            <input type="number" id="eu-point" class="form-control" placeholder="เช่น 100 หรือ -100 (ใส่ - เพื่อลด)">
            <small style="color:rgba(255,255,255,.4);">ใส่เป็นจำนวนบวกเพื่อเพิ่ม, ลบเพื่อหัก</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select id="eu-role" class="form-select">
                <option value="0">user (ผู้ใช้ทั่วไป)</option>
                <option value="1">admin (ผู้ดูแล)</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-edit" onclick="saveUser()"><i class="fa-solid fa-floppy-disk me-1"></i>บันทึก</button>
    </div>
  </div></div>
</div>

<!-- Add Voucher -->
<div class="modal fade" id="modal-add-voucher" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">เพิ่มโค้ด Redeem</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="mb-2"><label class="form-label">โค้ด Redeem <span class="text-danger">ต้องกรอก</span></label><input type="text" id="v-code" class="form-control" placeholder="กรอกโค้ด เช่น SHOP2026" maxlength="64" autocomplete="off" required style="text-transform:uppercase;"><small class="form-text text-secondary">ตัวอย่างในช่องเป็นข้อความแนะนำ ต้องพิมพ์โค้ดของคุณเอง (3–64 ตัว ใช้ A–Z, 0–9, - หรือ _)</small></div>
        <div class="mb-2"><label class="form-label">มูลค่าโค้ด (บาท) <span class="text-danger">ต้องกรอก</span></label><input type="number" id="v-amount" class="form-control" placeholder="กรอกจำนวนเงิน" min="0.01" step="0.01" required><small class="form-text text-secondary">ต้องเป็นจำนวนมากกว่า 0 บาท จึงจะบันทึกโค้ดได้</small></div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-add" onclick="addVoucher()"><i class="fa-solid fa-plus me-1"></i>เพิ่มโค้ด</button>
    </div>
  </div></div>
</div>

<!-- Gen Voucher -->
<div class="modal fade" id="modal-gen-voucher" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">สร้างโค้ดอัตโนมัติ</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="mb-2"><label class="form-label">มูลค่าต่อโค้ด (บาท) <span class="text-danger">ต้องกรอก</span></label><input type="number" id="gv-amount" class="form-control" placeholder="กรอกจำนวนเงินต่อโค้ด" min="0.01" step="0.01" required><small class="form-text text-secondary">ระบุมูลค่าก่อนสร้างโค้ดอัตโนมัติ</small></div>
        <div class="mb-2"><label class="form-label">จำนวนโค้ด (เริ่มต้น 1; สูงสุด 100)</label><input type="number" id="gv-qty" class="form-control" value="1" min="1" max="100" step="1" required></div>
        <div id="gv-result" style="display:none;" class="mt-3">
            <label class="form-label">โค้ดที่สร้าง:</label>
            <textarea id="gv-codes" class="form-control" rows="5" readonly></textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
        <button class="btn btn-adm-add" onclick="generateVoucher()"><i class="fa-solid fa-wand-magic-sparkles me-1"></i>สร้างโค้ด</button>
    </div>
  </div></div>
</div>

<!-- Approve Topup -->
<div class="modal fade" id="modal-approve-topup" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">อนุมัติการเติมเงิน</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <input type="hidden" id="at-id">
        <label class="form-label">ยืนยันจำนวนเงิน (บาท) <span class="text-danger">*</span></label>
        <input type="number" id="at-amount" class="form-control" min="1" step="0.01">
        <small style="color:rgba(255,255,255,.4);">ระบุจำนวนจริงที่จะเพิ่มให้ผู้ใช้</small>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button class="btn btn-adm-add" onclick="confirmApprove()"><i class="fa-solid fa-check me-1"></i>อนุมัติ</button>
    </div>
  </div></div>
</div>

<script src="services/vendor/jquery/jquery.min.js"></script>
<script src="services/vendor/bootstrap-5.3.0/bootstrap.bundle.min.js"></script>
<script src="services/vendor/sweetalert2/sweetalert2.all.min.js"></script>
<script>
const Swal2 = Swal.mixin({ confirmButtonColor: '#39c3fe', background: '#0e0020', color: '#fff' });

function showSec(e, name, el) {
    e.preventDefault();
    document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
    document.getElementById('sec-'+name).classList.add('active');
    document.querySelectorAll('.admin-sidebar a').forEach(a => a.classList.remove('active'));
    if(el) el.classList.add('active');
}
function openModal(id) { new bootstrap.Modal(document.getElementById(id)).show(); }
function closeModal(id) { bootstrap.Modal.getInstance(document.getElementById(id))?.hide(); }

function doPost(url, data, cb) {
    var fd = new FormData();
    for (var k in data) fd.append(k, data[k]);
    $.ajax({ type: 'POST', url: url, data: fd, contentType: false, processData: false })
    .done(function(res) {
        if (typeof res === 'string') try { res = JSON.parse(res); } catch(e) {}
        if (!res || typeof res !== 'object') {
            Swal2.fire({ icon: 'error', title: 'บันทึกไม่สำเร็จ', text: 'เซิร์ฟเวอร์ตอบกลับไม่ถูกต้อง กรุณาลองใหม่ หรือตรวจสอบการตั้งค่าเซิร์ฟเวอร์' });
            return;
        }
        cb(res);
    })
    .fail(function(xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'เชื่อมต่อเซิร์ฟเวอร์ไม่ได้ กรุณาลองใหม่';
        Swal2.fire({ icon: 'error', title: 'บันทึกไม่สำเร็จ', text: msg });
    });
}

// ===== PREVIEW LOGO =====
function previewLogo(url) {
    var preview = document.getElementById('logo-preview');
    if (url) {
        preview.innerHTML = '<img src="' + url + '" style="max-height:60px;border-radius:8px;" onerror="this.style.display=\'none\'">';
    } else {
        preview.innerHTML = '';
    }
}

// Theme color controls: picker and HEX text stay synchronized with a live preview.
const themeHexPattern = /^#[0-9a-fA-F]{6}$/;
function refreshThemeColorPreview() {
    const c1 = document.getElementById('st-color1')?.value || '#39c3fe';
    const c2 = document.getElementById('st-color2')?.value || '#0d99ff';
    const p1 = document.getElementById('st-color-preview-primary');
    const p2 = document.getElementById('st-color-preview-secondary');
    if (p1) p1.style.background = c1;
    if (p2) p2.style.background = c2;
}
[['st-color1','st-color1-text'],['st-color2','st-color2-text']].forEach(function(pair) {
    const picker = document.getElementById(pair[0]);
    const text = document.getElementById(pair[1]);
    if (!picker || !text) return;
    picker.addEventListener('input', function(){ text.value = picker.value; refreshThemeColorPreview(); });
    text.addEventListener('input', function(){
        const value = text.value.trim();
        if (themeHexPattern.test(value)) { picker.value = value; text.setCustomValidity(''); refreshThemeColorPreview(); }
        else text.setCustomValidity('กรอกสีรูปแบบ #RRGGBB');
    });
    text.addEventListener('change', function(){ if (!themeHexPattern.test(text.value.trim())) { text.value = picker.value; text.setCustomValidity(''); } });
});
refreshThemeColorPreview();

// Image Previews for other inputs
document.getElementById('ep-image')?.addEventListener('input', function(){
    var preview = document.getElementById('ep-img-preview');
    if (this.value) { preview.innerHTML = '<img src="'+this.value+'" style="max-height:80px;border-radius:8px;margin-top:4px;" onerror="this.style.display=\'none\'">'; }
    else { preview.innerHTML = ''; }
});
document.getElementById('cat-image')?.addEventListener('input', function(){
    var preview = document.getElementById('cat-img-preview');
    if (this.value) { preview.innerHTML = '<img src="'+this.value+'" style="max-height:70px;border-radius:8px;" onerror="this.style.display=\'none\'">'; }
    else { preview.innerHTML = ''; }
});
document.getElementById('ecat-image')?.addEventListener('input', function(){
    var preview = document.getElementById('ecat-img-preview');
    if (this.value) { preview.innerHTML = '<img src="'+this.value+'" style="max-height:70px;border-radius:8px;" onerror="this.style.display=\'none\'">'; }
    else { preview.innerHTML = ''; }
});

// ===== SAVE GENERAL SETTINGS =====
function saveGeneralSettings() {
    const colorPrimary = document.getElementById('st-color1-text').value.trim();
    const colorSecondary = document.getElementById('st-color2-text').value.trim();
    if (!themeHexPattern.test(colorPrimary) || !themeHexPattern.test(colorSecondary)) {
        return Swal2.fire({ icon: 'warning', title: 'ตรวจสอบรหัสสี', text: 'สีหลักและสีรองต้องอยู่ในรูปแบบ HEX เช่น #39c3fe' });
    }
    doPost('services/admin/settings.php', {
        site_name: document.getElementById('st-name').value,
        logo: document.getElementById('st-logo').value,
        facebook: document.getElementById('st-fb').value,
        discord_webhook: document.getElementById('st-webhook').value,
        shop_info: document.getElementById('st-desc').value,
        color_primary: colorPrimary,
        color_secondary: colorSecondary,
        announcement: document.getElementById('st-announcement').value
    }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: 'บันทึกแล้ว', text: res.message }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}

// ===== SAVE PAYMENT SETTINGS =====
function savePaymentSettings() {
    const title = document.getElementById('st-bank-title').value;
    const fname = document.getElementById('st-bank-firstname').value.trim();
    const lname = document.getElementById('st-bank-lastname').value.trim();
    const fullBankName = `${title} ${fname} ${lname}`.replace(/\s+/g, ' ').trim();

    doPost('services/admin/settings.php', {
        wallet: document.getElementById('st-wallet').value,
        bank_type: document.getElementById('st-bank-type').value,
        bank_account: document.getElementById('st-bank-account').value,
        bank_name: fullBankName
    }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: 'บันทึกแล้ว', text: res.message }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}

// BANNERS
function addBannerRow() {
    var row = document.createElement('div');
    row.className = 'd-flex gap-2 mb-2 banner-row';
    row.innerHTML = '<input type="text" class="form-control banner-url" placeholder="https://..."><button class="btn btn-adm-del btn-sm flex-shrink-0" onclick="this.closest(\'.banner-row\').remove()"><i class="fa-solid fa-trash"></i></button>';
    document.getElementById('banner-list').appendChild(row);
}
function saveBanners() {
    var urls = [];
    document.querySelectorAll('#banner-list .banner-url').forEach(function(inp) {
        if (inp.value.trim()) urls.push(inp.value.trim());
    });
    doPost('services/admin/settings.php', { banners: JSON.stringify(urls) }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: 'บันทึกแบนเนอร์แล้ว' }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}

// SHORTCUTS
function addShortcutRow() {
    var list = document.getElementById('shortcut-list');
    var row = document.createElement('div');
    row.className = 'row g-2 mb-2 shortcut-row align-items-center';
    row.innerHTML = '<div class="col-5"><input type="text" class="form-control sc-image" placeholder="URL รูปภาพ https://..."></div><div class="col-5"><input type="text" class="form-control sc-link" placeholder="ลิงก์ เช่น shop.php"></div><div class="col-2 d-flex justify-content-end"><button class="btn btn-adm-del btn-sm" onclick="this.closest(\'.shortcut-row\').remove()"><i class="fa-solid fa-trash"></i></button></div>';
    list.appendChild(row);
}
function saveShortcuts() {
    var shortcuts = [];
    document.querySelectorAll('#shortcut-list .shortcut-row').forEach(function(row) {
        var img = row.querySelector('.sc-image').value.trim();
        var lnk = row.querySelector('.sc-link').value.trim();
        if (img) shortcuts.push({ image: img, link: lnk });
    });
    doPost('services/admin/settings.php', { shortcuts: JSON.stringify(shortcuts) }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: 'บันทึกปุ่มทางลัดแล้ว' }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}

// PROMO IMAGES
function addPromoRow() {
    var list = document.getElementById('promo-list');
    if (list.querySelectorAll('.promo-row').length >= 5) {
        Swal2.fire({ icon: 'warning', title: 'สูงสุด 5 รูปเท่านั้น' }); return;
    }
    var row = document.createElement('div');
    row.className = 'row g-2 mb-2 promo-row align-items-center';
    row.innerHTML = '<div class="col-5"><input type="text" class="form-control pr-image" placeholder="URL รูปภาพ https://..."></div><div class="col-5"><input type="text" class="form-control pr-link" placeholder="ลิงก์ เช่น shop.php"></div><div class="col-2 d-flex justify-content-end"><button class="btn btn-adm-del btn-sm" onclick="this.closest(\'.promo-row\').remove()"><i class="fa-solid fa-trash"></i></button></div>';
    list.appendChild(row);
}
function savePromos() {
    var promos = [];
    document.querySelectorAll('#promo-list .promo-row').forEach(function(row) {
        var img = row.querySelector('.pr-image').value.trim();
        var lnk = row.querySelector('.pr-link').value.trim();
        if (img) promos.push({ image: img, link: lnk });
    });
    if (promos.length > 5) { Swal2.fire({ icon: 'warning', title: 'สูงสุด 5 รูปเท่านั้น' }); return; }
    doPost('services/admin/settings.php', { promo_images: JSON.stringify(promos) }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: 'บันทึกรูปโปรโมชั่นแล้ว' }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}

// CATEGORIES
function addCat() {
    doPost('services/admin/categories.php', {
        action: 'add',
        name: document.getElementById('cat-name').value,
        description: document.getElementById('cat-desc').value,
        icon: document.getElementById('cat-icon').value || 'fa-tag',
        image_url: document.getElementById('cat-image').value,
    }, function(res) {
        if (res.status === 'success') { closeModal('modal-add-cat'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function openEditCat(cat) {
    document.getElementById('ecat-id').value = cat.id;
    document.getElementById('ecat-name').value = cat.name || '';
    document.getElementById('ecat-desc').value = cat.description || '';
    document.getElementById('ecat-icon').value = cat.icon || 'fa-tag';
    document.getElementById('ecat-image').value = cat.image_url || '';
    var prev = document.getElementById('ecat-img-preview');
    if (cat.image_url) prev.innerHTML = '<img src="'+cat.image_url+'" style="max-height:70px;border-radius:8px;" onerror="this.style.display=\'none\'">';
    else prev.innerHTML = '';
    openModal('modal-edit-cat');
}
function editCat() {
    doPost('services/admin/categories.php', {
        action: 'edit',
        id: document.getElementById('ecat-id').value,
        name: document.getElementById('ecat-name').value,
        description: document.getElementById('ecat-desc').value,
        icon: document.getElementById('ecat-icon').value,
        image_url: document.getElementById('ecat-image').value,
    }, function(res) {
        if (res.status === 'success') { closeModal('modal-edit-cat'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function deleteCat(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบหมวดหมู่?', text: 'ไม่สามารถกู้คืนได้', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => { if(r.isConfirmed) doPost('services/admin/categories.php', { action: 'delete', id: id }, res => { if(res.status==='success') location.reload(); }); });
}

// PRODUCTS
function addProduct() {
    doPost('services/admin/products.php', {
        action: 'add',
        name: document.getElementById('p-name').value,
        image_url: document.getElementById('p-image').value,
        price: document.getElementById('p-price').value,
        stock: document.getElementById('p-stock').value,
        category_id: document.getElementById('p-category').value,
        type: document.getElementById('p-type').value,
        description: document.getElementById('p-desc').value,
        content: document.getElementById('p-content').value,
    }, function(res) {
        if (res.status === 'success') { closeModal('modal-add-product'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function openEditProduct(p) {
    document.getElementById('ep-id').value = p.id;
    document.getElementById('ep-name').value = p.name || '';
    document.getElementById('ep-image').value = p.image_url || '';
    document.getElementById('ep-price').value = p.price || 0;
    document.getElementById('ep-category').value = p.category_id || '';
    document.getElementById('ep-type').value = p.type || '';
    document.getElementById('ep-active').value = (p.active === false || p.active == 0) ? '0' : '1';
    document.getElementById('ep-desc').value = p.description || '';
    document.getElementById('ep-content').value = p.content || '';
    var prev = document.getElementById('ep-img-preview');
    if(p.image_url) prev.innerHTML = '<img src="'+p.image_url+'" style="max-height:70px;border-radius:8px;" onerror="this.style.display=\'none\'">';
    else prev.innerHTML = '';
    openModal('modal-edit-product');
}
function editProduct() {
    doPost('services/admin/products.php', {
        action: 'edit',
        id: document.getElementById('ep-id').value,
        name: document.getElementById('ep-name').value,
        image_url: document.getElementById('ep-image').value,
        price: document.getElementById('ep-price').value,
        category_id: document.getElementById('ep-category').value,
        type: document.getElementById('ep-type').value,
        active: document.getElementById('ep-active').value,
        description: document.getElementById('ep-desc').value,
        content: document.getElementById('ep-content').value,
    }, function(res) {
        if (res.status === 'success') { closeModal('modal-edit-product'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
// ค้นหาในตาราง: พิมพ์ในช่องค้นหาแล้วซ่อนแถวที่ไม่ตรง
document.querySelectorAll('.adm-search').forEach(function(inp) {
    inp.addEventListener('input', function() {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('#' + this.dataset.target + ' tbody tr').forEach(function(tr) {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
});

// ===== สต็อกรายบรรทัด =====
function importStock() {
    const pid   = document.getElementById('imp-product').value;
    const lines = document.getElementById('imp-lines').value.trim();
    if (!pid) return Swal2.fire({ icon: 'warning', title: 'กรุณาเลือกสินค้า' });
    if (!lines) return Swal2.fire({ icon: 'warning', title: 'กรุณาวางรายการสต็อก' });
    doPost('services/admin/stock.php', { action: 'import', product_id: pid, lines: lines }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function clearUnsold(pid) {
    Swal2.fire({ icon: 'warning', title: 'ล้างสต็อกที่ยังไม่ขาย?', text: 'รายการที่ยังไม่ขายของสินค้านี้จะถูกลบ (รายการที่ขายแล้วยังคงอยู่)', showCancelButton: true, confirmButtonText: 'ล้าง', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => {
        if (r.isConfirmed) doPost('services/admin/stock.php', { action: 'clear_unsold', product_id: pid }, res => {
            if (res.status === 'success') Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload());
            else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
        });
    });
}

// ===== วงล้อเสี่ยงโชค =====
function openWheelPrize(p) {
    document.getElementById('wp-title').textContent = p ? 'แก้ไขรางวัลวงล้อ' : 'เพิ่มรางวัลวงล้อ';
    document.getElementById('wp-id').value     = p ? p.id : 0;
    document.getElementById('wp-name').value   = p ? p.name : '';
    document.getElementById('wp-type').value   = p ? p.type : 'prize';
    document.getElementById('wp-color').value  = p ? p.color : '#39c3fe';
    document.getElementById('wp-credit').value = p ? p.credit : 0;
    document.getElementById('wp-weight').value = p ? p.weight : 10;
    document.getElementById('wp-image').value  = p ? (p.image || '') : '';
    openModal('modal-wheel-prize');
}
function saveWheelPrize() {
    doPost('services/admin/wheel.php', {
        action: 'save_prize',
        id:     document.getElementById('wp-id').value,
        name:   document.getElementById('wp-name').value.trim(),
        type:   document.getElementById('wp-type').value,
        color:  document.getElementById('wp-color').value,
        credit: document.getElementById('wp-credit').value,
        weight: document.getElementById('wp-weight').value,
        image:  document.getElementById('wp-image').value.trim(),
    }, function(res) {
        if (res.status === 'success') { closeModal('modal-wheel-prize'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function deleteWheelPrize(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบรางวัลนี้?', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => {
        if (r.isConfirmed) doPost('services/admin/wheel.php', { action: 'delete_prize', id: id }, res => {
            if (res.status === 'success') location.reload();
            else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
        });
    });
}
function saveWheelSettings() {
    doPost('services/admin/wheel.php', {
        action: 'save_settings',
        spin_cost: document.getElementById('wh-cost').value,
        daily_limit: document.getElementById('wh-limit').value,
    }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: res.message });
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function resetWheel() {
    Swal2.fire({ icon: 'warning', title: 'รีเซ็ตรางวัลเป็นค่าเริ่มต้น?', text: 'รายการรางวัลปัจจุบันจะถูกแทนที่', showCancelButton: true, confirmButtonText: 'รีเซ็ต', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => {
        if (r.isConfirmed) doPost('services/admin/wheel.php', { action: 'reset_defaults' }, res => {
            if (res.status === 'success') location.reload();
            else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
        });
    });
}

function openAddStock(id, name) {
    document.getElementById('stock-pid').value = id;
    document.getElementById('stock-pname').textContent = name;
    document.getElementById('stock-amount').value = 1;
    openModal('modal-add-stock');
}
function addStock() {
    doPost('services/admin/products.php', {
        action: 'add_stock',
        product_id: document.getElementById('stock-pid').value,
        amount: document.getElementById('stock-amount').value,
    }, function(res) {
        if (res.status === 'success') { closeModal('modal-add-stock'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function deleteProduct(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบสินค้า?', text: 'ไม่สามารถกู้คืนได้', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => {
        if(r.isConfirmed) doPost('services/admin/products.php', { action: 'delete', id: id }, res => {
            if(res.status==='success') Swal2.fire({ icon: 'success', title: 'ลบสินค้าแล้ว' }).then(() => location.reload());
            else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message || 'ไม่สามารถลบสินค้าได้' });
        });
    });
}

// USERS
function openEditUser(u) {
    document.getElementById('eu-id').value = u.id;
    document.getElementById('eu-username').textContent = u.username;
    document.getElementById('eu-point').value = '';
    document.getElementById('eu-role').value = u.role || 0;
    openModal('modal-edit-user');
}
function saveUser() {
    var id = document.getElementById('eu-id').value;
    var pt = document.getElementById('eu-point').value;
    var role = document.getElementById('eu-role').value;
    var done = 0, total = pt !== '' ? 2 : 1;
    function checkDone() { done++; if(done >= total) Swal2.fire({ icon: 'success', title: 'บันทึกแล้ว' }).then(() => location.reload()); }
    if (pt !== '') {
        doPost('services/admin/users.php', { action: 'add_point', id: id, amount: pt }, function(res) {
            if (res.status !== 'success') { Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message }); return; }
            checkDone();
        });
    }
    doPost('services/admin/users.php', { action: 'set_role', id: id, role: role }, function(res) {
        if (res.status !== 'success') { Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message }); return; }
        checkDone();
    });
    closeModal('modal-edit-user');
}
function deleteUser(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบผู้ใช้?', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => { if(r.isConfirmed) doPost('services/admin/users.php', { action: 'delete', id: id }, res => { if(res.status==='success') location.reload(); }); });
}

// VOUCHERS
function addVoucher() {
    const code = document.getElementById('v-code').value.trim().toUpperCase();
    const amount = Number(document.getElementById('v-amount').value);
    if (!/^[A-Z0-9][A-Z0-9_-]{2,63}$/.test(code)) return Swal2.fire({ icon: 'warning', title: 'กรุณาตรวจรูปแบบโค้ด', text: 'ใช้ 3–64 ตัวอักษร A–Z, 0–9, - หรือ _' });
    if (!Number.isFinite(amount) || amount <= 0) return Swal2.fire({ icon: 'warning', title: 'กรุณากรอกจำนวนเงิน', text: 'จำนวนเงินต้องมากกว่า 0 บาท' });
    doPost('services/admin/vouchers.php', { action: 'add', code: code, amount: amount }, function(res) {
        if (res.status === 'success') { closeModal('modal-add-voucher'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function generateVoucher() {
    const amount = Number(document.getElementById('gv-amount').value);
    const qty = Number(document.getElementById('gv-qty').value);
    if (!Number.isFinite(amount) || amount <= 0) return Swal2.fire({ icon: 'warning', title: 'กรุณากรอกจำนวนเงินต่อโค้ด', text: 'ระบุจำนวนเงินมากกว่า 0 บาทก่อนสร้าง' });
    if (!Number.isInteger(qty) || qty < 1 || qty > 100) return Swal2.fire({ icon: 'warning', title: 'จำนวนโค้ดไม่ถูกต้อง', text: 'เลือกจำนวนตั้งแต่ 1 ถึง 100 โค้ด' });
    doPost('services/admin/vouchers.php', { action: 'generate', amount: amount, qty: qty }, function(res) {
        if (res.status === 'success') {
            document.getElementById('gv-result').style.display = 'block';
            document.getElementById('gv-codes').value = res.codes.join('\n');
            Swal2.fire({ icon: 'success', title: res.message });
        } else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function deleteVoucher(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบโค้ด?', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => { if(r.isConfirmed) doPost('services/admin/vouchers.php', { action: 'delete', id: id }, res => { if(res.status==='success') location.reload(); }); });
}

// ===== Q&A / สินค้าแนะนำ / โค้ดผู้แนะนำ (รวมจาก Heehub + SCR) =====
function addQa() {
    doPost('services/admin/qa.php', { action: 'add', q: document.getElementById('qa-new-q').value, a: document.getElementById('qa-new-a').value }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function editQa(id, q, a) {
    Swal2.fire({
        title: 'แก้ไข Q&A',
        html: '<input id="swal-q" class="swal2-input" value="' + q.replace(/"/g, '&quot;') + '"><textarea id="swal-a" class="swal2-textarea">' + a.replace(/</g, '&lt;') + '</textarea>',
        showCancelButton: true, confirmButtonText: 'บันทึก', cancelButtonText: 'ยกเลิก',
        preConfirm: () => ({ q: document.getElementById('swal-q').value, a: document.getElementById('swal-a').value })
    }).then(r => {
        if (!r.isConfirmed) return;
        doPost('services/admin/qa.php', { action: 'edit', id: id, q: r.value.q, a: r.value.a }, function(res) {
            if (res.status === 'success') Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload());
            else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
        });
    });
}
function deleteQa(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบ Q&A นี้?', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => { if (r.isConfirmed) doPost('services/admin/qa.php', { action: 'delete', id: id }, res => { if (res.status === 'success') location.reload(); }); });
}
function saveRecom() {
    var ids = [];
    document.querySelectorAll('.recom-chk:checked').forEach(function(el) { ids.push(parseInt(el.value, 10)); });
    doPost('services/admin/recom.php', { action: 'save', ids: JSON.stringify(ids) }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: res.message });
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function addPromo() {
    doPost('services/admin/promo.php', {
        action: 'add',
        code: document.getElementById('pr-code').value,
        owner: document.getElementById('pr-owner').value,
        bonus_percent: document.getElementById('pr-pct').value,
    }, function(res) {
        if (res.status === 'success') Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload());
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function togglePromo(id) {
    doPost('services/admin/promo.php', { action: 'toggle', id: id }, function(res) { if (res.status === 'success') location.reload(); });
}
function deletePromo(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบโค้ดนี้?', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => { if (r.isConfirmed) doPost('services/admin/promo.php', { action: 'delete', id: id }, res => { if (res.status === 'success') location.reload(); }); });
}

// TOPUP
function approveTopup(id, amount) {
    document.getElementById('at-id').value = id;
    document.getElementById('at-amount').value = amount > 0 ? amount : '';
    openModal('modal-approve-topup');
}
function confirmApprove() {
    doPost('services/admin/topup.php', {
        action: 'approve',
        id: document.getElementById('at-id').value,
        amount: document.getElementById('at-amount').value,
    }, function(res) {
        if (res.status === 'success') { closeModal('modal-approve-topup'); Swal2.fire({ icon: 'success', title: res.message }).then(() => location.reload()); }
        else Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
    });
}
function rejectTopup(id) {
    Swal2.fire({ icon: 'warning', title: 'ปฏิเสธรายการนี้?', showCancelButton: true, confirmButtonText: 'ปฏิเสธ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => { if(r.isConfirmed) doPost('services/admin/topup.php', { action: 'reject', id: id }, res => { if(res.status==='success') location.reload(); }); });
}
function deleteTopup(id) {
    Swal2.fire({ icon: 'warning', title: 'ลบรายการ?', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' })
    .then(r => { if(r.isConfirmed) doPost('services/admin/topup.php', { action: 'delete', id: id }, res => { if(res.status==='success') location.reload(); }); });
}
</script>
<script>
// ===== พื้นหลัง & เพลง (ผ่าน services/admin/media.php) =====
(function () {
    const API = 'services/admin/media.php';
    const toast = res => res.status === 'success'
        ? Swal2.fire({ icon: 'success', title: 'สำเร็จ', text: res.message, timer: 1400, showConfirmButton: false }).then(() => location.reload())
        : Swal2.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });

    async function send(fields, file) {
        const fd = new FormData();
        for (const k in fields) fd.append(k, fields[k]);
        if (file) fd.append('file', file);
        try {
            const r = await fetch(API, { method: 'POST', body: fd, credentials: 'same-origin' });
            return await r.json();
        } catch (e) {
            return { status: 'error', message: 'เชื่อมต่อเซิร์ฟเวอร์ไม่ได้' };
        }
    }
    function bindDrop(zoneId, inputId, onFile) {
        const zone = document.getElementById(zoneId), input = document.getElementById(inputId);
        zone.addEventListener('click', () => input.click());
        zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('is-over'); });
        zone.addEventListener('dragleave', () => zone.classList.remove('is-over'));
        zone.addEventListener('drop', e => { e.preventDefault(); zone.classList.remove('is-over'); if (e.dataTransfer.files[0]) onFile(e.dataTransfer.files[0]); });
        input.addEventListener('change', () => { if (input.files[0]) onFile(input.files[0]); input.value = ''; });
    }
    const overlay = () => (document.getElementById('bg-ov').value / 100).toFixed(2);

    document.getElementById('bg-ov').addEventListener('input', e => {
        document.getElementById('bg-ov-val').textContent = e.target.value;
        document.getElementById('bg-preview-ov').style.background = 'rgba(255,255,255,' + (e.target.value / 100) + ')';
    });
    document.getElementById('bg-url').addEventListener('input', e => {
        const u = e.target.value.trim();
        document.getElementById('bg-preview').style.backgroundImage = u ? 'url("' + u.replace(/"/g, '') + '")' : 'none';
    });
    document.getElementById('music-title').addEventListener('input', e => {
        document.getElementById('music-title-view').textContent = e.target.value || 'เพลงพื้นหลัง';
    });
    document.getElementById('music-url').addEventListener('change', e => {
        const u = e.target.value.trim();
        document.getElementById('music-preview').href = /^https:\/\/(?:www\.)?(?:youtube\.com|youtu\.be)\//i.test(u) ? u : 'https://www.youtube.com';
    });
    document.getElementById('music-on').addEventListener('change', e => {
        document.getElementById('music-bars').classList.toggle('on', e.target.checked);
    });

    bindDrop('bg-drop', 'bg-file', async file => {
        if (!/^image\//.test(file.type)) return Swal2.fire({ icon: 'error', title: 'ไฟล์ไม่ใช่รูปภาพ' });
        Swal2.fire({ title: 'กำลังอัปโหลด...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        const res = await send({ action: 'upload_bg', bg_overlay: overlay() }, file);
        if (res.status === 'success') toast(res); else { Swal2.close(); toast(res); }
    });
    window.mediaUseBgUrl = () => {
        const url = document.getElementById('bg-url').value.trim();
        if (!url) return Swal2.fire({ icon: 'warning', title: 'กรุณาใส่ลิงก์รูป' });
        send({ action: 'save_bg', bg_url: url, bg_overlay: overlay() }).then(toast);
    };
    window.mediaSaveBg = () => {
        send({ action: 'save_bg', bg_url: document.getElementById('bg-url').value.trim(), bg_overlay: overlay() }).then(toast);
    };
    window.mediaRemoveBg = async () => {
        const r = await Swal2.fire({ icon: 'warning', title: 'ลบพื้นหลัง?', showCancelButton: true, confirmButtonText: 'ลบ', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc3545' });
        if (r.isConfirmed) send({ action: 'remove_bg' }).then(toast);
    };
    window.mediaSaveMusic = () => {
        send({
            action: 'save_music',
            music_enabled: document.getElementById('music-on').checked ? '1' : '0',
            music_title: document.getElementById('music-title').value.trim(),
            music_url: document.getElementById('music-url').value.trim(),
            music_volume: (document.getElementById('music-vol').value / 100).toFixed(2)
        }).then(toast);
    };

    // เปิดแท็บพื้นหลัง & เพลงโดยตรง: admin.php?tab=media
    const tab = new URLSearchParams(location.search).get('tab');
    if (tab === 'media') {
        const link = document.querySelector('.admin-sidebar a[onclick*="media"]');
        showSec({ preventDefault() {} }, 'media', link);
    }
})();
</script>
<script src="services/js/bgm.js"></script>
<script src="services/js/admin-premium.js" defer></script>
</body>
</html>
