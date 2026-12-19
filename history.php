<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php?redirect=history.php'); exit; }
require_once __DIR__ . '/db.php';

$uid      = $_SESSION['user_id'];
$orders   = json_read('orders.json');
$products = json_read('products.json');
$categories = json_read('categories.json');

$myOrders = array_filter($orders, fn($o) => $o['user_id'] == $uid);
$myOrders = array_values($myOrders);

$catMap = [];
foreach ($categories as $c) { $catMap[$c['id']] = $c; }
$prodMap = [];
foreach ($products as $p) { $prodMap[$p['id']] = $p; }

$orders_general  = [];
$orders_program  = [];

foreach ($myOrders as $o) {
    $catId = isset($prodMap[$o['product_id']]) ? $prodMap[$o['product_id']]['category_id'] : 0;
    if ($catId == 2) {
        $orders_program[] = $o;
    } else {
        $orders_general[] = $o;
    }
}

$topup_history = json_read('topup_history.json');
$myTopup = array_filter($topup_history, fn($t) => $t['user_id'] == $uid);
$myTopup = array_values($myTopup);
require_once __DIR__ . '/_settings.php';

// Fallback ค่าสีเริ่มต้น
$colorPrimary = $colorPrimary ?? '#8b5cf6';
$colorSec     = $colorSec ?? '#6d28d9';
$siteLogo     = $siteLogo ?? 'https://img2.pic.in.th/-Razex.webp';
$siteName     = $siteName ?? 'Razex Studio';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการสั่งซื้อ - <?= htmlspecialchars($siteName) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($siteLogo) ?>" type="image/png">

    <link rel="stylesheet" href="services/styles/styles.css">
    <link rel="stylesheet" href="services/styles/theme.css">
    <link rel="stylesheet" href="services/styles/responsive.css">
    <link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet">
    <script src="services/vendor/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="services/vendor/jquery/jquery.min.js"></script>
    <link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
    <script src="services/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    
    <link href="services/vendor/fonts.css" rel="stylesheet">

<style>
/* ============================================
   DESIGN TOKENS
   ============================================ */
:root {
    --main: <?= $colorPrimary ?>;
    --main-rgb: <?= hexdec(substr($colorPrimary,1,2)) ?>, <?= hexdec(substr($colorPrimary,3,2)) ?>, <?= hexdec(substr($colorPrimary,5,2)) ?>;
    --sub: <?= $colorSec ?>;
    --sub-rgb: <?= hexdec(substr($colorSec,1,2)) ?>, <?= hexdec(substr($colorSec,3,2)) ?>, <?= hexdec(substr($colorSec,5,2)) ?>;

    --text: #0e1116;
    --text-soft: #525b6b;
    --text-mute: #8a94a6;
    --line: rgba(14, 17, 22, 0.07);
    --line-strong: rgba(14, 17, 22, 0.12);

    --main-10: rgba(var(--main-rgb), 0.10);
    --main-20: rgba(var(--main-rgb), 0.20);
    --main-30: rgba(var(--main-rgb), 0.30);
    --main-50: rgba(var(--main-rgb), 0.50);

    --r-sm: 12px;
    --r-md: 18px;
    --r-lg: 26px;
    --r-xl: 34px;
    --r-full: 999px;

    --shadow-sm: 0 4px 16px rgba(14, 17, 22, 0.05);
    --shadow-md: 0 12px 32px rgba(14, 17, 22, 0.08);
    --shadow-lg: 0 24px 64px rgba(14, 17, 22, 0.12);

    --ease: cubic-bezier(0.22, 1, 0.36, 1);
}

* { box-sizing: border-box; }
*, html, body { font-family: 'Kanit', sans-serif; color: var(--text); }

/* ============================================
   BODY + BACKGROUND IMAGE
   ============================================ */
body {
    background-image: url('https://img1.pic.in.th/images/-8e042de33e6ceb682.png');
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-position: center;
    background-size: cover;
    background-color: #f3f6fb;
    overflow-x: hidden;
    min-height: 100vh;
    position: relative;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
        radial-gradient(ellipse 1400px 900px at 50% 40%, rgba(255, 255, 255, 0.60) 0%, rgba(255, 255, 255, 0.75) 55%, rgba(243, 246, 251, 0.85) 100%),
        radial-gradient(ellipse 900px 500px at 15% 0%, rgba(var(--main-rgb), 0.12), transparent 60%);
    pointer-events: none;
    z-index: 0;
}

.container, .container-fluid { position: relative; z-index: 1; }

/* ============================================
   NAVBAR
   ============================================ */
.nav-wrap {
    position: sticky; top: 0; z-index: 1000; padding: 16px 0; transition: padding 0.35s var(--ease);
}
.nav-wrap.scrolled { padding: 8px 0; }

.nav-inner {
    background: rgba(255, 255, 255, 0.65);
    backdrop-filter: saturate(180%) blur(24px);
    -webkit-backdrop-filter: saturate(180%) blur(24px);
    border: 1px solid rgba(255, 255, 255, 0.85);
    border-radius: var(--r-full);
    padding: 10px 20px;
    display: flex; align-items: center; gap: 20px;
    box-shadow: 0 4px 24px rgba(14, 17, 22, 0.06), inset 0 0 0 1px rgba(255, 255, 255, 0.5);
    transition: all 0.35s var(--ease);
    max-width: 1180px; margin: 0 auto;
}
.nav-wrap.scrolled .nav-inner {
    background: rgba(255, 255, 255, 0.88);
    box-shadow: 0 8px 32px rgba(14, 17, 22, 0.10), inset 0 0 0 1px rgba(255, 255, 255, 0.8);
}

.nav-logo { height: 40px; width: auto; display: block; transition: transform 0.3s var(--ease); }
.nav-logo:hover { transform: scale(1.06) rotate(-2deg); }

.nav-links { display: flex; align-items: center; gap: 4px; flex: 1; list-style: none; margin: 0; padding: 0; justify-content: center; }
.nav-link-item {
    display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: var(--r-full);
    font-size: 0.9rem; font-weight: 500; color: #475569 !important; text-decoration: none; transition: all 0.25s var(--ease); white-space: nowrap;
}
.nav-link-item i { color: #64748b !important; font-size: 0.95rem; transition: all 0.25s var(--ease); }
.nav-link-item:hover { background: var(--main-10); color: var(--main) !important; }
.nav-link-item:hover i { color: var(--main) !important; }
.nav-link-item.active { background: linear-gradient(135deg, var(--main), var(--sub)); color: #fff !important; box-shadow: 0 6px 20px rgba(var(--main-rgb), 0.35); }
.nav-link-item.active i { color: #fff !important; }

.nav-actions { display: flex; align-items: center; gap: 8px; }
.nav-user {
    display: inline-flex; align-items: center; gap: 8px; padding: 5px; border-radius: var(--r-full);
    background: var(--main-10); border: 1px solid var(--main-20); text-decoration: none; color: var(--text) !important;
    font-weight: 600; font-size: 0.85rem; transition: all 0.25s var(--ease);
}
.nav-user:hover { background: var(--main-20); }
.nav-user img, .nav-user .avatar-icon { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; }
.nav-user .avatar-icon { background: linear-gradient(135deg, var(--main), var(--sub)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 0.85rem; }
.nav-toggle { display: none; background: transparent; border: none; font-size: 1.3rem; cursor: pointer; }

@media (max-width: 992px) {
    .nav-links { position: fixed; top: 76px; left: 16px; right: 16px; flex-direction: column; align-items: stretch; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px); border: 1px solid var(--line); border-radius: var(--r-lg); padding: 12px; box-shadow: var(--shadow-lg); transform: translateY(-12px); opacity: 0; pointer-events: none; transition: all 0.3s var(--ease); z-index: 999; }
    .nav-links.open { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .nav-link-item { justify-content: flex-start; padding: 12px 18px; }
    .nav-toggle { display: block; }
}

/* ============================================
   MAIN CONTAINER & TABS
   ============================================ */
.page-header { text-align: center; margin: 40px 0 30px; position: relative; z-index: 1; }
.page-title { font-family: 'Space Grotesk', 'Kanit', sans-serif; font-size: 2.2rem; font-weight: 800; color: var(--text); margin-bottom: 8px; letter-spacing: -0.03em; }
.page-subtitle { font-size: 1rem; color: var(--text-soft); }

.history-card {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.9);
    border-radius: var(--r-xl);
    padding: 30px;
    box-shadow: var(--shadow-lg);
    margin-bottom: 60px;
    position: relative;
    z-index: 1;
}

.tab-nav { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; justify-content: center; }
.tab-btn {
    border: 1px solid var(--line-strong);
    background: #fff;
    color: var(--text-soft);
    border-radius: var(--r-full);
    padding: 10px 24px;
    font-family: 'Kanit', sans-serif;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s var(--ease);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.tab-btn:hover { background: var(--main-10); border-color: var(--main-30); color: var(--main); }
.tab-btn.active {
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff;
    border-color: transparent;
    box-shadow: 0 8px 20px rgba(var(--main-rgb), 0.35);
}
.tab-btn.active .badge {
    background: #fff !important;
    color: var(--main) !important;
}

.tab-pane { display: none; animation: fadeIn 0.4s ease; }
.tab-pane.active { display: block; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ============================================
   TABLES (DataTables Customization)
   ============================================ */
.table-responsive {
    background: #fff;
    border-radius: var(--r-lg);
    border: 1px solid var(--line);
    padding: 10px;
    box-shadow: var(--shadow-sm);
}

table.dataTable {
    border-collapse: collapse !important;
    margin-top: 10px !important;
    margin-bottom: 10px !important;
    width: 100% !important;
}

table.dataTable thead th {
    background: var(--main-10) !important;
    color: var(--text) !important;
    font-weight: 700;
    font-size: 0.85rem;
    border-bottom: 2px solid var(--main-30) !important;
    padding: 14px 16px !important;
    white-space: nowrap;
}

table.dataTable tbody td {
    font-size: 0.9rem;
    vertical-align: middle;
    padding: 12px 16px !important;
    border-bottom: 1px solid var(--line) !important;
    color: var(--text-soft);
}

table.dataTable tbody tr:hover {
    background-color: var(--main-05) !important;
}

table.dataTable tbody tr:last-child td {
    border-bottom: none !important;
}

/* DataTables Pagination */
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: var(--main) !important;
    border-color: var(--main) !important;
    color: #fff !important;
    border-radius: 8px !important;
    background-image: none !important;
    box-shadow: 0 4px 10px rgba(var(--main-rgb), 0.3);
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--main-10) !important;
    border-color: var(--main-30) !important;
    color: var(--main) !important;
    border-radius: 8px !important;
}
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid var(--line-strong);
    border-radius: var(--r-full);
    padding: 6px 16px;
    outline: none;
    transition: 0.3s;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: var(--main);
    box-shadow: 0 0 0 3px var(--main-10);
}

/* Custom Elements */
.product-thumb {
    width: 52px;
    height: 52px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid var(--line);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.btn-view-content {
    background: var(--main-10);
    border: 1.5px solid var(--main-20);
    color: var(--main);
    border-radius: var(--r-sm);
    padding: 6px 16px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s var(--ease);
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-view-content:hover {
    background: var(--main);
    color: #fff;
    border-color: var(--main);
    box-shadow: 0 6px 16px rgba(var(--main-rgb), 0.35);
    transform: translateY(-1px);
}

.badge-success { background: #ecfdf5; color: #059669; border-radius: 50px; padding: 5px 12px; font-size: 0.78rem; font-weight: 600; }
.badge-pending { background: #fffbeb; color: #d97706; border-radius: 50px; padding: 5px 12px; font-size: 0.78rem; font-weight: 600; }

/* Empty State */
.empty-state { text-align: center; padding: 4rem 1rem; }
.empty-state i { font-size: 4rem; color: var(--main-30); margin-bottom: 1.5rem; }
.empty-state p { font-size: 1.1rem; color: var(--text-soft); margin-bottom: 1.5rem; }
.btn-shop-now {
    display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px;
    background: linear-gradient(135deg, var(--main), var(--sub)); color: #fff !important;
    border-radius: var(--r-full); font-weight: 600; text-decoration: none; transition: 0.3s;
    box-shadow: 0 8px 20px rgba(var(--main-rgb), 0.35);
}
.btn-shop-now:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(var(--main-rgb), 0.45); }

/* ============================================
   FOOTER
   ============================================ */
.site-footer { margin-top: 60px; background: linear-gradient(180deg, #0b0d13 0%, #050609 100%); border-radius: 40px 40px 0 0; position: relative; overflow: hidden; color: #fff; padding-top: 10px; }
.footer-ticker { background: linear-gradient(90deg, var(--main), var(--sub)); padding: 12px 0; overflow: hidden; }
.footer-ticker-track { display: flex; gap: 60px; animation: ticker 30s linear infinite; white-space: nowrap; width: max-content; }
@keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }
.footer-ticker-item { font-size: 0.75rem; font-weight: 700; color: #fff; text-transform: uppercase; }
.footer-body { max-width: 1180px; margin: 0 auto; padding: 40px 32px 30px; text-align: center; }
.footer-copy { font-size: 0.85rem; color: #6b7688; margin: 0; }

/* Responsive */
@media (max-width: 768px) {
    .history-card { padding: 20px; border-radius: var(--r-lg); }
    .page-title { font-size: 1.6rem; }
    .tab-btn { padding: 8px 16px; font-size: 0.85rem; }
    .dataTables_wrapper .dataTables_filter { text-align: left; margin-bottom: 10px; }
}
</style>
    <link rel="stylesheet" href="services/styles/premium.css">
</head>
<body>

<!-- ====== NAVBAR ====== -->
<div class="nav-wrap" id="navWrap">
    <div class="container-fluid px-2" style="max-width:1180px;">
        <nav class="nav-inner">
            <a href="home.php">
                <img class="nav-logo" src="<?= htmlspecialchars($siteLogo) ?>" alt="<?= htmlspecialchars($siteName) ?>">
            </a>

            <ul class="nav-links" id="navLinks">
                <li><a class="nav-link-item" href="home.php"><i class="fa-duotone fa-house"></i>หน้าหลัก</a></li>
                <li><a class="nav-link-item" href="shop.php"><i class="fa-duotone fa-store"></i>ร้านค้า</a></li>
                <li><a class="nav-link-item" href="random_wheel.php"><i class="fa-duotone fa-dice"></i>มินิเกม</a></li>
                <li><a class="nav-link-item" href="app.php"><i class="fa-duotone fa-crown"></i>แอพพรีเมี่ยม</a></li>
                <li><a class="nav-link-item" href="angpao.php"><i class="fa-duotone fa-wallet"></i>เติมเงิน</a></li>
                <li><a class="nav-link-item" href="contact.php"><i class="fa-duotone fa-headset"></i>ติดต่อ</a></li>
            </ul>

            <div class="nav-actions">
                <a href="profile.php" class="nav-user">
                    <div class="avatar-icon"><i class="fa-solid fa-user"></i></div>
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                </a>
                <a href="logout.php" class="nav-btn-ghost" style="color:#dc2626 !important; border-color: #fecaca; background: #fef2f2;">
                    <i class="fa-duotone fa-sign-out"></i>ออกจากระบบ
                </a>
                <button class="nav-toggle" id="navToggle"><i class="fa-solid fa-bars"></i></button>
            </div>
        </nav>
    </div>
</div>

<script>
window.addEventListener("scroll", () => {
    document.getElementById("navWrap").classList.toggle("scrolled", window.scrollY > 20);
});
document.getElementById("navToggle")?.addEventListener("click", () => {
    document.getElementById("navLinks").classList.toggle("open");
});
</script>

<!-- ====== MAIN CONTENT ====== -->
<div class="container" style="max-width:1180px;">
    
    <!-- Page Header -->
    <div class="page-header" data-aos="fade-down">
        <h1 class="page-title"><i class="fa-duotone fa-clock-rotate-left" style="color:var(--main); margin-right:10px;"></i> ประวัติการสั่งซื้อ</h1>
        <p class="page-subtitle">ตรวจสอบรายการสั่งซื้อและประวัติการเติมเงินของคุณได้ที่นี่</p>
    </div>

    <!-- History Card -->
    <div class="history-card" data-aos="fade-up">

        <!-- Tabs -->
        <div class="tab-nav">
            <button class="tab-btn active" onclick="showTab('tab-general', this)">
                <i class="fa-duotone fa-box"></i> สินค้าทั่วไป
                <span class="badge" style="background:var(--main); color:#fff; border-radius:50px; padding:2px 8px; font-size:0.75rem;"><?php echo count($orders_general); ?></span>
            </button>
            <button class="tab-btn" onclick="showTab('tab-program', this)">
                <i class="fa-duotone fa-mobile-screen"></i> โปรแกรม/แอพ
                <span class="badge" style="background:var(--main); color:#fff; border-radius:50px; padding:2px 8px; font-size:0.75rem;"><?php echo count($orders_program); ?></span>
            </button>
            <button class="tab-btn" onclick="showTab('tab-topup', this)">
                <i class="fa-duotone fa-wallet"></i> ประวัติเติมเงิน
                <span class="badge" style="background:var(--main); color:#fff; border-radius:50px; padding:2px 8px; font-size:0.75rem;"><?php echo count($myTopup); ?></span>
            </button>
        </div>

        <!-- Tab: สินค้าทั่วไป -->
        <div id="tab-general" class="tab-pane active">
            <?php if (empty($orders_general)): ?>
            <div class="empty-state">
                <i class="fa-duotone fa-box-open"></i>
                <p>ยังไม่มีประวัติการสั่งซื้อสินค้าทั่วไป</p>
                <a href="shop.php" class="btn-shop-now"><i class="fa-duotone fa-store"></i> ไปที่ร้านค้า</a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table id="table-general" class="table w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>รูปสินค้า</th>
                            <th>ชื่อสินค้า</th>
                            <th>จำนวน</th>
                            <th>ราคารวม</th>
                            <th>วันที่</th>
                            <th>รายละเอียด</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders_general as $n => $o):
                            $img     = isset($prodMap[$o['product_id']]) ? $prodMap[$o['product_id']]['image_url'] : '';
                            $content = isset($o['content']) ? $o['content'] : '';
                        ?>
                        <tr>
                            <td><?php echo $n+1; ?></td>
                            <td>
                                <?php if ($img): ?>
                                <img src="<?php echo htmlspecialchars($img); ?>" class="product-thumb" onerror="this.src='<?= $siteLogo ?>'">
                                <?php else: ?>
                                <div style="width:52px;height:52px;background:var(--main-10);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="fa-duotone fa-image" style="color:var(--main)"></i></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold" style="color:var(--text)"><?php echo htmlspecialchars($o['product_name']); ?></td>
                            <td><?php echo $o['count']; ?> ชิ้น</td>
                            <td style="color:var(--main);font-weight:700;">฿<?php echo number_format($o['total']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                            <td>
                                <?php if ($content): ?>
                                <button class="btn-view-content" onclick="viewContent(<?php echo htmlspecialchars(json_encode($o['product_name']), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($content), ENT_QUOTES); ?>)">
                                    <i class="fa-duotone fa-eye"></i> ดูข้อมูล
                                </button>
                                <?php else: ?>
                                <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Tab: โปรแกรม/แอพ -->
        <div id="tab-program" class="tab-pane">
            <?php if (empty($orders_program)): ?>
            <div class="empty-state">
                <i class="fa-duotone fa-mobile-screen"></i>
                <p>ยังไม่มีประวัติการสั่งซื้อโปรแกรม/แอพ</p>
                <a href="app.php" class="btn-shop-now"><i class="fa-duotone fa-crown"></i> ไปที่แอพพรีเมี่ยม</a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table id="table-program" class="table w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>รูปสินค้า</th>
                            <th>ชื่อสินค้า</th>
                            <th>ราคารวม</th>
                            <th>วันที่</th>
                            <th>รายละเอียด</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders_program as $n => $o):
                            $img     = isset($prodMap[$o['product_id']]) ? $prodMap[$o['product_id']]['image_url'] : '';
                            $content = isset($o['content']) ? $o['content'] : '';
                        ?>
                        <tr>
                            <td><?php echo $n+1; ?></td>
                            <td>
                                <?php if ($img): ?>
                                <img src="<?php echo htmlspecialchars($img); ?>" class="product-thumb" onerror="this.src='<?= $siteLogo ?>'">
                                <?php else: ?>
                                <div style="width:52px;height:52px;background:var(--main-10);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="fa-duotone fa-image" style="color:var(--main)"></i></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold" style="color:var(--text)"><?php echo htmlspecialchars($o['product_name']); ?></td>
                            <td style="color:var(--main);font-weight:700;">฿<?php echo number_format($o['total']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                            <td>
                                <?php if ($content): ?>
                                <button class="btn-view-content" onclick="viewContent(<?php echo htmlspecialchars(json_encode($o['product_name']), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($content), ENT_QUOTES); ?>)">
                                    <i class="fa-duotone fa-eye"></i> ดูข้อมูล
                                </button>
                                <?php else: ?>
                                <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Tab: ประวัติเติมเงิน -->
        <div id="tab-topup" class="tab-pane">
            <?php if (empty($myTopup)): ?>
            <div class="empty-state">
                <i class="fa-duotone fa-wallet"></i>
                <p>ยังไม่มีประวัติการเติมเงิน</p>
                <a href="angpao.php" class="btn-shop-now"><i class="fa-duotone fa-wallet"></i> เติมเงินเลย</a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table id="table-topup" class="table w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ประเภท</th>
                            <th>จำนวนเงิน</th>
                            <th>หมายเหตุ</th>
                            <th>สถานะ</th>
                            <th>วันที่</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_reverse($myTopup) as $n => $t): ?>
                        <tr>
                            <td><?php echo $n+1; ?></td>
                            <td>
                                <?php if ($t['type'] === 'redeem'): ?>
                                    <i class="fa-duotone fa-code" style="color:var(--main); margin-right:5px;"></i> โค้ด
                                <?php elseif ($t['type'] === 'slip'): ?>
                                    <i class="fa-duotone fa-file-image" style="color:var(--main); margin-right:5px;"></i> สลิปธนาคาร
                                <?php elseif ($t['type'] === 'truemoney'): ?>
                                    <i class="fa-duotone fa-envelope-open-dollar" style="color:var(--main); margin-right:5px;"></i> ซองอั่งเปา
                                <?php else: ?>
                                    <i class="fa-duotone fa-circle-dollar" style="color:var(--main); margin-right:5px;"></i> อื่นๆ
                                <?php endif; ?>
                            </td>
                            <td style="color:var(--main);font-weight:700;">
                                <?php echo $t['amount'] > 0 ? '฿' . number_format($t['amount']) : '-'; ?>
                            </td>
                            <td><?php echo htmlspecialchars($t['note'] ?? '-'); ?></td>
                            <td>
                                <?php if ($t['status'] === 'success'): ?>
                                    <span class="badge-success"><i class="fa-duotone fa-check"></i> สำเร็จ</span>
                                <?php else: ?>
                                    <span class="badge-pending"><i class="fa-duotone fa-clock"></i> รอตรวจสอบ</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($t['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- ====== FOOTER ====== -->
<footer class="site-footer">
    <div class="footer-ticker">
        <div class="footer-ticker-track">
            <?php for($i=0;$i<12;$i++): ?>
            <div class="footer-ticker-item">✦ ปลอดภัย มั่นใจได้ 100%</div>
            <?php endfor; ?>
        </div>
    </div>
    <div class="footer-body">
        <div class="footer-copy">&copy; <?= date('Y') ?> &mdash; <?= $siteName ?>. All rights reserved.</div>
    </div>
</footer>

<script>
function showTab(id, btn) {
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    btn.classList.add('active');
}

function viewContent(productName, content) {
    function escHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    const lines = content.split('\n').map(function(l) {
        return '<div style="margin-bottom:8px;word-break:break-all; font-size:0.95rem; border-bottom:1px dashed var(--line); padding-bottom:6px;">' + escHtml(l) + '</div>';
    }).join('');
    
    Swal.fire({
        title: '<div style="font-family:\'Kanit\',sans-serif; font-weight:700; font-size:1.2rem; color:var(--text);">' + productName + '</div>',
        html: '<div style="font-family:\'Kanit\',sans-serif;">'
            + '<div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:12px; padding:16px; text-align:left; margin-bottom:16px; max-height: 250px; overflow-y: auto;">'
            + lines
            + '</div>'
            + '<button id="copyContentBtn" class="btn-shop-now" style="width:100%; justify-content:center; font-size:0.9rem; padding:10px; box-shadow:none;">'
            + '<i class="fa-duotone fa-copy"></i> คัดลอกข้อมูลทั้งหมด'
            + '</button>'
            + '</div>',
        showConfirmButton: false,
        showCloseButton: true,
        width: '420px',
        padding: '1.5em',
        didOpen: function() {
            document.getElementById('copyContentBtn')?.addEventListener('click', function() {
                var btn = this;
                navigator.clipboard.writeText(content).then(function() {
                    btn.innerHTML = '<i class="fa-duotone fa-check"></i> คัดลอกสำเร็จ!';
                    btn.style.background = '#10b981';
                    btn.style.boxShadow = 'none';
                    setTimeout(function() {
                        btn.innerHTML = '<i class="fa-duotone fa-copy"></i> คัดลอกข้อมูลทั้งหมด';
                        btn.style.background = '';
                    }, 1800);
                });
            });
        }
    });
}

$(document).ready(function() {
    if ($('#table-general tbody tr').length > 0) {
        $('#table-general').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/th.json' },
            pageLength: 10,
            order: [[5, 'desc']],
            columnDefs: [{ orderable: false, targets: 6 }]
        });
    }
    if ($('#table-program tbody tr').length > 0) {
        $('#table-program').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/th.json' },
            pageLength: 10,
            order: [[4, 'desc']],
            columnDefs: [{ orderable: false, targets: 5 }]
        });
    }
    if ($('#table-topup tbody tr').length > 0) {
        $('#table-topup').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/th.json' }, pageLength: 10, order: [[5, 'desc']] });
    }
});
</script>
<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>