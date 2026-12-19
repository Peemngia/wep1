<?php
session_start();
require_once 'db.php';

$categories = json_read('categories.json');
$products   = json_read('products.json');

$cat_id = intval($_GET['id'] ?? 0);
$current_cat = null;
foreach ($categories as $c) {
    if ($c['id'] === $cat_id) { $current_cat = $c; break; }
}

if (!$current_cat) {
    header('Location: shop.php');
    exit;
}

$cat_products = array_filter($products, fn($p) => $p['category_id'] === $cat_id);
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
    <title><?= htmlspecialchars($siteName) ?> - <?= htmlspecialchars($current_cat['name']) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($siteLogo) ?>" type="image/png">

    <!-- Core CSS & JS -->
    <link rel="stylesheet" href="services/styles/styles.css">
    <link rel="stylesheet" href="services/styles/theme.css">
    <link rel="stylesheet" href="services/styles/responsive.css">
    <link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet">
    <script src="services/vendor/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="services/vendor/jquery/jquery.min.js"></script>
    <link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
    <script src="services/vendor/sweetalert2/sweetalert2.all.min.js"></script>
    <link href="services/vendor/aos/aos.css" rel="stylesheet">
    <script src="services/vendor/aos/aos.js"></script>
    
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
   HERO & BREADCRUMB
   ============================================ */
.category-hero {
    text-align: center;
    padding: 60px 20px 40px;
    position: relative;
    z-index: 1;
}

/* กล่องรูปภาพ/ไอคอนหมวดหมู่ */
.category-image-wrap {
    width: 110px; 
    height: 110px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, var(--main-10), var(--main-20));
    border: 3px solid #fff;
    border-radius: 50%;
    display: flex; 
    align-items: center; 
    justify-content: center;
    box-shadow: 0 15px 35px -10px rgba(var(--main-rgb), 0.4);
    animation: floatIcon 4s ease-in-out infinite;
    overflow: hidden;
    padding: 4px;
}
@keyframes floatIcon { 
    0%, 100% { transform: translateY(0); } 
    50% { transform: translateY(-12px); } 
}

.category-image-wrap img {
    width: 100%; 
    height: 100%; 
    object-fit: cover; 
    border-radius: 50%;
    background: #fff;
}

.category-image-wrap i {
    font-size: 3rem; 
    color: var(--main);
}

.category-title {
    font-family: 'Space Grotesk', 'Kanit', sans-serif;
    font-size: 2.4rem; 
    font-weight: 800; 
    color: var(--text); 
    margin-bottom: 12px; 
    letter-spacing: -0.02em;
}
.category-desc {
    font-size: 1.05rem; 
    color: var(--text-soft); 
    max-width: 600px; 
    margin: 0 auto;
}

.breadcrumb-wrap {
    max-width: 1180px; margin: 0 auto; padding: 0 16px 20px;
    position: relative; z-index: 1;
}
.breadcrumb-custom {
    display: flex; align-items: center; gap: 8px; font-size: 0.88rem; color: var(--text-mute);
    flex-wrap: wrap; background: #fff; padding: 10px 20px; border-radius: var(--r-full);
    display: inline-flex; border: 1px solid var(--line); box-shadow: var(--shadow-sm);
}
.breadcrumb-custom a { color: var(--text-soft); text-decoration: none; transition: 0.2s; display: flex; align-items: center; gap: 4px;}
.breadcrumb-custom a:hover { color: var(--main); }
.breadcrumb-custom i { font-size: 0.75rem; opacity: 0.5; }

/* ============================================
   PRODUCTS GRID & CARDS
   ============================================ */
.product-section { max-width: 1180px; margin: 0 auto 60px; padding: 0 16px; position: relative; z-index: 1; }

.card-item {
    background: #fff; border-radius: var(--r-lg); overflow: hidden; border: 1px solid var(--line);
    transition: all 0.3s var(--ease); height: 100%; display: flex; flex-direction: column; text-decoration: none;
}
.card-item:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: var(--main-30); }

.product-thumb-wrap { position: relative; aspect-ratio: 1/1; overflow: hidden; background: var(--main-05); }
.card-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s var(--ease); display: block; }
.card-item:hover .card-img { transform: scale(1.05); }

.product-badge-stock {
    position: absolute; top: 12px; left: 12px;
    background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);
    color: var(--text); font-size: 0.72rem; font-weight: 600; padding: 5px 12px;
    border-radius: var(--r-full); box-shadow: 0 2px 8px rgba(0,0,0,0.08); z-index: 2;
}
.product-badge-stock.low { color: #dc2626; }
.soldout-overlay {
    position: absolute; inset: 0; background: rgba(14,17,22,0.6); backdrop-filter: blur(2px);
    display: flex; align-items: center; justify-content: center; z-index: 3;
}
.soldout-text {
    color: #fff; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 1.1rem;
    letter-spacing: 0.15em; padding: 8px 20px; border: 2px solid #fff; border-radius: var(--r-full); transform: rotate(-6deg);
}
.soldout-gray { filter: grayscale(100%) brightness(0.85); }

.card-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
.card-title {
    font-size: 0.95rem; font-weight: 600; color: var(--text); margin-bottom: 8px; line-height: 1.4;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.7em;
}
.card-price {
    font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--main); margin-top: auto;
}

/* Empty State */
.empty-state {
    text-align: center; padding: 80px 20px; background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(20px); border: 1px dashed var(--line-strong); border-radius: var(--r-xl);
}
.empty-state i { font-size: 4rem; color: var(--main-30); margin-bottom: 16px; }
.empty-state h5 { font-weight: 700; color: var(--text); margin-bottom: 16px; }
.btn-shop {
    display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px;
    background: linear-gradient(135deg, var(--main), var(--sub)); color: #fff !important;
    border-radius: var(--r-full); font-weight: 600; text-decoration: none; transition: 0.3s;
    box-shadow: 0 8px 20px rgba(var(--main-rgb), 0.35);
}
.btn-shop:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(var(--main-rgb), 0.45); }

/* ============================================
   FOOTER
   ============================================ */
.site-footer { margin-top: 60px; background: linear-gradient(180deg, #0b0d13 0%, #050609 100%); border-radius: 40px 40px 0 0; position: relative; overflow: hidden; color: #fff; padding-top: 10px; z-index: 1; }
.footer-ticker { background: linear-gradient(90deg, var(--main), var(--sub)); padding: 12px 0; overflow: hidden; }
.footer-ticker-track { display: flex; gap: 60px; animation: ticker 30s linear infinite; white-space: nowrap; width: max-content; }
@keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }
.footer-ticker-item { font-size: 0.75rem; font-weight: 700; color: #fff; text-transform: uppercase; }
.footer-body { max-width: 1180px; margin: 0 auto; padding: 40px 32px 30px; text-align: center; }
.footer-copy { font-size: 0.85rem; color: #6b7688; margin: 0; }

/* Responsive */
@media (max-width: 768px) {
    .category-title { font-size: 1.8rem; }
    .category-image-wrap { width: 90px; height: 90px; }
    .category-image-wrap i { font-size: 2.2rem; }
    .card-body { padding: 12px; }
    .card-title { font-size: 0.85rem; }
    .card-price { font-size: 0.95rem; }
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
<div class="category-hero" data-aos="fade-down">
    <!-- แสดงรูปภาพหมวดหมู่ (ถ้ามี) ถ้าไม่มีให้แสดงไอคอน -->
    <div class="category-image-wrap">
        <?php if (!empty($current_cat['image_url'])): ?>
            <img src="<?= htmlspecialchars($current_cat['image_url']) ?>" alt="<?= htmlspecialchars($current_cat['name']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-duotone fa-tag\'></i>';">
        <?php else: ?>
            <i class="fa-duotone <?= htmlspecialchars($current_cat['icon'] ?? 'fa-tag') ?>"></i>
        <?php endif; ?>
    </div>
    
    <h1 class="category-title"><?= htmlspecialchars($current_cat['name']) ?></h1>
    <p class="category-desc"><?= htmlspecialchars($current_cat['description'] ?? 'เลือกชมสินค้าคุณภาพในหมวดหมู่นี้ได้เลย') ?></p>
</div>

<div class="breadcrumb-wrap" data-aos="fade-up">
    <div class="breadcrumb-custom">
        <a href="home.php"><i class="fa-duotone fa-house"></i> หน้าหลัก</a>
        <i class="fa-duotone fa-chevron-right"></i>
        <a href="shop.php">ร้านค้า</a>
        <i class="fa-duotone fa-chevron-right"></i>
        <span style="color:var(--text); font-weight:600;"><?= htmlspecialchars($current_cat['name']) ?></span>
    </div>
</div>

<div class="product-section" data-aos="fade-up">
    <?php if (empty($cat_products)): ?>
    <div class="empty-state">
        <i class="fa-duotone fa-box-open"></i>
        <h5>ยังไม่มีสินค้าในหมวดนี้</h5>
        <a href="shop.php" class="btn-shop"><i class="fa-duotone fa-store"></i> ดูสินค้าทั้งหมด</a>
    </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($cat_products as $p): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="product.php?id=<?= $p['id'] ?>" class="card-item">
                <div class="product-thumb-wrap">
                    <img src="<?= htmlspecialchars($p['image_url']) ?>" class="card-img <?= $p['stock'] <= 0 ? 'soldout-gray' : '' ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='<?= $siteLogo ?>';">
                    <span class="product-badge-stock <?= $p['stock'] <= 5 ? 'low' : '' ?>">
                        <?= $p['stock'] > 0 ? 'คงเหลือ '.$p['stock'].' ชิ้น' : 'สินค้าหมด' ?>
                    </span>
                    <?php if ($p['stock'] <= 0): ?>
                    <div class="soldout-overlay"><span class="soldout-text">SOLD OUT</span></div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                    <div class="card-price">฿<?= number_format($p['price']) ?></div>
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

<script>
AOS.init({ once: true, duration: 800 });
</script>

<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>