<?php 
session_start(); 
require_once __DIR__ . '/db.php'; 
require_once __DIR__ . '/_settings.php'; 

// ถ้าต้องการให้ต้องล็อกอินก่อนถึงจะเห็นหน้านี้ ให้เปิดโค้ดบรรทัดล่างนี้
// if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$siteName     = $siteName ?? 'Razex Studio';
$siteLogo     = $siteLogo ?? 'https://img2.pic.in.th/-Razex.webp';
$colorPrimary = $colorPrimary ?? '#8b5cf6';
$colorSec     = $colorSec ?? '#6d28d9';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แอพพรีเมี่ยม ปิดปรับปรุง - <?= htmlspecialchars($siteName) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($siteLogo) ?>" type="image/png">

    <!-- Core CSS & JS -->
    <link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet">
    <script src="services/vendor/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
    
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
    --main-10: rgba(var(--main-rgb), 0.10);
    --main-20: rgba(var(--main-rgb), 0.20);
    --main-30: rgba(var(--main-rgb), 0.30);
    --main-50: rgba(var(--main-rgb), 0.50);
    --r-full: 999px;
    --shadow-lg: 0 24px 64px rgba(14, 17, 22, 0.15);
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
    overflow: hidden; /* ซ่อน Scrollbar */
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin: 0;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
        radial-gradient(ellipse 1400px 900px at 50% 40%, rgba(255, 255, 255, 0.60) 0%, rgba(255, 255, 255, 0.75) 55%, rgba(243, 246, 251, 0.85) 100%),
        radial-gradient(ellipse 900px 500px at 15% 0%, rgba(var(--main-rgb), 0.15), transparent 60%),
        radial-gradient(ellipse 800px 500px at 85% 100%, rgba(var(--sub-rgb), 0.15), transparent 60%);
    pointer-events: none;
    z-index: 0;
}

/* ============================================
   MAINTENANCE CARD
   ============================================ */
.maintenance-card {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 500px;
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(24px) saturate(180%);
    -webkit-backdrop-filter: blur(24px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.9);
    border-radius: 34px;
    padding: 50px 40px;
    box-shadow: var(--shadow-lg);
    text-align: center;
    animation: slideUp 0.6s cubic-bezier(0.22, 1, 0.36, 1);
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ไอคอนเกียร์หมุน */
.icon-wrapper {
    width: 100px;
    height: 100px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, var(--main-10), var(--main-20));
    border: 2px solid var(--main-30);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.icon-wrapper i {
    font-size: 3rem;
    color: var(--main);
    animation: spinGear 4s linear infinite;
}
@keyframes spinGear {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* โลโก้ร้าน (ลอย) */
.maintenance-logo {
    width: 160px;
    height: auto;
    margin-bottom: 20px;
    animation: floatLogo 3.5s ease-in-out infinite;
    filter: drop-shadow(0 10px 20px rgba(var(--main-rgb), 0.2));
}
@keyframes floatLogo {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.maintenance-title {
    font-family: 'Space Grotesk', 'Kanit', sans-serif;
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--text);
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

.maintenance-subtitle {
    font-size: 1rem;
    color: var(--text-soft);
    line-height: 1.6;
    margin-bottom: 32px;
}

/* แถบโหลดจำลอง */
.progress-custom {
    height: 6px;
    background: var(--main-10);
    border-radius: var(--r-full);
    overflow: hidden;
    position: relative;
    margin-bottom: 32px;
}
.progress-bar-custom {
    height: 100%;
    background: linear-gradient(90deg, var(--main), var(--sub));
    width: 50%;
    border-radius: var(--r-full);
    position: absolute;
    left: 0;
    animation: progressAnim 2s ease-in-out infinite alternate;
}
@keyframes progressAnim {
    0% { left: 0%; width: 10%; }
    50% { width: 50%; }
    100% { left: 90%; width: 10%; }
}

/* ปุ่มกด */
.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 32px;
    border-radius: var(--r-full);
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    transition: all 0.3s ease;
    width: 100%;
}
.btn-contact {
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff !important;
    box-shadow: 0 8px 20px -6px var(--main-50);
}
.btn-contact:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px -6px var(--main-50);
}
.btn-home {
    background: #fff;
    color: var(--text) !important;
    border: 1px solid var(--main-30);
    margin-top: 10px;
}
.btn-home:hover {
    background: var(--main-10);
    color: var(--main) !important;
    transform: translateY(-3px);
}

/* ============================================
   [FIXED] GLOBAL CURSOR ARROW
   ============================================ */
*, 
*::before, 
*::after,
html, 
body,
a, a *, 
button, button *, 
input, 
textarea, 
select, 
option,
label,
summary,
[role="button"],
[type="file"],
.btn, 
.nav-link, 
.dropdown-item,
.swal2-container *,
.swal2-container button,
.swal2-container input {
    cursor: url('https://cdn.cursors-4u.net/previews/normal-9e607e2c-64.webp') 28 24, auto !important;
}

/* Responsive */
@media (max-width: 576px) {
    .maintenance-card { padding: 40px 24px; border-radius: 24px; margin: 20px; }
    .maintenance-title { font-size: 1.5rem; }
    .icon-wrapper { width: 80px; height: 80px; }
    .icon-wrapper i { font-size: 2.2rem; }
    .maintenance-logo { width: 130px; }
}
</style>
</head>
<body>

    <!-- Maintenance Card -->
    <div class="maintenance-card">
        
        <!-- ไอคอนเกียร์หมุน -->
        <div class="icon-wrapper">
            <i class="fa-duotone fa-gear"></i>
        </div>

        <!-- โลโก้ร้าน -->
        <img src="<?= htmlspecialchars($siteLogo) ?>" alt="Logo" class="maintenance-logo">

        <!-- ข้อความ -->
        <h1 class="maintenance-title">แอพพรีเมี่ยมปิดปรับปรุง</h1>
        <p class="maintenance-subtitle">
            ขออภัยในความไม่สะดวก! <br>
            ขณะนี้ระบบแอพพรีเมี่ยมกำลังอยู่ระหว่างการอัปเดต <br>
            และเติมสต็อกสินค้าใหม่ กรุณากลับมาใหม่ภายหลัง
        </p>

        <!-- แถบโหลด -->
        <div class="progress-custom">
            <div class="progress-bar-custom"></div>
        </div>

        <!-- ปุ่มกด -->
        <a href="https://discord.gg/" target="_blank" class="btn-custom btn-contact">
            <i class="fa-brands fa-discord"></i> ติดต่อสอบถามแอดมิน
        </a>
        <a href="home.php" class="btn-custom btn-home">
            <i class="fa-duotone fa-house"></i> กลับหน้าหลัก
        </a>

    </div>

    <!-- BGM -->
    <script src="services/js/bgm.js"></script>
</body>
</html>