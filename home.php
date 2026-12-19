<?php
session_start();
if (file_exists(__DIR__ . '/db.php')) require_once __DIR__ . '/db.php';
if (file_exists(__DIR__ . '/_settings.php')) require_once __DIR__ . '/_settings.php';
if (file_exists(__DIR__ . '/lib/extras.php')) require_once __DIR__ . '/lib/extras.php';

$siteName     = $siteName ?? 'Razex Studio';
$siteLogo     = $siteLogo ?? 'https://img2.pic.in.th/-Razex.webp';
$colorPrimary = $colorPrimary ?? '#39c3fe';
$colorSec     = $colorSec ?? '#0d99ff';
$announcement = $announcement ?? 'ยินดีต้อนรับสู่ร้านค้าออนไลน์ของเรา';
$banners      = $banners ?? [];

$users      = function_exists('json_read') ? json_read('users.json') : [];
$products   = function_exists('json_read') ? json_read('products.json') : [];
$orders_all = function_exists('json_read') ? json_read('orders.json') : [];

$user_count     = is_array($users) ? count($users) : 0;
$product_count  = is_array($products) ? array_sum(array_column($products, 'stock')) : 0;

$currentUser = null;
if (isset($_SESSION['user_id']) && is_array($users)) {
    foreach ($users as $u) {
        if ($u['id'] == $_SESSION['user_id']) { $currentUser = $u; break; }
    }
}
$userBalance = $currentUser['balance'] ?? 0;
$userAvatar  = $currentUser['avatar_url'] ?? '';
$isAdmin = $currentUser && (int)($currentUser['role'] ?? 0) === 1;

// --- ระบบดึงสินค้าแนะนำ (แก้ไขส่วนที่หายไป) ---
$productMap = [];
if (is_array($products)) {
    foreach ($products as $p) { $productMap[$p['id']] = $p; }
}

$recomProducts = [];
if (function_exists('recom_ids')) {
    foreach (recom_ids() as $rid) {
        if (isset($productMap[$rid]) && ($productMap[$rid]['active'] ?? true)) {
            $recomProducts[] = $productMap[$rid];
        }
    }
}
// ถ้าระบบไม่ได้ตั้งค่าแนะนำไว้ ให้ใช้ 4 ชิ้นแรกแทนเพื่อไม่ให้หน้าว่าง
if (empty($recomProducts) && !empty($products)) {
    $recomProducts = array_slice($products, 0, 4);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteName) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($siteLogo) ?>" type="image/png">

    <link rel="stylesheet" href="services/styles/styles.css">
    <link rel="stylesheet" href="services/styles/theme.css">
    <link rel="stylesheet" href="services/styles/responsive.css">
    <link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet">
    <script src="services/vendor/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="services/vendor/jquery/jquery.min.js"></script>
    <link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
    <script src="services/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    
    <link href="services/vendor/fonts.css" rel="stylesheet">

<style>
/* ============================================
   HOME PAGE SPECIFIC CSS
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
    --main-05: rgba(var(--main-rgb), 0.05);
    --main-10: rgba(var(--main-rgb), 0.10);
    --main-20: rgba(var(--main-rgb), 0.20);
    --main-30: rgba(var(--main-rgb), 0.30);
    --r-full: 999px;
    --r-lg: 26px;
    --shadow-sm: 0 4px 16px rgba(14, 17, 22, 0.05);
    --shadow-md: 0 12px 32px rgba(14, 17, 22, 0.08);
    --shadow-lg: 0 24px 64px rgba(14, 17, 22, 0.12);
    --ease: cubic-bezier(0.22, 1, 0.36, 1);
}

* { box-sizing: border-box; }
*, html, body { font-family: 'Kanit', sans-serif; color: var(--text); }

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
        radial-gradient(ellipse 1400px 900px at 50% 40%, rgba(255, 255, 255, 0.55) 0%, rgba(255, 255, 255, 0.70) 55%, rgba(243, 246, 251, 0.78) 100%),
        radial-gradient(ellipse 900px 500px at 15% 0%, rgba(var(--main-rgb), 0.12), transparent 60%);
    pointer-events: none;
    z-index: 0;
}

.container, .container-fluid { position: relative; z-index: 1; }

/* Navbar */
.nav-wrap { position: sticky; top: 0; z-index: 1000; padding: 16px 0; transition: padding 0.35s var(--ease); }
.nav-wrap.scrolled { padding: 8px 0; }
.nav-inner {
    background: rgba(255, 255, 255, 0.75); backdrop-filter: saturate(180%) blur(24px); border: 1px solid rgba(255, 255, 255, 0.85);
    border-radius: var(--r-full); padding: 10px 20px; display: flex; align-items: center; gap: 20px;
    box-shadow: 0 4px 24px rgba(14, 17, 22, 0.06); transition: all 0.35s var(--ease); max-width: 1180px; margin: 0 auto;
}
.nav-wrap.scrolled .nav-inner { background: rgba(255, 255, 255, 0.95); box-shadow: 0 8px 32px rgba(14, 17, 22, 0.10); }
.nav-logo { height: 40px; width: auto; display: block; transition: transform 0.3s var(--ease); }
.nav-logo:hover { transform: scale(1.06); }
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
.nav-btn-ghost {
    display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: var(--r-full);
    font-size: 0.85rem; font-weight: 600; color: var(--text) !important; text-decoration: none;
    transition: all 0.25s var(--ease); background: rgba(255,255,255,0.6); border: 1px solid var(--line); cursor: pointer;
}
.nav-btn-ghost:hover { background: var(--main-10); border-color: var(--main-30); color: var(--main) !important; }
.nav-btn-primary {
    display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; border-radius: var(--r-full);
    font-size: 0.85rem; font-weight: 600; color: #fff !important; text-decoration: none;
    background: linear-gradient(135deg, var(--main), var(--sub)); border: none; box-shadow: 0 4px 16px rgba(var(--main-rgb), 0.35); transition: all 0.25s var(--ease); cursor: pointer;
}
.nav-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(var(--main-rgb), 0.45); }
.nav-btn-primary i { color: #fff !important; }
.nav-user {
    display: inline-flex; align-items: center; gap: 8px; padding: 5px; border-radius: var(--r-full);
    background: var(--main-10); border: 1px solid var(--main-20); text-decoration: none; color: var(--text) !important;
    font-weight: 600; font-size: 0.85rem; transition: all 0.25s var(--ease);
}
.nav-user:hover { background: var(--main-20); }
.nav-user img, .nav-user .avatar-icon { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; }
.nav-user .avatar-icon { background: linear-gradient(135deg, var(--main), var(--sub)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 0.85rem; }
.nav-user span { padding-right: 10px; }
.nav-admin-link { background: linear-gradient(135deg, #ef4444, #b91c1c) !important; color: #fff !important; box-shadow: 0 6px 18px rgba(239, 68, 68, 0.35); }
.nav-admin-link i { color: #fff !important; }
.nav-admin-link:hover { filter: brightness(1.08); }
.nav-admin-badge { display: inline-block; margin-right: 8px; padding: 2px 8px; border-radius: 999px; background: #dc2626; color: #fff; font-size: 0.65rem; font-weight: 700; letter-spacing: 0.04em; }
.nav-admin-item { border-radius: 10px !important; padding: 10px 12px !important; font-weight: 600; color: #b91c1c !important; }
.nav-admin-item i { color: #dc2626 !important; }
.nav-toggle { display: none; background: transparent; border: none; font-size: 1.3rem; cursor: pointer; }

@media (max-width: 992px) {
    .nav-links { position: fixed; top: 76px; left: 16px; right: 16px; flex-direction: column; align-items: stretch; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px); border: 1px solid var(--line); border-radius: var(--r-lg); padding: 12px; box-shadow: var(--shadow-lg); transform: translateY(-12px); opacity: 0; pointer-events: none; transition: all 0.3s var(--ease); z-index: 999; }
    .nav-links.open { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .nav-link-item { justify-content: flex-start; padding: 12px 18px; }
    .nav-toggle { display: block; }
    .nav-actions .nav-btn-ghost { display: none; }
}

/* Hero & Floating Logo */
.hero { padding: 30px 0 10px; text-align: center; position: relative; z-index: 2; }

@keyframes floatLogo {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
    100% { transform: translateY(0px); }
}

.hero-logo { 
    max-width: 100%; 
    width: 320px; 
    margin-bottom: 20px; 
    filter: drop-shadow(0 16px 32px rgba(var(--main-rgb), 0.25)); 
    animation: floatLogo 4s ease-in-out infinite !important;
}
.hero-sub { font-size: 1rem; color: var(--text-soft); max-width: 600px; margin: 0 auto 24px; }

/* Stats */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 30px; }
.bento-card {
    background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.9);
    border-radius: var(--r-lg); padding: 24px; box-shadow: var(--shadow-sm); transition: all 0.4s var(--ease);
    display: flex; flex-direction: column; justify-content: space-between; min-height: 140px;
}
.bento-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: var(--main-30); background: #fff; }
.bento-icon { width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, var(--main), var(--sub)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.3rem; margin-bottom: 16px; box-shadow: 0 8px 20px rgba(var(--main-rgb), 0.35); }
.bento-label { font-size: 0.78rem; color: var(--text-mute); font-weight: 500; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px; }
.bento-value { font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 700; color: var(--text); line-height: 1.1; }
.bento-value small { font-size: 0.85rem; color: var(--text-mute); font-weight: 400; margin-left: 4px; }

/* Info Panel */
.info-panel { background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.9); border-radius: var(--r-xl); padding: 24px; box-shadow: var(--shadow-md); margin-bottom: 30px; }
.announce-pill { display: flex; align-items: center; gap: 14px; padding: 12px 16px; background: linear-gradient(135deg, var(--main-10), var(--main-05)); border: 1px solid var(--main-20); border-radius: var(--r-full); }
.announce-icon { width: 38px; height: 38px; background: linear-gradient(135deg, var(--main), var(--sub)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; flex-shrink: 0; }
.announce-marquee { flex: 1; overflow: hidden; font-size: 0.9rem; color: var(--text-soft); font-weight: 500; }

/* Section */
.section-head { display: flex; justify-content: space-between; align-items: flex-end; margin: 40px 0 20px; gap: 20px; flex-wrap: wrap; }
.section-title { font-family: 'Space Grotesk', 'Kanit', sans-serif; font-size: 1.8rem; font-weight: 700; margin: 0; letter-spacing: -0.02em; }
.section-desc { font-size: 0.88rem; color: var(--text-mute); margin: 4px 0 0; }

/* Product Card */
.card-item { background: #fff; border-radius: var(--r-lg); overflow: hidden; border: 1px solid var(--line); transition: all 0.3s var(--ease); height: 100%; display: flex; flex-direction: column; text-decoration: none; }
.card-item:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); border-color: var(--main-30); }
.card-img { width: 100%; aspect-ratio: 1/1; object-fit: cover; transition: transform 0.5s var(--ease); }
.card-item:hover .card-img { transform: scale(1.05); }
.card-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
.card-title { font-size: 0.95rem; font-weight: 600; color: var(--text); margin-bottom: 8px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.7em; }
.card-price { font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--main); margin-top: auto; }

/* Footer */
.site-footer { margin-top: 60px; background: linear-gradient(180deg, #0b0d13 0%, #050609 100%); border-radius: 40px 40px 0 0; position: relative; overflow: hidden; color: #fff; padding-top: 10px; }
.footer-ticker { background: linear-gradient(90deg, var(--main), var(--sub)); padding: 12px 0; overflow: hidden; }
.footer-ticker-track { display: flex; gap: 60px; animation: ticker 30s linear infinite; white-space: nowrap; width: max-content; }
@keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }
.footer-ticker-item { font-size: 0.75rem; font-weight: 700; color: #fff; text-transform: uppercase; }
.footer-body { max-width: 1180px; margin: 0 auto; padding: 48px 32px 32px; text-align: center; }
.footer-logo { width: 72px; height: 72px; border-radius: 18px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; padding: 10px; }
.footer-logo img { width: 100%; height: 100%; object-fit: contain; }
.footer-name { font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: #fff; margin-bottom: 8px; }
.footer-desc { font-size: 0.85rem; color: #8892a6; margin-bottom: 24px; }
.footer-copy { font-size: 0.8rem; color: #6b7688; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 24px; margin-top: 24px; }

@media (max-width: 992px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 768px) { .hero-logo { width: 220px; } .bento-card { padding: 16px; } .bento-value { font-size: 1.4rem; } .section-head { flex-direction: column; align-items: flex-start; } }
</style>
    <link rel="stylesheet" href="services/styles/premium.css">
</head>
<body>

<!-- ====== NAVBAR ====== -->
<div class="nav-wrap" id="navWrap">
    <div class="container-fluid px-2" style="max-width:1180px;">
        <nav class="nav-inner">
            <a href="home.php"><img class="nav-logo" src="<?= htmlspecialchars($siteLogo) ?>" alt="<?= htmlspecialchars($siteName) ?>"></a>

            <ul class="nav-links" id="navLinks">
                <li><a class="nav-link-item active" href="home.php"><i class="fa-duotone fa-house"></i>หน้าหลัก</a></li>
                <li><a class="nav-link-item" href="shop.php"><i class="fa-duotone fa-store"></i>ร้านค้า</a></li>
                <li><a class="nav-link-item" href="random_wheel.php"><i class="fa-duotone fa-dice"></i>มินิเกม</a></li>
                <li><a class="nav-link-item" href="app.php"><i class="fa-duotone fa-crown"></i>แอพพรีเมี่ยม</a></li>
                <li><a class="nav-link-item" href="angpao.php"><i class="fa-duotone fa-wallet"></i>เติมเงิน</a></li>
                <li><a class="nav-link-item" href="contact.php"><i class="fa-duotone fa-headset"></i>ติดต่อ</a></li>
                <?php if ($isAdmin): ?>
                <li><a class="nav-link-item nav-admin-link" href="admin.php"><i class="fa-duotone fa-user-shield"></i>หลังบ้านแอดมิน</a></li>
                <?php endif; ?>
            </ul>

            <div class="nav-actions">
                <?php if (isset($_SESSION['user_id']) && $currentUser): ?>
                <div class="dropdown">
                    <a class="nav-user dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <?php if ($userAvatar): ?>
                        <img src="<?= htmlspecialchars($userAvatar) ?>" alt="me">
                        <?php else: ?>
                        <div class="avatar-icon"><i class="fa-solid fa-user"></i></div>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                        <?php if ($isAdmin): ?><span class="nav-admin-badge">ADMIN</span><?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="border-radius: 16px; padding: 8px; min-width: 200px; border: 1px solid var(--line);">
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="profile.php"><i class="fa-duotone fa-user me-2" style="color: var(--main)"></i>โปรไฟล์</a></li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="history.php"><i class="fa-duotone fa-clock-rotate-left me-2" style="color: var(--main)"></i>ประวัติการสั่งซื้อ</a></li>
                        <?php if ($isAdmin): ?>
                        <li><a class="dropdown-item nav-admin-item" href="admin.php"><i class="fa-duotone fa-gauge-high me-2"></i>แผงควบคุมแอดมิน</a></li>
                        <li><a class="dropdown-item nav-admin-item" href="admin.php?tab=media"><i class="fa-duotone fa-palette me-2"></i>พื้นหลัง &amp; เพลง</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; color: #dc2626; font-weight: 500;" href="logout.php"><i class="fa-duotone fa-sign-out me-2"></i>ออกจากระบบ</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a  href="login.php" class="nav-btn-ghost"><i class="fa-duotone fa-sign-in"></i>เข้าสู่ระบบ</a>
                <a  href="register.php" class="nav-btn-primary"><i class="fa-duotone fa-user-plus"></i>สมัครสมาชิก</a>
                <?php endif; ?>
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
<div class="container" style="max-width:1180px; padding-bottom: 60px;">

    <!-- Hero + โลโก้ลอย -->
    <div class="hero">
        <img src="<?= htmlspecialchars($siteLogo) ?>" alt="Logo" class="hero-logo">
        <p class="hero-sub"></p>
    </div>

    <?php if(!empty($banners)): ?>
    <div id="heroCarousel" class="carousel slide banner-slide" data-bs-ride="carousel" style="border-radius:34px; overflow:hidden; box-shadow:var(--shadow-lg); margin-bottom:30px;">
        <div class="carousel-inner">
            <?php foreach($banners as $bi => $burl): ?>
            <div class="carousel-item <?= $bi === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars($burl) ?>" alt="Banner" style="width:100%;" onerror="this.style.display='none'">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="bento-card">
            <div class="bento-icon"><i class="fa-duotone fa-user"></i></div>
            <div><div class="bento-label">สมาชิก</div><div class="bento-value"><?= number_format($user_count) ?><small>คน</small></div></div>
        </div>
        <div class="bento-card">
            <div class="bento-icon"><i class="fa-duotone fa-coins"></i></div>
            <div><div class="bento-label">ยอดเงินคงเหลือ</div><div class="bento-value"><?= number_format($userBalance) ?><small>บาท</small></div></div>
        </div>
        <div class="bento-card">
            <div class="bento-icon"><i class="fa-duotone fa-box-taped"></i></div>
            <div><div class="bento-label">พร้อมจำหน่าย</div><div class="bento-value"><?= number_format($product_count) ?><small>ชิ้น</small></div></div>
        </div>
        <div class="bento-card">
            <div class="bento-icon"><i class="fa-duotone fa-box-open"></i></div>
            <div><div class="bento-label">จำหน่ายแล้ว</div><div class="bento-value"><?= count($orders_all) ?><small>ครั้ง</small></div></div>
        </div>
    </div>

    <!-- Announcement -->
    <div class="info-panel">
        <div class="announce-pill">
            <div class="announce-icon"><i class="fa-duotone fa-bullhorn"></i></div>
            <div class="announce-marquee"><marquee><?= htmlspecialchars($announcement) ?></marquee></div>
        </div>
    </div>

    <!-- 🌟 สินค้าแนะนำ (เพิ่มกลับมาแล้ว) 🌟 -->
    <?php if (!empty($recomProducts)): ?>
    <div class="section-head">
        <div>
            <h2 class="section-title">สินค้าแนะนำ</h2>
            <p class="section-desc">คัดสรรมาเพื่อคุณโดยเฉพาะ</p>
        </div>
        <a href="shop.php" style="display:inline-flex; align-items:center; gap:8px; padding:10px 20px; background:var(--main); color:#fff !important; border-radius:999px; font-size:0.85rem; font-weight:600; text-decoration:none; transition:0.3s;">ดูทั้งหมด <i class="fa-duotone fa-arrow-right"></i></a>
    </div>
    <div class="row g-3 mb-4">
        <?php foreach ($recomProducts as $rp): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="product.php?id=<?= (int)$rp['id'] ?>" class="card-item">
                <img src="<?= htmlspecialchars($rp['image_url'] ?? '') ?>" class="card-img" alt="<?= htmlspecialchars($rp['name']) ?>" onerror="this.src='<?= $siteLogo ?>';">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($rp['name']) ?></h5>
                    <div class="card-price">฿<?= number_format((float)($rp['price'] ?? 0), 2) ?></div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- สินค้าทั้งหมด -->
    <div class="section-head">
        <div>
            <h2 class="section-title">สินค้าทั้งหมด</h2>
            <p class="section-desc">เลือกช้อปสินค้าคุณภาพได้แล้ววันนี้</p>
        </div>
        <a href="shop.php" style="display:inline-flex; align-items:center; gap:8px; padding:10px 20px; background:var(--text); color:#fff !important; border-radius:999px; font-size:0.85rem; font-weight:600; text-decoration:none; transition:0.3s;">ดูทั้งหมด <i class="fa-duotone fa-arrow-right"></i></a>
    </div>
    
    <div class="row g-3">
        <?php $featured = array_slice((array)$products, 0, 8); foreach ($featured as $fp): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="product.php?id=<?= $fp['id'] ?>" class="card-item">
                <img src="<?= htmlspecialchars($fp['image_url']) ?>" class="card-img" alt="<?= htmlspecialchars($fp['name']) ?>" onerror="this.src='<?= $siteLogo ?>';">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($fp['name']) ?></h5>
                    <div class="card-price">฿<?= number_format($fp['price']) ?></div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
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
        <a href="home.php" class="footer-logo"><img src="<?= $siteLogo ?>" alt="logo"></a>
        <div class="footer-name"><?= $siteName ?></div>
        <p class="footer-desc">ร้านค้าออนไลน์คุณภาพ บริการรวดเร็ว ปลอดภัย มั่นใจได้ทุกการสั่งซื้อ</p>
        <div class="footer-copy">&copy; <?= date('Y') ?> &mdash; <?= $siteName ?>. All rights reserved.</div>
    </div>
</footer>

<!-- ====== INCLUDE AUTH MODAL ====== -->


<!-- BGM -->
<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>