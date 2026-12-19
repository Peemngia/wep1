<?php 
session_start(); 
require_once __DIR__ . '/_settings.php'; 

// ระบบ Router สำหรับเรียกหน้าเว็บ
if (isset($_GET['pages']) && !empty($_GET['pages'])) {
    // ใช้ basename ป้องกัน Directory Traversal (ความปลอดภัย)
    $page = basename($_GET['pages']); 
    $file = __DIR__ . '/' . $page . '.php';

    // ตรวจสอบว่าไฟล์มีอยู่จริง และไม่ใช่ไฟล์ index ตัวมันเอง
    if (file_exists($file) && $page !== 'index') {
        require_once $file;
        exit(); // หยุดการทำงานของหน้า Welcome ด้านล่าง และแสดงผลแค่ไฟล์ที่เรียก
    } else {
        // หากไม่พบไฟล์ที่เรียก สามารถปรับแต่งหน้า 404 ตรงนี้ได้
        echo "<div style='text-align:center; margin-top: 100px; font-family: sans-serif;'><h1>404 - ไม่พบหน้าเว็บที่คุณต้องการ</h1><a href='/' style='color: #39c3fe; text-decoration: none;'>&larr; กลับหน้าแรก</a></div>";
        exit();
    }
}

$shopInfo = isset($shopInfo) ? $shopInfo : $siteName . ' บริการออนไลน์ครบวงจร';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta property="og:title" content="<?= $siteName ?> - ยินดีต้อนรับ">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= $_SERVER['SERVER_NAME'] ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta property="og:image" content="<?= $siteLogo ?>">
    <meta property="og:description" content="<?= $shopInfo ?>">

    <title><?= $siteName ?></title>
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

    --main-05: rgba(var(--main-rgb), 0.05);
    --main-10: rgba(var(--main-rgb), 0.10);
    --main-20: rgba(var(--main-rgb), 0.20);
    --main-50: rgba(var(--main-rgb), 0.50);

    --r-lg: 26px;
    --r-xl: 34px;
    --r-full: 999px;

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
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
        radial-gradient(ellipse 1400px 900px at 50% 50%,
            rgba(255, 255, 255, 0.60) 0%,
            rgba(255, 255, 255, 0.75) 55%,
            rgba(243, 246, 251, 0.85) 100%),
        radial-gradient(ellipse 900px 500px at 15% 0%, rgba(var(--main-rgb), 0.15), transparent 60%),
        radial-gradient(ellipse 800px 500px at 85% 100%, rgba(var(--sub-rgb), 0.15), transparent 60%);
    pointer-events: none;
    z-index: 0;
}

::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, var(--main), var(--sub));
    border-radius: 100px;
}

/* ============================================
   WELCOME CARD (Glassmorphism)
   ============================================ */
.welcome-container {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 700px;
    padding: 20px;
}

.welcome-card {
    background: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(24px) saturate(180%);
    -webkit-backdrop-filter: blur(24px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.9);
    border-radius: var(--r-xl);
    padding: 56px 40px;
    text-align: center;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
}

/* ลวดลายแสงจางๆ ด้านหลังการ์ด */
.welcome-card::before {
    content: '';
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle at center, rgba(var(--main-rgb), 0.08) 0%, transparent 60%);
    pointer-events: none;
    z-index: -1;
}

/* ============================================
   โลโก้ลอย (FIXED ANIMATION)
   ============================================ */
@keyframes floatingLogoAnim {
    0% { transform: translateY(0px) !important; }
    50% { transform: translateY(-20px) !important; }
    100% { transform: translateY(0px) !important; }
}

.welcome-logo {
    max-width: 180px;
    height: auto;
    margin-bottom: 24px;
    filter: drop-shadow(0 12px 24px rgba(var(--main-rgb), 0.3));
    
    /* บังคับให้ลอยด้วย !important */
    animation: floatingLogoAnim 3.5s ease-in-out infinite !important; 
    display: inline-block; /* สำคัญมาก เพื่อให้ transform ทำงาน */
    will-change: transform; /* เพิ่มประสิทธิภาพการขยับ */
}

.welcome-title {
    font-family: 'Space Grotesk', 'Kanit', sans-serif;
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 800;
    margin: 0 0 12px;
    letter-spacing: -0.03em;
    background: linear-gradient(135deg, var(--main), var(--sub));
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.welcome-subtitle {
    font-size: 1.1rem;
    color: var(--text-soft);
    margin-bottom: 40px;
    font-weight: 500;
}

/* ============================================
   BUTTONS
   ============================================ */
.btn-group-custom {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-welcome {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 16px 32px;
    border-radius: var(--r-full);
    font-size: 1rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s var(--ease);
    width: 100%;
    max-width: 240px;
}

.btn-welcome i {
    font-size: 1.2rem;
    transition: transform 0.3s;
}

/* Primary Button (Login) */
.btn-primary-custom {
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff !important;
    box-shadow: 0 10px 24px -8px rgba(var(--main-rgb), 0.6);
}
.btn-primary-custom i { color: #fff !important; }
.btn-primary-custom:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 32px -8px rgba(var(--main-rgb), 0.8);
}
.btn-primary-custom:hover i { transform: translateX(4px); }

/* Secondary Button (Shop) */
.btn-secondary-custom {
    background: #fff;
    color: var(--text) !important;
    border: 1px solid rgba(0,0,0,0.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.btn-secondary-custom i { color: var(--main) !important; }
.btn-secondary-custom:hover {
    background: var(--main-05);
    border-color: var(--main-20);
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(var(--main-rgb), 0.15);
    color: var(--main) !important;
}
.btn-secondary-custom:hover i { transform: translateY(-2px); }

/* ============================================
   FOOTER (Copyright)
   ============================================ */
.copyright-text {
    position: absolute;
    bottom: 24px;
    left: 0;
    width: 100%;
    text-align: center;
    font-size: 0.85rem;
    color: var(--text-mute);
    z-index: 1;
}

/* Responsive */
@media (max-width: 576px) {
    .welcome-card { padding: 40px 24px; }
    .btn-welcome { max-width: 100%; }
    .copyright-text { position: relative; bottom: 0; margin-top: 30px; padding-bottom: 20px; }
    body { align-items: flex-start; padding-top: 40px; }
}
</style>
    <link rel="stylesheet" href="services/styles/premium.css">
</head>
<body>

    <!-- Main Container -->
    <div class="welcome-container" data-aos="zoom-in" data-aos-duration="800">
        <div class="welcome-card">
            
            <!-- โลโก้ร้าน (ลอยแน่นอน) -->
            <img src="<?= $siteLogo ?>" class="welcome-logo" alt="<?= $siteName ?>">
            
            <!-- ชื่อร้าน (Gradient) -->
            <h1 class="welcome-title"><?= $siteName ?></h1>
            
            <!-- คำอธิบาย -->
            <p class="welcome-subtitle"></p>
            
            <!-- ปุ่มกด -->
            <div class="btn-group-custom">
                <!-- ปุ่มเข้าสู่ระบบ -->
                <a href="?pages=login" class="btn-welcome btn-primary-custom">
                    <i class="fa-duotone fa-right-to-bracket"></i> เข้าสู่ระบบ
                </a>
                
                <!-- ปุ่มเยี่ยมชมสินค้า -->
                <a href="?pages=home" class="btn-welcome btn-secondary-custom">
                    <i class="fa-duotone fa-store"></i> เยี่ยมชมร้านค้า
                </a>
            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="copyright-text">
        <p class="mb-0">
            <i class="fa-regular fa-copyright text-main"></i> 
            <?= date('Y') ?> <?= $siteName ?>. All rights reserved.
        </p>
    </div>

    <!-- Scripts -->
    <script>
        AOS.init({ once: true, duration: 800, easing: 'ease-out-cubic' });
    </script>
    <script src="services/js/obfuscateds1.js"></script>
    <script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>