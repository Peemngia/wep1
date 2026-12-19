<?php
session_start();
require_once 'db.php';

$products   = json_read('products.json');
$categories = json_read('categories.json');

$product_id = intval($_GET['id'] ?? 0);
$product = null;
foreach ($products as $p) {
    if ($p['id'] === $product_id) { $product = $p; break; }
}

if (!$product) {
    header('Location: shop.php');
    exit;
}

$cat_name = '';
$cat_icon = 'fa-tag';
foreach ($categories as $c) {
    if ($c['id'] === $product['category_id']) {
        $cat_name = $c['name'];
        $cat_icon = $c['icon'];
        break;
    }
}

$related = array_filter($products, fn($p) => $p['category_id'] === $product['category_id'] && $p['id'] !== $product['id']);
$related = array_slice(array_values($related), 0, 4);
require_once __DIR__ . '/_settings.php';

$userBalance = 0;
if (isset($_SESSION['user_id'])) {
    $users = json_read('users.json');
    foreach ($users as $u) {
        if ($u['id'] == $_SESSION['user_id']) {
            $userBalance = isset($u['balance']) ? floatval($u['balance']) : 0;
            break;
        }
    }
}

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
    <title><?= $siteName ?> - <?= htmlspecialchars($product['name']) ?></title>
    <meta property="og:title" content="<?= htmlspecialchars($product['name']) ?> - <?= $siteName ?>">
    <meta property="og:image" content="<?= htmlspecialchars($product['image_url']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($product['description']) ?>">
    <link rel="shortcut icon" href="<?= $siteLogo ?>" type="image/png">

    <!-- Core CSS & JS -->
    <link rel="stylesheet" href="services/styles/styles.css">
    <link rel="stylesheet" href="services/styles/theme.css">
    <link rel="stylesheet" href="services/styles/responsive.css">
    <link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet">
    <script src="services/vendor/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="services/vendor/jquery/jquery.min.js"></script>
    <link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
    <script src="services/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    
    <!-- Fonts -->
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

    --main-05: rgba(var(--main-rgb), 0.05);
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
    -webkit-font-smoothing: antialiased;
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

/* ============================================
   NAVBAR
   ============================================ */
.nav-wrap { position: sticky; top: 0; z-index: 1000; padding: 16px 0; transition: padding 0.35s var(--ease); }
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
.nav-btn-ghost {
    display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: var(--r-full);
    font-size: 0.85rem; font-weight: 600; color: var(--text) !important; text-decoration: none;
    transition: all 0.25s var(--ease); background: rgba(255,255,255,0.6); border: 1px solid var(--line-strong); cursor: pointer;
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
.nav-toggle { display: none; background: transparent; border: none; font-size: 1.3rem; cursor: pointer; }

@media (max-width: 992px) {
    .nav-links { position: fixed; top: 76px; left: 16px; right: 16px; flex-direction: column; align-items: stretch; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px); border: 1px solid var(--line); border-radius: var(--r-lg); padding: 12px; box-shadow: var(--shadow-lg); transform: translateY(-12px); opacity: 0; pointer-events: none; transition: all 0.3s var(--ease); z-index: 999; }
    .nav-links.open { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .nav-link-item { justify-content: flex-start; padding: 12px 18px; }
    .nav-toggle { display: block; }
    .nav-actions .nav-btn-ghost { display: none; }
}

/* ============================================
   PRODUCT DETAIL STYLES
   ============================================ */
.product-detail-wrap { max-width: 1180px; margin: 30px auto; padding: 0 16px 60px; }

/* Breadcrumb */
.breadcrumb-custom {
    display: flex; align-items: center; gap: 8px; font-size: 0.88rem; color: var(--text-mute);
    margin-bottom: 24px; flex-wrap: wrap;
}
.breadcrumb-custom a { color: var(--text-soft); text-decoration: none; transition: 0.2s; }
.breadcrumb-custom a:hover { color: var(--main); }
.breadcrumb-custom i { font-size: 0.85rem; }

/* Image Box */
.product-image-box {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(24px);
    border: 1px solid #fff;
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    display: flex; align-items: center; justify-content: center;
    aspect-ratio: 1/1;
    padding: 20px;
    transition: transform 0.4s var(--ease);
}
.product-image-box:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
.product-image-box img {
    width: 100%; height: 100%; object-fit: contain; border-radius: var(--r-lg);
    transition: transform 0.4s var(--ease);
}
.product-image-box:hover img { transform: scale(1.05); }

/* Info Box */
.product-info-box {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(24px) saturate(180%);
    border: 1px solid #fff;
    border-radius: var(--r-xl);
    padding: 36px;
    box-shadow: var(--shadow-lg);
    height: 100%;
    display: flex; flex-direction: column;
}

.category-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--main-10); border: 1px solid var(--main-30); color: var(--main);
    border-radius: var(--r-full); padding: 6px 16px; font-size: 0.85rem; font-weight: 600;
    margin-bottom: 20px; width: fit-content; text-decoration: none; transition: 0.2s;
}
.category-badge:hover { background: var(--main-20); color: var(--main); }

.product-title {
    font-family: 'Space Grotesk', 'Kanit', sans-serif;
    font-size: 2.2rem; font-weight: 800; color: var(--text); margin-bottom: 12px; line-height: 1.2; letter-spacing: -0.02em;
}

.product-price-tag {
    font-family: 'Space Grotesk', sans-serif; font-size: 2.8rem; font-weight: 800;
    background: linear-gradient(135deg, var(--main), var(--sub));
    -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
    margin-bottom: 16px; line-height: 1;
}
.product-price-tag small { font-size: 1.1rem; -webkit-text-fill-color: var(--text-mute); font-weight: 500; margin-left: 6px; }

.product-stock-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--main-10); border: 1px solid var(--main-30); color: var(--main);
    border-radius: var(--r-full); padding: 6px 16px; font-size: 0.88rem; font-weight: 600; margin-bottom: 24px;
}
.product-stock-badge.out { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

.product-desc-box {
    background: #f8fafc; border: 1px dashed var(--line-strong);
    border-radius: var(--r-lg); padding: 20px 24px; margin-bottom: 24px;
    line-height: 1.7; font-size: 0.95rem; color: var(--text-soft);
}

/* Info List */
.info-list { margin-bottom: 24px; }
.info-row { display: flex; align-items: center; gap: 12px; padding: 14px 0; border-bottom: 1px solid var(--line); }
.info-row:last-child { border-bottom: none; }
.info-row i { color: var(--main); font-size: 1.2rem; width: 24px; text-align: center; }
.info-label { font-size: 0.8rem; color: var(--text-mute); margin-bottom: 2px; }
.info-value { font-weight: 600; color: var(--text); font-size: 0.95rem; }

/* Buttons */
.btn-buy-main {
    width: 100%; border-radius: var(--r-full); background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff !important; border: none; padding: 16px 0; font-weight: 700; font-size: 1.1rem;
    box-shadow: 0 8px 24px -6px var(--main-50); transition: all 0.3s var(--ease);
    display: flex; align-items: center; justify-content: center; gap: 10px; cursor: pointer; margin-top: auto;
}
.btn-buy-main:hover:not(:disabled) { transform: translateY(-3px); box-shadow: 0 12px 32px -6px var(--main-50); }
.btn-buy-main:disabled { background: #cbd5e1; color: #64748b !important; box-shadow: none; cursor: not-allowed; }
.btn-buy-main i { color: #fff !important; font-size: 1.2rem; }

.btn-view-cat {
    width: 100%; border-radius: var(--r-full); background: #fff; color: var(--text) !important;
    border: 1px solid var(--line-strong); padding: 14px 0; font-weight: 600; font-size: 0.95rem;
    transition: all 0.3s var(--ease); display: flex; align-items: center; justify-content: center; gap: 8px;
    text-decoration: none; margin-top: 12px;
}
.btn-view-cat:hover { border-color: var(--main-30); background: var(--main-05); color: var(--main) !important; }
.btn-view-cat i { color: var(--main) !important; }

/* ============================================
   RELATED PRODUCTS
   ============================================ */
.divider { border: none; border-top: 2px dashed var(--line-strong); margin: 56px 0 40px; }
.related-title {
    font-family: 'Space Grotesk', 'Kanit', sans-serif; font-size: 1.6rem; font-weight: 800;
    color: var(--text); margin-bottom: 24px; display: flex; align-items: center; gap: 10px;
}
.related-title i { color: var(--main); }

.card-item {
    background: #fff; border-radius: var(--r-lg); overflow: hidden; border: 1px solid var(--line);
    transition: all 0.3s var(--ease); height: 100%; display: flex; flex-direction: column; text-decoration: none;
}
.card-item:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); border-color: var(--main-30); }
.card-img { width: 100%; aspect-ratio: 1/1; object-fit: cover; transition: transform 0.5s var(--ease); }
.card-item:hover .card-img { transform: scale(1.05); }
.card-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
.card-title {
    font-size: 0.95rem; font-weight: 600; color: var(--text); margin-bottom: 8px; line-height: 1.4;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.7em;
}
.card-price { font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--main); margin-top: auto; }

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
    .product-title { font-size: 1.6rem; }
    .product-price-tag { font-size: 2rem; }
    .product-info-box { padding: 24px; }
    .product-image-box { aspect-ratio: 4/3; }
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
                <li><a class="nav-link-item active" href="shop.php"><i class="fa-duotone fa-store"></i>ร้านค้า</a></li>
                <li><a class="nav-link-item" href="random_wheel.php"><i class="fa-duotone fa-dice"></i>มินิเกม</a></li>
                <li><a class="nav-link-item" href="app.php"><i class="fa-duotone fa-crown"></i>แอพพรีเมี่ยม</a></li>
                <li><a class="nav-link-item" href="angpao.php"><i class="fa-duotone fa-wallet"></i>เติมเงิน</a></li>
                <li><a class="nav-link-item" href="contact.php"><i class="fa-duotone fa-headset"></i>ติดต่อ</a></li>
            </ul>

            <div class="nav-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                <div class="dropdown">
                    <a class="nav-user dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <div class="avatar-icon"><i class="fa-solid fa-user"></i></div>
                        <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="border-radius: 16px; padding: 8px; min-width: 200px; border: 1px solid var(--line);">
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="profile.php"><i class="fa-duotone fa-user me-2" style="color: var(--main)"></i>โปรไฟล์</a></li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="history.php"><i class="fa-duotone fa-clock-rotate-left me-2" style="color: var(--main)"></i>ประวัติการสั่งซื้อ</a></li>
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
<div class="product-detail-wrap">
    
    <!-- Breadcrumb -->
    <div class="breadcrumb-custom" data-aos="fade-right">
        <a href="home.php"><i class="fa-duotone fa-house"></i> หน้าหลัก</a>
        <i class="fa-duotone fa-chevron-right" style="font-size:0.7rem; opacity:0.5;"></i>
        <a href="shop.php">ร้านค้า</a>
        <i class="fa-duotone fa-chevron-right" style="font-size:0.7rem; opacity:0.5;"></i>
        <a href="category.php?id=<?= $product['category_id'] ?>"><?= htmlspecialchars($cat_name) ?></a>
        <i class="fa-duotone fa-chevron-right" style="font-size:0.7rem; opacity:0.5;"></i>
        <span style="color:var(--text); font-weight:500;"><?= htmlspecialchars($product['name']) ?></span>
    </div>

    <div class="row g-4" data-aos="fade-up">
        <!-- Image Column -->
        <div class="col-12 col-lg-5">
            <div class="product-image-box">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     onerror="this.onerror=null;this.src='<?= $siteLogo ?>';">
            </div>
        </div>

        <!-- Info Column -->
        <div class="col-12 col-lg-7">
            <div class="product-info-box">
                <a href="category.php?id=<?= $product['category_id'] ?>" class="category-badge">
                    <i class="fa-duotone <?= htmlspecialchars($cat_icon) ?>"></i>
                    <?= htmlspecialchars($cat_name) ?>
                </a>

                <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>

                <div class="product-price-tag">
                    ฿<?= number_format($product['price']) ?> <small>บาท</small>
                </div>

                <div>
                    <div class="product-stock-badge <?= $product['stock'] <= 0 ? 'out' : '' ?>">
                        <i class="fa-duotone <?= $product['stock'] > 0 ? 'fa-circle-check' : 'fa-circle-xmark' ?>"></i>
                        <?= $product['stock'] > 0 ? 'พร้อมจำหน่าย ' . $product['stock'] . ' ชิ้น' : 'สินค้าหมดชั่วคราว' ?>
                    </div>
                </div>

                <div class="product-desc-box">
                    <div style="font-size:0.75rem;opacity:0.5;margin-bottom:8px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;">รายละเอียดสินค้า</div>
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </div>

                <div class="info-list">
                    <div class="info-row">
                        <i class="fa-duotone fa-tag"></i>
                        <div>
                            <div class="info-label">หมวดหมู่สินค้า</div>
                            <div class="info-value"><?= htmlspecialchars($cat_name) ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <i class="fa-duotone fa-box"></i>
                        <div>
                            <div class="info-label">สินค้าคงเหลือ</div>
                            <div class="info-value"><?= $product['stock'] ?> ชิ้น</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <i class="fa-duotone fa-shield-check"></i>
                        <div>
                            <div class="info-label">การรับประกัน</div>
                            <div class="info-value">ปลอดภัย มั่นใจได้ 100%</div>
                        </div>
                    </div>
                </div>

                <?php if ($product['stock'] > 0): ?>
                <button class="btn-buy-main" id="buy-btn" onclick="buyNow()">
                    <i class="fa-duotone fa-cart-shopping"></i> สั่งซื้อเลย — ฿<?= number_format($product['price']) ?>
                </button>
                <?php else: ?>
                <button class="btn-buy-main" disabled>
                    <i class="fa-duotone fa-circle-xmark"></i> สินค้าหมดแล้ว
                </button>
                <?php endif; ?>

                <?php
                $wishOn = false;
                if (isset($_SESSION['user_id'])) {
                    foreach (json_read('wishlist.json') as $w) {
                        if ((int)$w['user_id'] === (int)$_SESSION['user_id'] && (int)$w['product_id'] === (int)$product['id']) { $wishOn = true; break; }
                    }
                }
                $wishMsg = ['added' => 'เพิ่มในรายการโปรดแล้ว', 'removed' => 'นำออกจากรายการโปรดแล้ว'][$_GET['wish'] ?? ''] ?? '';
                ?>
                <form method="post" action="services/wishlist.php" class="wish-form">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input type="hidden" name="back" value="product.php?id=<?= (int)$product['id'] ?>">
                    <button type="submit" class="wish-btn <?= $wishOn ? 'on' : '' ?>" aria-pressed="<?= $wishOn ? 'true' : 'false' ?>">
                        <i class="fa-<?= $wishOn ? 'solid' : 'regular' ?> fa-heart"></i>
                        <?= $wishOn ? 'อยู่ในรายการโปรด' : 'เพิ่มในรายการโปรด' ?>
                    </button>
                    <?php if ($wishMsg): ?><span class="wish-msg"><?= htmlspecialchars($wishMsg) ?></span><?php endif; ?>
                </form>
                <?php if (!isset($_SESSION['user_id'])): ?><small class="wish-msg">เข้าสู่ระบบก่อนเพื่อบันทึกรายการโปรด</small><?php endif; ?>

                <a href="category.php?id=<?= $product['category_id'] ?>" class="btn-view-cat">
                    <i class="fa-duotone <?= htmlspecialchars($cat_icon) ?>"></i> ดูสินค้าในหมวดนี้ทั้งหมด
                </a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
<?php
// ---- รีวิวสินค้า ----
$reviewsAll = array_values(array_filter(json_read('reviews.json'), fn($r) => (int)$r['product_id'] === (int)$product['id']));
usort($reviewsAll, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
$rvCount = count($reviewsAll);
$rvAvg = $rvCount ? array_sum(array_column($reviewsAll, 'rating')) / $rvCount : 0;
$rvMine = null; $rvCanReview = false;
if (isset($_SESSION['user_id'])) {
    $myId = (int)$_SESSION['user_id'];
    foreach ($reviewsAll as $r) if ((int)$r['user_id'] === $myId) $rvMine = $r;
    foreach (json_read('orders.json') as $o) {
        if ((int)$o['user_id'] === $myId && (int)$o['product_id'] === (int)$product['id']) { $rvCanReview = true; break; }
    }
}
$rvMsgs = ['ok' => 'ขอบคุณสำหรับรีวิวครับ', 'nobuy' => 'เฉพาะผู้ที่ซื้อสินค้านี้แล้วจึงรีวิวได้', 'bad' => 'ข้อมูลไม่ถูกต้อง', 'login' => 'กรุณาเข้าสู่ระบบก่อนรีวิว'];
$rvFlash = $rvMsgs[$_GET['review'] ?? ''] ?? '';
?>
<section id="reviews" class="rv-wrap reveal">
    <div class="rv-head">
        <h3><i class="fa-solid fa-star"></i> รีวิวจากลูกค้า</h3>
        <?php if ($rvCount): ?>
        <div class="rv-summary">
            <span class="rv-avg"><?= number_format($rvAvg, 1) ?></span>
            <span class="rv-stars-lg"><?= str_repeat('★', (int)round($rvAvg)) ?><span class="rv-off"><?= str_repeat('★', 5 - (int)round($rvAvg)) ?></span></span>
            <small>(<?= $rvCount ?> รีวิว)</small>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($rvFlash): ?>
        <div class="rv-flash"><?= htmlspecialchars($rvFlash) ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id']) && $rvCanReview): ?>
    <form class="rv-form" method="post" action="services/review.php">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <div class="rv-pick" role="radiogroup" aria-label="ให้คะแนน">
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="rv<?= $i ?>" name="rating" value="<?= $i ?>" <?= ($rvMine && (int)$rvMine['rating'] === $i) ? 'checked' : '' ?> required>
                <label for="rv<?= $i ?>" title="<?= $i ?> ดาว">★</label>
            <?php endfor; ?>
        </div>
        <textarea name="comment" maxlength="500" rows="3" class="form-control" placeholder="เล่าประสบการณ์การใช้สินค้า (ไม่บังคับ)"><?= htmlspecialchars($rvMine['comment'] ?? '') ?></textarea>
        <button class="btn btn-primary mt-2" type="submit"><?= $rvMine ? 'แก้ไขรีวิว' : 'ส่งรีวิว' ?></button>
    </form>
    <?php elseif (!isset($_SESSION['user_id'])): ?>
        <p class="rv-note"><a  href="login.php">เข้าสู่ระบบ</a> เพื่อรีวิวสินค้า</p>
    <?php else: ?>
        <p class="rv-note">รีวิวได้เฉพาะลูกค้าที่ซื้อสินค้านี้แล้ว</p>
    <?php endif; ?>

    <?php if (!$rvCount): ?>
        <p class="rv-note">ยังไม่มีรีวิวสำหรับสินค้านี้</p>
    <?php else: ?>
    <div class="rv-list">
        <?php foreach ($reviewsAll as $r): ?>
        <article class="rv-item">
            <div class="rv-top">
                <strong><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($r['username']) ?></strong>
                <span class="rv-stars"><?= str_repeat('★', (int)$r['rating']) ?><span class="rv-off"><?= str_repeat('★', 5 - (int)$r['rating']) ?></span></span>
            </div>
            <?php if (!empty($r['comment'])): ?><p><?= nl2br(htmlspecialchars($r['comment'])) ?></p><?php endif; ?>
            <small><?= htmlspecialchars(substr($r['created_at'], 0, 16)) ?></small>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

    <?php if (!empty($related)): ?>
    <hr class="divider">
    <div class="related-title" data-aos="fade-up">
        <i class="fa-duotone fa-sparkles"></i> สินค้าในหมวดเดียวกัน
    </div>
    <div class="row g-3">
        <?php foreach ($related as $r): ?>
        <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in">
            <a href="product.php?id=<?= $r['id'] ?>" class="card-item">
                <img src="<?= htmlspecialchars($r['image_url']) ?>" class="card-img" alt="<?= htmlspecialchars($r['name']) ?>" onerror="this.src='<?= $siteLogo ?>';">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($r['name']) ?></h5>
                    <div class="card-price">฿<?= number_format($r['price']) ?></div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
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

<!-- ====== JAVASCRIPT LOGIC ====== -->
<script>
AOS.init({ once: true, duration: 800 });

function buyNow() {
    var name    = '<?= htmlspecialchars(addslashes($product['name'])) ?>';
    var price   = <?= $product['price'] ?>;
    var id      = <?= $product['id'] ?>;
    var balance = <?= $userBalance ?>;
    var canBuy  = balance >= price;

    <?php if (!isset($_SESSION['user_id'])): ?>
    Swal.fire({
        icon: 'warning',
        title: 'กรุณาเข้าสู่ระบบ',
        text: 'คุณต้องเข้าสู่ระบบก่อนซื้อสินค้า',
        confirmButtonText: 'เข้าสู่ระบบ',
        confirmButtonColor: 'var(--main)',
        showCancelButton: true,
        cancelButtonText: 'ยกเลิก'
    }).then(r => { if (r.isConfirmed) window.location.href="login.php"; });
    return;
    <?php endif; ?>

    var balanceColor = canBuy ? '#059669' : '#dc2626';
    var balanceNote  = canBuy
        ? `<span style="color:#059669;font-size:0.85em;font-weight:700;">✓ เงินเพียงพอ</span>`
        : `<span style="color:#dc2626;font-size:0.85em;font-weight:700;">✗ เงินไม่พอ — <a href="angpao.php" style="color:var(--main);">เติมเงิน</a></span>`;

    Swal.fire({
        title: 'ยืนยันการสั่งซื้อ?',
        html: `<div style="text-align:left;color:#0e1116;font-family:'Kanit',sans-serif;">
            <div style="margin-bottom:8px; font-size:1rem;"><b>สินค้า:</b> ${name}</div>
            <div style="margin-bottom:8px; font-size:1rem;"><b>จำนวน:</b> 1 ชิ้น</div>
            <hr style="margin:12px 0; border-color:#e2e8f0;">
            <div style="margin-bottom:8px; font-size:1rem;"><b>ราคาสุทธิ:</b> <span style="color:var(--main);font-size:1.3em;font-weight:800;">฿${price.toLocaleString()}</span></div>
            <div style="font-size:0.9em;color:#525b6b; background:#f8fafc; padding:10px; border-radius:8px;"><b>ยอดเงินของคุณ:</b> <span style="color:${balanceColor};font-weight:700;">฿${balance.toLocaleString('th', {minimumFractionDigits:2})}</span> ${balanceNote}</div>
        </div>`,
        icon: canBuy ? 'question' : 'warning',
        showCancelButton: true,
        confirmButtonColor: canBuy ? 'var(--main)' : '#888',
        cancelButtonColor: '#d33',
        confirmButtonText: canBuy ? '<i class="fa fa-cart-shopping"></i> ซื้อเลย' : 'เติมเงินก่อน',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            if (!canBuy) { window.location.href = 'angpao.php'; return; }

            const btn = document.getElementById('buy-btn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>กำลังดำเนินการ...';

            const fd = new FormData();
            fd.append('id', id);
            fd.append('count', 1);

            fetch('services/buybox.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (res.salt === 'prize') {
                        let contentHtml = '';
                        if (res.content && res.content.trim() !== '') {
                            const lines = res.content.split('\n').map(l => `<div style="margin-bottom:6px; border-bottom:1px dashed #e2e8f0; padding-bottom:6px;">${l}</div>`).join('');
                            contentHtml = `
                                <div style="margin:16px 0 12px;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;padding:16px;text-align:left;font-size:0.95rem;max-height:200px; overflow-y:auto;">
                                    ${lines}
                                </div>
                                <button onclick="navigator.clipboard.writeText(${JSON.stringify(res.content)}).then(()=>{ this.textContent='คัดลอกแล้ว ✓'; this.style.background='#10b981'; this.style.color='#fff'; this.style.borderColor='#10b981'; setTimeout(()=>{ this.innerHTML='<i class=\\'fa fa-copy\\'></i> คัดลอกทั้งหมด'; this.style.background=''; this.style.color=''; this.style.borderColor=''; },1500); })"
                                    style="width:100%;margin-top:4px;padding:10px 0;border:1.5px solid var(--main);background:var(--main-10);border-radius:10px;color:var(--main);font-weight:700;cursor:pointer;font-family:'Kanit',sans-serif;font-size:0.9rem;transition:all 0.2s;">
                                    <i class="fa fa-copy"></i> คัดลอกทั้งหมด
                                </button>`;
                        }
                        let t = 3;
                        Swal.fire({
                            icon: 'success',
                            title: 'สั่งซื้อสำเร็จ! 🎉',
                            html: `<div style="font-family:'Kanit',sans-serif;">
                                <div style="font-weight:600;font-size:1rem;margin-bottom:6px; color:#0e1116;">${res.message}</div>
                                <div style="font-size:0.85rem;color:#525b6b;margin-bottom:6px;">ยอดเงินคงเหลือ: ฿${parseFloat(res.new_balance).toLocaleString('th',{minimumFractionDigits:2})}</div>
                                ${contentHtml}
                                <div style="margin-top:16px;font-size:0.85rem;color:var(--main);font-weight:600;" id="st">กำลังไปหน้าประวัติ... (${t})</div>
                            </div>`,
                            showConfirmButton: true,
                            confirmButtonText: 'ไปหน้าประวัติ',
                            confirmButtonColor: 'var(--main)',
                            allowOutsideClick: false,
                            didOpen: () => {
                                const iv = setInterval(() => {
                                    t--;
                                    const el = document.getElementById('st');
                                    if (el) el.textContent = 'กำลังไปหน้าประวัติ... (' + t + ')';
                                    if (t <= 0) { clearInterval(iv); window.location.href = 'history.php'; }
                                }, 1000);
                            }
                        }).then(() => { window.location.href = 'history.php'; });
                    } else if (res.salt === 'nofund') {
                        let t = 3;
                        Swal.fire({
                            icon: 'error',
                            title: 'เงินไม่เพียงพอ!',
                            html: `<div style="font-family:'Kanit',sans-serif;">${res.message}<br><br><a href="angpao.php" style="color:var(--main);font-weight:700;font-size:1.1em;"><i class="fa fa-wallet"></i> เติมเงินเลย</a><br><small id="st" style="color:#888; display:block; margin-top:10px;">ปิดอัตโนมัติ (${t})</small></div>`,
                            showConfirmButton: true,
                            confirmButtonText: 'เติมเงิน',
                            confirmButtonColor: 'var(--main)',
                            didOpen: () => {
                                const iv = setInterval(() => {
                                    t--;
                                    const el = document.getElementById('st');
                                    if (el) el.textContent = 'ปิดอัตโนมัติ (' + t + ')';
                                    if (t <= 0) { clearInterval(iv); Swal.close(); }
                                }, 1000);
                            }
                        }).then(r => { if (r.isConfirmed) window.location.href = 'angpao.php'; });
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-duotone fa-cart-shopping"></i> สั่งซื้อเลย — ฿<?= number_format($product['price']) ?>';
                    } else if (res.salt === 'nologin') {
                        Swal.fire({ icon: 'warning', title: 'กรุณาเข้าสู่ระบบ', text: res.message, confirmButtonColor: 'var(--main)' })
                            .then(() => window.location.href="login.php");
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-duotone fa-cart-shopping"></i> สั่งซื้อเลย — ฿<?= number_format($product['price']) ?>';
                    } else {
                        Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message || 'เกิดข้อผิดพลาด', confirmButtonColor: 'var(--main)' });
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-duotone fa-cart-shopping"></i> สั่งซื้อเลย — ฿<?= number_format($product['price']) ?>';
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', confirmButtonColor: 'var(--main)' });
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-duotone fa-cart-shopping"></i> สั่งซื้อเลย — ฿<?= number_format($product['price']) ?>';
                });
        }
    });
}
</script>

<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>