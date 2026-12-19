<?php
session_start();
require_once 'db.php';
$categories = json_read('categories.json');
$products   = json_read('products.json');

$users = json_read('users.json');
$currentUser = null;
if (isset($_SESSION['user_id'])) {
    foreach ($users as $u) {
        if ($u['id'] == $_SESSION['user_id']) { $currentUser = $u; break; }
    }
}
$userBalance = isset($currentUser['balance']) ? floatval($currentUser['balance']) : 0;
$userAvatar  = isset($currentUser['avatar_url']) && $currentUser['avatar_url'] ? $currentUser['avatar_url'] : '';

$catProductCount = [];
foreach ($products as $p) {
    $cid = $p['category_id'];
    if (!isset($catProductCount[$cid])) $catProductCount[$cid] = 0;
    $catProductCount[$cid]++;
}

$catBgColors = ['#e3f6ff', '#fff0f6', '#f0fff4', '#fff8e1', '#f3e8ff', '#ffe8e8'];
$catIcons    = ['fa-globe', 'fa-mobile-screen', 'fa-gamepad', 'fa-gift', 'fa-star', 'fa-tag'];
require_once __DIR__ . '/_settings.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านค้า - <?= $siteName ?></title>
    <link rel="shortcut icon" href="<?= $siteLogo ?>" type="image/png">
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

    --r-xs: 8px;
    --r-sm: 12px;
    --r-md: 18px;
    --r-lg: 26px;
    --r-xl: 34px;
    --r-full: 999px;

    --shadow-xs: 0 1px 3px rgba(14, 17, 22, 0.04);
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
    -moz-osx-font-smoothing: grayscale;
    min-height: 100vh;
    position: relative;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
        radial-gradient(ellipse 1400px 900px at 50% 40%,
            rgba(255, 255, 255, 0.55) 0%,
            rgba(255, 255, 255, 0.70) 55%,
            rgba(243, 246, 251, 0.78) 100%),
        radial-gradient(ellipse 900px 500px at 15% 0%, rgba(var(--main-rgb), 0.12), transparent 60%),
        radial-gradient(ellipse 800px 500px at 85% 10%, rgba(var(--sub-rgb), 0.12), transparent 60%),
        radial-gradient(ellipse 1000px 600px at 50% 100%, rgba(var(--main-rgb), 0.06), transparent 70%);
    pointer-events: none;
    z-index: 0;
}

::-webkit-scrollbar { width: 8px; height: 8px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, var(--main), var(--sub));
    border-radius: 100px;
    border: 2px solid transparent;
    background-clip: padding-box;
}

.container, .container-fluid { position: relative; z-index: 1; }
.font-bold { font-weight: 700; }
.font-semibold { font-weight: 600; }
.text-main { color: var(--main) !important; }

/* ============================================
   NAVBAR
   ============================================ */
.nav-wrap {
    position: sticky;
    top: 0;
    z-index: 1000;
    padding: 16px 0;
    transition: padding 0.35s var(--ease);
}
.nav-wrap.scrolled { padding: 8px 0; }

.nav-inner {
    background: rgba(255, 255, 255, 0.65);
    backdrop-filter: saturate(180%) blur(24px);
    -webkit-backdrop-filter: saturate(180%) blur(24px);
    border: 1px solid rgba(255, 255, 255, 0.85);
    border-radius: var(--r-full);
    padding: 10px 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow:
        0 4px 24px rgba(14, 17, 22, 0.06),
        inset 0 0 0 1px rgba(255, 255, 255, 0.5);
    transition: all 0.35s var(--ease);
    max-width: 1180px;
    margin: 0 auto;
}
.nav-wrap.scrolled .nav-inner {
    background: rgba(255, 255, 255, 0.88);
    box-shadow:
        0 8px 32px rgba(14, 17, 22, 0.10),
        inset 0 0 0 1px rgba(255, 255, 255, 0.8);
}

.nav-logo { height: 40px; width: auto; display: block; transition: transform 0.3s var(--ease); }
.nav-logo:hover { transform: scale(1.06) rotate(-2deg); }

.nav-links {
    display: flex;
    align-items: center;
    gap: 4px;
    flex: 1;
    list-style: none;
    margin: 0;
    padding: 0;
    justify-content: center;
}
.nav-link-item {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: var(--r-full);
    font-size: 0.9rem;
    font-weight: 500;
    color: #475569 !important;
    text-decoration: none;
    transition: all 0.25s var(--ease);
    white-space: nowrap;
}
.nav-link-item i { color: #64748b !important; font-size: 0.95rem; transition: all 0.25s var(--ease); }
.nav-link-item:hover { background: var(--main-10); color: var(--main) !important; }
.nav-link-item:hover i { color: var(--main) !important; }
.nav-link-item.active {
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff !important;
    box-shadow: 0 6px 20px rgba(var(--main-rgb), 0.35);
}
.nav-link-item.active i { color: #fff !important; }

.nav-actions { display: flex; align-items: center; gap: 8px; }
.nav-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: var(--r-full);
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text) !important;
    text-decoration: none;
    transition: all 0.25s var(--ease);
    background: rgba(255,255,255,0.6);
    border: 1px solid var(--line-strong);
}
.nav-btn-ghost:hover { background: var(--main-10); border-color: var(--main-30); color: var(--main) !important; }

.nav-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 20px;
    border-radius: var(--r-full);
    font-size: 0.85rem;
    font-weight: 600;
    color: #fff !important;
    text-decoration: none;
    background: linear-gradient(135deg, var(--main), var(--sub));
    box-shadow: 0 4px 16px rgba(var(--main-rgb), 0.35);
    transition: all 0.25s var(--ease);
    border: none;
}
.nav-btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(var(--main-rgb), 0.45);
}
.nav-btn-primary i { color: #fff !important; }

.balance-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: var(--r-full);
    background: var(--main-10);
    border: 1px solid var(--main-20);
    color: var(--main) !important;
    font-weight: 700;
    font-size: 0.82rem;
    font-family: 'Space Grotesk', sans-serif;
}
.balance-chip i { color: var(--main) !important; }

.nav-user {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 5px 5px 5px;
    border-radius: var(--r-full);
    background: var(--main-10);
    border: 1px solid var(--main-20);
    text-decoration: none;
    color: var(--text) !important;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.25s var(--ease);
}
.nav-user:hover { background: var(--main-20); }
.nav-user img, .nav-user .avatar-icon {
    width: 30px; height: 30px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.nav-user .avatar-icon {
    background: linear-gradient(135deg, var(--main), var(--sub));
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.85rem;
}
.nav-user span { padding-right: 10px; }

.nav-toggle {
    display: none;
    background: transparent;
    border: none;
    font-size: 1.3rem;
    color: var(--text);
    cursor: pointer;
}

@media (max-width: 992px) {
    .nav-links {
        position: fixed;
        top: 76px;
        left: 16px;
        right: 16px;
        flex-direction: column;
        align-items: stretch;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border: 1px solid var(--line);
        border-radius: var(--r-lg);
        padding: 12px;
        box-shadow: var(--shadow-lg);
        transform: translateY(-12px);
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s var(--ease);
        z-index: 999;
        justify-content: flex-start;
    }
    .nav-links.open { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .nav-link-item { justify-content: flex-start; padding: 12px 18px; }
    .nav-toggle { display: block; }
    .nav-actions .nav-btn-ghost { display: none; }
    .balance-chip { padding: 4px 10px; font-size: 0.75rem; }
}

/* ============================================
   HERO (IMAGE LOGO STYLE)
   ============================================ */
.shop-hero {
    position: relative;
    text-align: center;
    margin-bottom: 40px;
    padding: 30px 16px 20px;
}

/* รูปโลโก้ร้าน */
.shop-hero-logo {
    max-width: 100%;
    max-height: 160px; /* ปรับความสูงสูงสุดของโลโก้ตรงนี้ */
    object-fit: contain;
    margin-bottom: 16px;
    filter: drop-shadow(0 12px 24px rgba(0,0,0,0.08));
    animation: floatLogo 4s ease-in-out infinite;
}

@keyframes floatLogo {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

/* คำอธิบายด้านล่าง */
.shop-hero-sub {
    font-size: clamp(1rem, 2vw, 1.25rem);
    color: #555;
    margin: 0;
    font-weight: 500;
}

/* ============================================
   SECTION HEADER
   ============================================ */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin: 0 0 28px;
    flex-wrap: wrap;
}
.section-header-left { display: flex; flex-direction: column; gap: 6px; }
.section-eyebrow {
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--main);
    text-transform: uppercase;
    letter-spacing: 0.15em;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-eyebrow::before {
    content: '';
    width: 24px;
    height: 2px;
    background: linear-gradient(90deg, var(--main), var(--sub));
    border-radius: 2px;
}
.section-title {
    font-family: 'Space Grotesk', 'Kanit', sans-serif;
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 700;
    color: var(--text);
    letter-spacing: -0.02em;
    margin: 0;
    line-height: 1.2;
}
.section-desc {
    font-size: 0.88rem;
    color: var(--text-mute);
    margin-top: 4px;
}

/* ============================================
   CATEGORY CARDS
   ============================================ */
.cat-card-new {
    position: relative;
    display: block;
    border-radius: var(--r-lg);
    overflow: hidden;
    aspect-ratio: 16/10;
    background: #fff;
    text-decoration: none;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--line);
    transition: all 0.4s var(--ease);
}
.cat-card-new:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
    border-color: var(--main-30);
}
.cat-card-new img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s var(--ease);
    display: block;
}
.cat-card-new:hover img { transform: scale(1.1); }
.cat-card-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(14,17,22,0) 0%, rgba(14,17,22,0.15) 40%, rgba(14,17,22,0.88) 100%);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 20px;
    transition: all 0.4s var(--ease);
}
.cat-card-new:hover .cat-card-overlay {
    background: linear-gradient(180deg, rgba(var(--main-rgb),0) 0%, rgba(var(--main-rgb),0.35) 40%, rgba(var(--main-rgb),0.95) 100%);
}
.cat-card-label {
    color: #fff;
    font-weight: 700;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 10px;
    text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    line-height: 1.3;
}
.cat-card-label i { color: #fff !important; font-size: 1rem; }
.cat-card-count {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    font-weight: 500;
    color: rgba(255,255,255,0.85);
    margin-top: 6px;
}
.cat-card-count i { color: rgba(255,255,255,0.85) !important; font-size: 0.75rem; }

/* Empty state */
.empty-state {
    text-align: center;
    padding: 80px 24px;
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(20px);
    border: 1px dashed var(--line-strong);
    border-radius: var(--r-xl);
}
.empty-state i { font-size: 3rem; color: var(--main-30) !important; margin-bottom: 16px; }
.empty-state h4 { font-weight: 700; color: var(--text); margin-bottom: 8px; }
.empty-state p { color: var(--text-mute); margin: 0; }

/* ============================================
   FOOTER
   ============================================ */
.site-footer {
    margin-top: 80px;
    background: linear-gradient(180deg, #0b0d13 0%, #050609 100%);
    border-radius: 40px 40px 0 0;
    position: relative;
    overflow: hidden;
    color: #fff;
}
.site-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 600px;
    height: 300px;
    background: radial-gradient(ellipse, rgba(var(--main-rgb), 0.25), transparent 70%);
    filter: blur(60px);
    pointer-events: none;
}
.footer-ticker {
    background: linear-gradient(90deg, var(--main), var(--sub));
    padding: 12px 0;
    overflow: hidden;
    position: relative;
    z-index: 1;
}
.footer-ticker-track {
    display: flex;
    gap: 60px;
    animation: tickerScroll 30s linear infinite;
    white-space: nowrap;
    width: max-content;
}
@keyframes tickerScroll {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}
.footer-ticker-item {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    font-size: 0.75rem;
    font-weight: 700;
    color: #fff;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}
.footer-ticker-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #fff;
    opacity: 0.9;
}
.footer-body {
    max-width: 1180px;
    margin: 0 auto;
    padding: 48px 32px 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    text-align: center;
    position: relative;
    z-index: 1;
}
.footer-brand-logo {
    width: 72px;
    height: 72px;
    border-radius: 18px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding: 10px;
    transition: all 0.3s var(--ease);
}
.footer-brand-logo:hover {
    border-color: var(--main);
    background: rgba(var(--main-rgb), 0.1);
    transform: translateY(-2px);
}
.footer-brand-logo img { width: 100%; height: 100%; object-fit: contain; }
.footer-brand-name {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 1.35rem;
    font-weight: 700;
    color: #fff;
    margin: 0;
    letter-spacing: -0.02em;
}
.footer-brand-desc {
    font-size: 0.85rem;
    color: #8892a6;
    max-width: 460px;
    line-height: 1.7;
    margin: 0;
}
.footer-socials { display: flex; gap: 10px; margin-top: 4px; }
.footer-social {
    width: 40px; height: 40px;
    border-radius: 12px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s var(--ease);
    text-decoration: none;
}
.footer-social:hover {
    background: var(--main);
    border-color: var(--main);
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(var(--main-rgb), 0.4);
}
.footer-social svg { width: 16px; height: 16px; fill: #8892a6; transition: fill 0.25s; }
.footer-social:hover svg { fill: #fff; }

.footer-bottom {
    max-width: 1180px;
    margin: 0 auto;
    padding: 24px 32px 36px;
    border-top: 1px solid rgba(255,255,255,0.06);
    text-align: center;
    position: relative;
    z-index: 1;
}
.footer-copy {
    font-size: 0.8rem;
    color: #6b7688;
    margin: 0;
}
.footer-copy b { color: var(--main); font-weight: 600; }

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 768px) {
    .nav-inner { padding: 8px 14px; gap: 10px; }
    .nav-logo { height: 34px; }
    .shop-hero { margin-bottom: 28px; padding: 20px 16px 10px; }
    .shop-hero-logo { max-height: 100px; } /* ลดขนาดโลโก้ในมือถือ */
    .section-header { margin-bottom: 20px; }
    .section-title { font-size: 1.3rem; }
    .cat-card-label { font-size: 0.95rem; }
    .footer-body { padding: 40px 20px 20px; }
    .footer-bottom { padding: 20px; }
}
@media (max-width: 576px) {
    .cat-card-new { aspect-ratio: 16/11; }
    .cat-card-overlay { padding: 14px; }
    .cat-card-label { font-size: 0.88rem; }
    .cat-card-count { font-size: 0.7rem; }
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
                <img class="nav-logo" src="<?= $siteLogo ?>" alt="<?= $siteName ?>">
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
                <span class="balance-chip"><i class="fa-duotone fa-coins"></i> ฿<span class="site-balance-value"><?= number_format($userBalance, 2) ?></span></span>
                <div class="dropdown">
                    <a class="nav-user dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <?php if ($userAvatar): ?>
                        <img src="<?= htmlspecialchars($userAvatar) ?>" alt="me">
                        <?php else: ?>
                        <div class="avatar-icon"><i class="fa-solid fa-user"></i></div>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="border-radius: 16px; padding: 8px; min-width: 240px; border: 1px solid var(--line); box-shadow: var(--shadow-lg);">
                        <li>
                            <div style="padding: 12px 16px; border-bottom: 1px solid var(--line); margin-bottom: 6px;">
                                <div style="font-size: 0.72rem; color: var(--text-mute); text-transform: uppercase; letter-spacing: 0.06em;">ยอดเงินคงเหลือ</div>
                                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.4rem; font-weight: 700; color: var(--main);">฿<?= number_format($userBalance, 2) ?></div>
                            </div>
                        </li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="profile.php"><i class="fa-duotone fa-user me-2" style="color: var(--main)"></i>โปรไฟล์</a></li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="history.php"><i class="fa-duotone fa-clock-rotate-left me-2" style="color: var(--main)"></i>ประวัติการสั่งซื้อ</a></li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="angpao.php"><i class="fa-duotone fa-wallet me-2" style="color: var(--main)"></i>เติมเงิน</a></li>
                        <?php if(isset($currentUser['role']) && $currentUser['role'] == 1): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-bold" style="border-radius: 10px; padding: 10px 12px; color: var(--main);" href="admin.php"><i class="fa-solid fa-screwdriver-wrench me-2"></i>จัดการระบบ</a></li>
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

<!-- ====== CONTENT ====== -->
<div class="container" style="max-width:1180px; padding-top: 20px; padding-bottom: 60px;">

    <!-- Hero แบบ รูปโลโก้ร้าน -->
    <div class="shop-hero" data-aos="fade-up">
        <!-- ดึงรูปโลโก้จาก $siteLogo มาแสดง -->
        <img src="<?= $siteLogo ?>" alt="<?= $siteName ?>" class="shop-hero-logo" onerror="this.style.display='none'">
        <p class="shop-hero-sub">เลือกหมวดหมู่สินค้าที่คุณต้องการ</p>
    </div>

    <!-- Section Header -->
    <div class="section-header" data-aos="fade-up">
        <div class="section-header-left">
            <div class="section-eyebrow">เลือกชมสินค้า</div>
            <h2 class="section-title">หมวดหมู่สินค้า</h2>
            <p class="section-desc">มีสินค้าหลากหลายรอให้คุณเลือกช้อป</p>
        </div>
    </div>

    <!-- Categories Grid -->
    <?php if (!empty($categories)): ?>
    <?php $cat_cols = count($categories) <= 2 ? 6 : (count($categories) <= 4 ? 6 : 4); ?>
    <div class="row g-3">
        <?php foreach ($categories as $n => $cat):
            $count = $catProductCount[$cat['id']] ?? 0;
            $catThumb = !empty($cat['image_url']) ? $cat['image_url'] : 'https://i.postimg.cc/6qWYqngd/removebgbymarjezsom.png';
        ?>
        <div class="col-6 col-lg-<?= $cat_cols ?>" data-aos="fade-up" data-aos-delay="<?= $n * 60 ?>">
            <a href="category.php?id=<?= $cat['id'] ?>" class="cat-card-new">
                <img src="<?= htmlspecialchars($catThumb) ?>" loading="lazy" alt="<?= htmlspecialchars($cat['name']) ?>">
                <div class="cat-card-overlay">
                    <div class="cat-card-label">
                        <i class="fa-duotone <?= htmlspecialchars($cat['icon'] ?? 'fa-tag') ?>"></i>
                        <?= htmlspecialchars($cat['name']) ?>
                    </div>
                    <div class="cat-card-count">
                        <i class="fa-duotone fa-box"></i>
                        <?= $count ?> สินค้า
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state" data-aos="fade-up">
        <i class="fa-duotone fa-box-open-full"></i>
        <h4>ยังไม่มีหมวดหมู่สินค้า</h4>
        <p>กรุณากลับมาใหม่ภายหลัง</p>
    </div>
    <?php endif; ?>

</div>

<!-- ====== FOOTER ====== -->
<footer class="site-footer">
    <div class="footer-ticker">
        <div class="footer-ticker-track">
            <?php for($i=0;$i<12;$i++): ?>
            <div class="footer-ticker-item">
                <span class="footer-ticker-dot"></span>
                ปลอดภัย มั่นใจได้ 100%
            </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="footer-body">
        <a href="home.php" class="footer-brand-logo">
            <img src="<?= $siteLogo ?>" alt="logo">
        </a>
        <div class="footer-brand-name"><?= $siteName ?></div>
        <p class="footer-brand-desc">
            ร้านค้าออนไลน์คุณภาพ บริการรวดเร็ว ปลอดภัย มั่นใจได้ทุกการสั่งซื้อ
        </p>
        <div class="footer-socials">
            <a href="https://discord.gg/" target="_blank" class="footer-social" title="Discord">
                <svg viewBox="0 0 24 24"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028 14.09 14.09 0 0 0 1.226-1.994.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03z"/></svg>
            </a>
            <a href="https://www.facebook.com/profile.php?id=61584070599179" target="_blank" class="footer-social" title="Facebook">
                <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <p class="footer-copy">&copy; <?= date('Y') ?> &mdash; <b><?= $siteName ?></b>. All rights reserved.</p>
    </div>
</footer>

<script>
AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' });
</script>
<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>