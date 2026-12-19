<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php?redirect=angpao.php'); exit; }
require_once __DIR__ . '/db.php';

require_once __DIR__ . '/lib/extras.php';
$users = json_read('users.json');
$currentUser = null;
if (is_array($users)) {
    foreach ($users as $u) {
        if (isset($u['id']) && $u['id'] == $_SESSION['user_id']) { $currentUser = $u; break; }
    }
}
$balance    = isset($currentUser['balance']) ? floatval($currentUser['balance']) : 0;
$userAvatar = isset($currentUser['avatar_url']) && $currentUser['avatar_url'] ? $currentUser['avatar_url'] : '';

// ดึงข้อมูลการตั้งค่า (เช่น ชื่อบัญชี, ธนาคาร, โลโก้เว็บ)
require_once __DIR__ . '/_settings.php';
$bankName = isset($bankName) ? $bankName : 'ชื่อบัญชีร้าน';
$bankType = isset($bankType) ? $bankType : 'กสิกรไทย';
$bankAccount = isset($bankAccount) ? $bankAccount : 'XXX-X-XXXXX-X';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta property="og:title" content="<?= $siteName ?> - เติมเงิน">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= $siteLogo ?>">
    <meta property="og:description" content="<?= $siteName ?> เติมเงินออนไลน์ ปลอดภัย รวดเร็ว">
    <meta name="twitter:card" content="summary_large_image">

    <title><?= $siteName ?> - เติมเงิน</title>
    <link rel="shortcut icon" href="<?= $siteLogo ?>" type="image/png" sizes="16x16">

    <!-- Core CSS -->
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

.nav-links {
    display: flex; align-items: center; gap: 4px; flex: 1;
    list-style: none; margin: 0; padding: 0; justify-content: center;
}
.nav-link-item {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 16px; border-radius: var(--r-full);
    font-size: 0.9rem; font-weight: 500; color: #475569 !important;
    text-decoration: none; transition: all 0.25s var(--ease); white-space: nowrap;
}
.nav-link-item i { color: #64748b !important; font-size: 0.95rem; transition: all 0.25s var(--ease); }
.nav-link-item:hover { background: var(--main-10); color: var(--main) !important; }
.nav-link-item:hover i { color: var(--main) !important; }
.nav-link-item.active {
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff !important; box-shadow: 0 6px 20px rgba(var(--main-rgb), 0.35);
}
.nav-link-item.active i { color: #fff !important; }

.nav-actions { display: flex; align-items: center; gap: 8px; }
.balance-chip {
    display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px;
    border-radius: var(--r-full); background: var(--main-10); border: 1px solid var(--main-20);
    color: var(--main) !important; font-weight: 700; font-size: 0.85rem; font-family: 'Space Grotesk', sans-serif;
}
.balance-chip i { color: var(--main) !important; }

.nav-btn-primary {
    display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px;
    border-radius: var(--r-full); font-size: 0.85rem; font-weight: 600;
    color: #fff !important; text-decoration: none;
    background: linear-gradient(135deg, var(--main), var(--sub));
    box-shadow: 0 4px 16px rgba(var(--main-rgb), 0.35);
    transition: all 0.25s var(--ease); border: none;
}
.nav-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(var(--main-rgb), 0.45); }
.nav-btn-primary i { color: #fff !important; }

.nav-user {
    display: inline-flex; align-items: center; gap: 8px; padding: 5px;
    border-radius: var(--r-full); background: var(--main-10); border: 1px solid var(--main-20);
    text-decoration: none; color: var(--text) !important; font-weight: 600; font-size: 0.85rem; transition: all 0.25s var(--ease);
}
.nav-user:hover { background: var(--main-20); }
.nav-user img, .nav-user .avatar-icon {
    width: 30px; height: 30px; border-radius: 50%; object-fit: cover;
    border: 2px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.nav-user .avatar-icon {
    background: linear-gradient(135deg, var(--main), var(--sub));
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 0.85rem;
}
.nav-user span { padding-right: 10px; }

.nav-toggle { display: none; background: transparent; border: none; font-size: 1.3rem; color: var(--text); cursor: pointer; }

@media (max-width: 992px) {
    .nav-links {
        position: fixed; top: 76px; left: 16px; right: 16px;
        flex-direction: column; align-items: stretch;
        background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px);
        border: 1px solid var(--line); border-radius: var(--r-lg);
        padding: 12px; box-shadow: var(--shadow-lg);
        transform: translateY(-12px); opacity: 0; pointer-events: none;
        transition: all 0.3s var(--ease); z-index: 999; justify-content: flex-start;
    }
    .nav-links.open { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .nav-link-item { justify-content: flex-start; padding: 12px 18px; }
    .nav-toggle { display: block; }
    .nav-actions .nav-btn-ghost { display: none; }
}

/* ============================================
   TOPUP CARD
   ============================================ */
.topup-wrapper {
    display: flex;
    flex-wrap: wrap;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(24px) saturate(180%);
    -webkit-backdrop-filter: blur(24px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.9);
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    max-width: 1000px;
    margin: 40px auto;
}
.topup-left {
    flex: 1 1 40%;
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff;
    display: flex; flex-direction: column; justify-content: center; align-items: center;
    padding: 48px 32px; text-align: center;
    position: relative; overflow: hidden;
}
.topup-left::before {
    content: ''; position: absolute; top: -50px; right: -50px;
    width: 200px; height: 200px; border-radius: 50%;
    background: rgba(255,255,255,0.1); pointer-events: none;
}
.topup-left img { width: 100px; height: auto; margin-bottom: 20px; filter: drop-shadow(0 8px 16px rgba(0,0,0,0.2)); }
.topup-left h4 { color: #fff; font-weight: 600; margin-bottom: 8px; font-size: 1.1rem; }
.topup-left h2 { color: #fff; font-weight: 800; font-size: 3rem; margin-top: 10px; font-family: 'Space Grotesk', sans-serif; letter-spacing: -0.03em; }
.topup-left p { color: rgba(255,255,255,0.85); font-size: 0.95rem; margin-top: 10px; }

.topup-right {
    flex: 1 1 60%;
    padding: 40px;
    background: rgba(255, 255, 255, 0.5);
}
.topup-right h3 { color: var(--text); font-weight: 800; margin-bottom: 24px; text-align: center; }

/* Promo Card */
.promo-card {
    background: var(--main-05);
    border: 1px dashed var(--main-30);
    border-radius: var(--r-md);
    padding: 16px;
}
.promo-card-title { font-weight: 700; color: var(--text); font-size: 0.95rem; display: flex; align-items: center; gap: 8px; }
.promo-card-title i { color: var(--main); }
.promo-card-sub { font-size: 0.8rem; color: var(--text-mute); margin-top: 4px; }

/* Tabs */
.topup-tabs {
    display: flex; gap: 8px; margin-bottom: 24px;
    background: var(--main-05); padding: 6px; border-radius: var(--r-full);
}
.tab-btn {
    flex: 1; padding: 10px; border-radius: var(--r-full); border: none; background: transparent;
    font-weight: 600; font-size: 0.9rem; color: var(--text-soft); transition: all 0.25s var(--ease);
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.tab-btn i { color: var(--text-soft); transition: color 0.25s; }
.tab-btn.active {
    background: #fff; color: var(--main); box-shadow: var(--shadow-sm);
}
.tab-btn.active i { color: var(--main); }

/* Form Elements */
.form-label { font-weight: 600; font-size: 0.9rem; color: var(--text); margin-bottom: 8px; }
.form-control {
    border: 1.5px solid var(--line-strong); border-radius: var(--r-sm);
    background: #fff; padding: 12px 16px; color: var(--text); font-family: 'Kanit', sans-serif;
    transition: all 0.2s;
}
.form-control:focus { border-color: var(--main); box-shadow: 0 0 0 4px var(--main-10); }
.form-control::placeholder { color: var(--text-mute); }

.btn-login {
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff !important; border: none; border-radius: var(--r-sm);
    padding: 14px 0; font-weight: 700; font-size: 1rem; width: 100%;
    transition: all 0.3s var(--ease); margin-top: 10px;
    box-shadow: 0 8px 20px -6px var(--main-50);
}
.btn-login:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -6px var(--main-50); }
.btn-login i { color: #fff !important; }

/* ============================================
   FOOTER
   ============================================ */
.site-footer {
    margin-top: 80px; background: linear-gradient(180deg, #0b0d13 0%, #050609 100%);
    border-radius: 40px 40px 0 0; position: relative; overflow: hidden; color: #fff;
}
.site-footer::before {
    content: ''; position: absolute; top: 0; left: 50%; transform: translateX(-50%);
    width: 600px; height: 300px; background: radial-gradient(ellipse, rgba(var(--main-rgb), 0.25), transparent 70%);
    filter: blur(60px); pointer-events: none;
}
.footer-ticker {
    background: linear-gradient(90deg, var(--main), var(--sub)); padding: 12px 0;
    overflow: hidden; position: relative; z-index: 1;
}
.footer-ticker-track {
    display: flex; gap: 60px; animation: tickerScroll 30s linear infinite; white-space: nowrap; width: max-content;
}
@keyframes tickerScroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
.footer-ticker-item {
    display: inline-flex; align-items: center; gap: 12px;
    font-size: 0.75rem; font-weight: 700; color: #fff; letter-spacing: 0.18em; text-transform: uppercase;
}
.footer-ticker-dot { width: 6px; height: 6px; border-radius: 50%; background: #fff; opacity: 0.9; }
.footer-body {
    max-width: 1180px; margin: 0 auto; padding: 48px 32px 24px;
    display: flex; flex-direction: column; align-items: center; gap: 20px;
    text-align: center; position: relative; z-index: 1;
}
.footer-brand-logo {
    width: 72px; height: 72px; border-radius: 18px; background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center;
    justify-content: center; overflow: hidden; padding: 10px; transition: all 0.3s var(--ease);
}
.footer-brand-logo:hover { border-color: var(--main); background: rgba(var(--main-rgb), 0.1); transform: translateY(-2px); }
.footer-brand-logo img { width: 100%; height: 100%; object-fit: contain; }
.footer-brand-name {
    font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700;
    color: #fff; margin: 0; letter-spacing: -0.02em;
}
.footer-brand-desc { font-size: 0.85rem; color: #8892a6; max-width: 460px; line-height: 1.7; margin: 0; }
.footer-socials { display: flex; gap: 10px; margin-top: 4px; }
.footer-social {
    width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center;
    justify-content: center; transition: all 0.25s var(--ease); text-decoration: none;
}
.footer-social:hover { background: var(--main); border-color: var(--main); transform: translateY(-3px); box-shadow: 0 8px 24px rgba(var(--main-rgb), 0.4); }
.footer-social svg { width: 16px; height: 16px; fill: #8892a6; transition: fill 0.25s; }
.footer-social:hover svg { fill: #fff; }
.footer-bottom {
    max-width: 1180px; margin: 0 auto; padding: 24px 32px 36px;
    border-top: 1px solid rgba(255,255,255,0.06); text-align: center; position: relative; z-index: 1;
}
.footer-copy { font-size: 0.8rem; color: #6b7688; margin: 0; }
.footer-copy b { color: var(--main); font-weight: 600; }

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 991px) {
    .topup-wrapper { flex-direction: column; margin: 20px auto; border-radius: var(--r-lg); }
    .topup-left { padding: 32px 20px; }
    .topup-right { padding: 30px 20px; }
    .topup-left h2 { font-size: 2.5rem; }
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
                <li><a class="nav-link-item" href="shop.php"><i class="fa-duotone fa-store"></i>ร้านค้า</a></li>
                <li><a class="nav-link-item" href="random_wheel.php"><i class="fa-duotone fa-dice"></i>มินิเกม</a></li>
                <li><a class="nav-link-item" href="app.php"><i class="fa-duotone fa-crown"></i>แอพพรีเมี่ยม</a></li>
                <li><a class="nav-link-item active" href="angpao.php"><i class="fa-duotone fa-wallet"></i>เติมเงิน</a></li>
                <li><a class="nav-link-item" href="contact.php"><i class="fa-duotone fa-headset"></i>ติดต่อ</a></li>
            </ul>

            <div class="nav-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                <span class="balance-chip"><i class="fa-duotone fa-coins"></i> ฿<span id="navBalance"><?= number_format($balance, 2) ?></span></span>
                <div class="dropdown">
                    <a class="nav-user dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <?php if ($userAvatar): ?>
                        <img src="<?= htmlspecialchars($userAvatar) ?>" alt="me">
                        <?php else: ?>
                        <div class="avatar-icon"><i class="fa-solid fa-user"></i></div>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="border-radius: 16px; padding: 8px; min-width: 200px; border: 1px solid var(--line); box-shadow: var(--shadow-lg);">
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
<div class="container" style="max-width:1180px;">
    <div class="topup-wrapper">
        
        <!-- Left Side: Balance -->
        <div class="topup-left">
            <img src="<?= $siteLogo ?>" alt="Logo">
            <h4>ยอดเงินคงเหลือของคุณ</h4>
            <h2 id="heroBalance">฿<?= number_format($balance, 2) ?></h2>
            <p>เลือกช่องทางการเติมเงินที่คุณต้องการ<br>ในฝั่งขวามือได้เลย!</p>
        </div>
        
        <!-- Right Side: Forms -->
        <div class="topup-right">
            <?php
            $myPromo = (string)($currentUser['promo_code'] ?? '');
            $myPromoBonus = 0.0; $myPromoPct = 0;
            if ($myPromo !== '' && function_exists('promo_codes_all')) {
                foreach (promo_codes_all() as $_p) {
                    if (strtoupper((string)$_p['code']) === strtoupper($myPromo)) { $myPromoPct = (float)($_p['bonus_percent'] ?? 0); break; }
                }
            }
            ?>
            
            <div class="promo-card mb-4" id="promoCard">
                <?php if ($myPromo !== ''): ?>
                <div class="promo-card-title"><i class="fa-duotone fa-gift"></i> โค้ดผู้แนะนำ: <b><?= htmlspecialchars($myPromo) ?></b></div>
                <div class="promo-card-sub">ได้รับโบนัสเพิ่ม <?= rtrim(rtrim(number_format($myPromoPct, 2), '0'), '.') ?>% ทุกครั้งที่เติมเงินด้วยสลิปหรือซองอั่งเปา</div>
                <?php else: ?>
                <div class="promo-card-title"><i class="fa-duotone fa-gift"></i> มีโค้ดผู้แนะนำไหม?</div>
                <div class="promo-card-sub">ผูกได้เพียงครั้งเดียว แล้วรับโบนัสทุกครั้งที่เติมเงิน</div>
                <form id="promoForm" class="d-flex gap-2 mt-3">
                    <input type="text" id="promo_code" class="form-control" placeholder="กรอกโค้ดผู้แนะนำ" maxlength="32" autocomplete="off">
                    <button type="submit" class="btn-login" style="width:auto; padding: 0 20px; margin-top:0;">ผูกโค้ด</button>
                </form>
                <?php endif; ?>
            </div>

            <h3>เติมเงินเข้าระบบ</h3>
            
            <div class="topup-tabs">
                <button class="tab-btn active" id="tab-btn-angpao" onclick="switchTab('angpao')"><i class="fa-duotone fa-wallet"></i> อั่งเปา</button>
                <button class="tab-btn" id="tab-btn-slip" onclick="switchTab('slip')"><i class="fa-duotone fa-bank"></i> สลิป</button>
                <button class="tab-btn" id="tab-btn-redeem" onclick="switchTab('redeem')"><i class="fa-duotone fa-gift"></i> โค้ด</button>
            </div>

            <!-- Panel: Angpao -->
            <div id="panel-angpao">
                <form id="angpaoForm">
                    <div class="mb-3">
                        <label class="form-label">ลิงก์ซองของขวัญ (TrueMoney)</label>
                        <input type="url" id="angpao_link" class="form-control" placeholder="https://gift.truemoney.com/campaign/?v=..." required>
                        <div class="form-text mt-2"><i class="fa-duotone fa-circle-info text-main"></i> รอแอดมินตรวจสอบยอดเงิน</div>
                    </div>
                    <button type="submit" class="btn-login"><i class="fa-duotone fa-paper-plane"></i> ส่งลิงก์ซองอั่งเปา</button>
                </form>
            </div>

            <!-- Panel: Slip -->
            <div id="panel-slip" style="display: none;">
                <div class="mb-4 p-3" style="background: var(--main-05); border-radius: var(--r-sm); border: 1px dashed var(--main-50);">
                    <p class="mb-1 font-semibold">ธนาคาร: <span class="text-main"><?= $bankType ?></span></p>
                    <p class="mb-1 font-semibold">ชื่อบัญชี: <?= $bankName ?></p>
                    <p class="mb-0 font-semibold">เลขบัญชี: <span class="text-main" id="bankAccNum"><?= $bankAccount ?></span> <i class="fa-duotone fa-copy ms-2" style="cursor:pointer; color:var(--main);" onclick="copyAcc()"></i></p>
                </div>
                <form id="slipForm" enctype="multipart/form-data">
                    <div class="mb-3 p-3" style="background:var(--main-05);border:1px solid var(--main-20);border-radius:var(--r-sm);">
                        <div class="font-semibold">ไม่ต้องกรอกจำนวนเงิน</div>
                        <div class="form-text">ระบบอ่านยอดจาก QR บนสลิปและตรวจสอบผู้รับเงินให้อัตโนมัติ ยอดที่ตรวจพบจะถูกเติมเข้าบัญชีของคุณ</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="slip_file">แนบรูปสลิปโอนเงิน</label>
                        <input type="file" id="slip_file" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                        <div class="form-text mt-2">รองรับไฟล์ JPG, PNG และ WEBP ภาพต้องชัดและเห็น QR Code ครบถ้วน</div>
                    </div>
                    <button type="submit" class="btn-login"><i class="fa-duotone fa-cloud-arrow-up"></i> ส่งสลิป</button>
                </form>
            </div>

            <!-- Panel: Redeem -->
            <div id="panel-redeem" style="display: none;">
                <form id="redeemForm">
                    <div class="mb-4">
                        <label class="form-label text-center w-100 mb-2">กรอกโค้ดเติมเงินที่นี่</label>
                        <input type="text" id="redeem_code" class="form-control text-center font-bold" placeholder="XXXX-XXXX-XXXX" style="font-size:1.2rem; letter-spacing:0.12em; text-transform:uppercase;" required>
                    </div>
                    <button type="submit" class="btn-login"><i class="fa-duotone fa-gift"></i> ยืนยันการเติมโค้ด</button>
                </form>
            </div>

        </div>
    </div>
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
            ศูนย์รวมการเติมเงินออนไลน์ บริการรวดเร็ว ปลอดภัย มั่นใจได้ทุกธุรกรรม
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

<!-- ====== JAVASCRIPT LOGIC ====== -->
<script>
AOS.init({ once: true, duration: 800, easing: 'ease-out-cubic' });

// จัดการสลับ Tab เติมเงิน
function switchTab(tabId) {
    ['angpao', 'slip', 'redeem'].forEach(id => {
        document.getElementById('tab-btn-' + id).classList.remove('active');
        document.getElementById('panel-' + id).style.display = 'none';
    });
    document.getElementById('tab-btn-' + tabId).classList.add('active');
    document.getElementById('panel-' + tabId).style.display = 'block';
}

function copyAcc() {
    var acc = document.getElementById('bankAccNum').innerText.trim();
    navigator.clipboard.writeText(acc).then(() => {
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'คัดลอกเลขบัญชีแล้ว', showConfirmButton: false, timer: 2000 });
    });
}

// ผูกโค้ดผู้แนะนำ
$('#promoForm').on('submit', function(e) {
    e.preventDefault();
    var code = $('#promo_code').val().trim().toUpperCase();
    if (!code) return;
    var btn = $(this).find('button[type=submit]');
    btn.prop('disabled', true);
    $.post('services/topup.php', { action: 'set_promo', code: code }, function(res) {
        if (res.status === 'success') {
            Swal.fire({ icon: 'success', title: 'สำเร็จ', text: res.message }).then(function(){ location.reload(); });
        } else {
            Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
        }
    }, 'json').always(function(){ btn.prop('disabled', false); });
});

// อั่งเปา
$('#angpaoForm').on('submit', function(e) {
    e.preventDefault();
    var link = $('#angpao_link').val().trim();
    if (!link) return;
    var btn = $(this).find('button[type=submit]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังส่ง...');
    $.post('services/topup.php', { action: 'truemoney', link: link }, function(res) {
        if (res.status === 'success') {
            Swal.fire({ icon: 'success', title: 'สำเร็จ', text: res.message });
            $('#angpao_link').val('');
        } else {
            Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
        }
    }, 'json').always(() => btn.prop('disabled', false).html('<i class="fa-duotone fa-paper-plane"></i>&nbsp;ส่งลิงก์ซองอั่งเปา'));
});

// สลิปโอนเงิน
$('#slipForm').on('submit', function(e) {
    e.preventDefault();
    var file = $('#slip_file')[0].files[0];
    if (!file) {
        Swal.fire({ icon: 'error', title: 'แนบรูปสลิปก่อน', text: 'ระบบจะอ่านยอดเงินจากสลิปให้อัตโนมัติ ไม่ต้องกรอกจำนวนเงิน' });
        return;
    }
    var fd = new FormData();
    fd.append('action', 'slip');
    fd.append('slip', file);
    var btn = $(this).find('button[type=submit]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังส่ง...');
    $.ajax({
        url: 'services/topup.php', method: 'POST', data: fd,
        processData: false, contentType: false, dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                Swal.fire({ icon: 'success', title: 'สำเร็จ', text: res.message });
                $('#slipForm')[0].reset();
            } else {
                Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
            }
        },
        error: () => Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'ไม่สามารถส่งข้อมูลได้' }),
        complete: () => btn.prop('disabled', false).html('<i class="fa-duotone fa-cloud-arrow-up"></i>&nbsp;ส่งสลิป')
    });
});

// เติมโค้ด
$('#redeemForm').on('submit', function(e) {
    e.preventDefault();
    var code = $('#redeem_code').val().trim().toUpperCase();
    if (!code) return;
    var btn = $(this).find('button[type=submit]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>ตรวจสอบ...');
    $.post('services/topup.php', { action: 'redeem', code: code }, function(res) {
        if (res.status === 'success') {
            var newBal = parseFloat(res.new_balance).toLocaleString('th', { minimumFractionDigits: 2 });
            $('#heroBalance').text('฿' + newBal);
            $('#navBalance').text(newBal);
            Swal.fire({ icon: 'success', title: 'สำเร็จ', text: res.message });
            $('#redeem_code').val('');
        } else {
            Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
        }
    }, 'json').always(() => btn.prop('disabled', false).html('<i class="fa-duotone fa-gift"></i>&nbsp;ยืนยันการเติมโค้ด'));
});

// ให้ฟิลด์โค้ดเป็นตัวพิมพ์ใหญ่เสมอ
$('#redeem_code').on('input', function() { this.value = this.value.toUpperCase(); });
</script>

<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>