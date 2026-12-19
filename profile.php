<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/db.php';

$users = json_read('users.json');
$currentUser = null;
foreach ($users as $u) {
    if ($u['id'] == $_SESSION['user_id']) { $currentUser = $u; break; }
}
if (!$currentUser) { session_destroy(); header('Location: login.php'); exit; }

$balance    = isset($currentUser['balance']) ? $currentUser['balance'] : 0;
$avatar_url = isset($currentUser['avatar_url']) && $currentUser['avatar_url'] ? $currentUser['avatar_url'] : '';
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
    <title>โปรไฟล์ - <?= htmlspecialchars($siteName) ?></title>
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
   PROFILE PAGE UI
   ============================================ */
.page-header { text-align: center; margin: 40px 0 30px; position: relative; z-index: 1; }
.page-title { font-family: 'Space Grotesk', 'Kanit', sans-serif; font-size: 2.2rem; font-weight: 800; color: var(--text); margin-bottom: 8px; letter-spacing: -0.03em; }
.page-subtitle { font-size: 1rem; color: var(--text-soft); }

.card-glass {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.95);
    border-radius: var(--r-xl);
    padding: 30px;
    box-shadow: var(--shadow-lg);
    position: relative;
    z-index: 1;
}

/* Avatar */
.avatar-wrap {
    width: 110px; height: 110px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--main), var(--sub));
    padding: 3px; /* Creates a ring effect */
    box-shadow: 0 10px 25px rgba(var(--main-rgb), 0.4);
    margin: 0 auto 16px;
    position: relative;
}
.avatar-inner {
    width: 100%; height: 100%;
    border-radius: 50%;
    background: #fff;
    overflow: hidden;
    display: flex; align-items: center; justify-content: center;
    font-size: 3rem; color: var(--main);
}
.avatar-inner img { width: 100%; height: 100%; object-fit: cover; }

/* User Info */
.user-name { font-family: 'Space Grotesk', 'Kanit', sans-serif; font-size: 1.4rem; font-weight: 700; color: var(--text); margin-bottom: 4px; }
.user-email { font-size: 0.9rem; color: var(--text-mute); margin-bottom: 24px; }

/* Balance Box */
.balance-box {
    background: linear-gradient(135deg, var(--main-10), var(--main-20));
    border: 1px solid var(--main-30);
    border-radius: var(--r-lg);
    padding: 20px;
    text-align: center;
    margin-bottom: 24px;
    box-shadow: 0 8px 20px -10px rgba(var(--main-rgb), 0.3);
}
.balance-label { font-size: 0.8rem; font-weight: 600; color: var(--text-soft); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
.balance-val { font-family: 'Space Grotesk', sans-serif; font-size: 2rem; font-weight: 800; color: var(--main); line-height: 1; }

/* Info List */
.info-row { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed var(--line-strong); font-size: 0.95rem; }
.info-row:last-child { border-bottom: none; }
.info-label { color: var(--text-soft); font-weight: 500; }
.info-value { font-weight: 700; color: var(--text); }

/* Buttons */
.btn-action {
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
    padding: 12px; border-radius: var(--r-md); font-weight: 600; font-size: 0.9rem; text-decoration: none; transition: all 0.3s var(--ease);
}
.btn-action i { font-size: 1.2rem; }
.btn-primary-action {
    background: linear-gradient(135deg, var(--main), var(--sub)); color: #fff !important;
    box-shadow: 0 8px 20px -6px var(--main-50); border: none;
}
.btn-primary-action:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -6px var(--main-50); }

.btn-outline-action {
    background: #fff; color: var(--text) !important;
    border: 1px solid var(--line-strong);
}
.btn-outline-action:hover { border-color: var(--main); color: var(--main) !important; transform: translateY(-2px); }

/* Tabs */
.tab-nav { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; }
.tab-btn {
    border: 1px solid var(--line-strong); background: #fff; color: var(--text-soft);
    border-radius: var(--r-full); padding: 10px 20px; font-family: 'Kanit', sans-serif;
    font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s var(--ease);
    display: inline-flex; align-items: center; gap: 8px;
}
.tab-btn:hover { background: var(--main-10); border-color: var(--main-30); color: var(--main); }
.tab-btn.active {
    background: linear-gradient(135deg, var(--main), var(--sub)); color: #fff;
    border-color: transparent; box-shadow: 0 8px 20px rgba(var(--main-rgb), 0.35);
}

/* Forms */
.form-label { font-weight: 600; font-size: 0.9rem; color: var(--text); margin-bottom: 8px; }
.form-control {
    border: 1.5px solid var(--line-strong); border-radius: var(--r-sm);
    padding: 12px 16px; font-family: 'Kanit', sans-serif; font-size: 0.95rem; color: var(--text);
    background: #f8fafc; transition: all 0.2s;
}
.form-control:focus {
    border-color: var(--main); background: #fff;
    box-shadow: 0 0 0 4px var(--main-10); outline: none;
}
.btn-save {
    background: linear-gradient(135deg, var(--main), var(--sub)); color: #fff !important;
    border: none; border-radius: var(--r-sm); padding: 12px 24px; font-weight: 600;
    font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px;
    box-shadow: 0 6px 16px -6px var(--main-50); transition: all 0.3s;
}
.btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -6px var(--main-50); }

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
    .card-glass { padding: 20px; border-radius: var(--r-lg); }
    .page-title { font-size: 1.6rem; }
    .tab-btn { padding: 8px 14px; font-size: 0.85rem; flex: 1; justify-content: center; }
    .balance-val { font-size: 1.6rem; }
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
                    <?php if ($avatar_url): ?>
                    <img src="<?= htmlspecialchars($avatar_url) ?>" alt="me">
                    <?php else: ?>
                    <div class="avatar-icon"><i class="fa-solid fa-user"></i></div>
                    <?php endif; ?>
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                </a>
                <a href="logout.php" class="nav-btn-ghost" style="color:#dc2626 !important; border-color: #fecaca; background: #fef2f2; padding: 9px 18px; border-radius: 999px; text-decoration:none; font-weight:600; font-size:0.85rem;">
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
<div class="container" style="max-width:1000px; padding-bottom: 60px;">
    
    <div class="page-header" data-aos="fade-down">
        <h1 class="page-title"><i class="fa-duotone fa-user" style="color:var(--main); margin-right:10px;"></i> โปรไฟล์ของฉัน</h1>
        <p class="page-subtitle">จัดการข้อมูลส่วนตัวและความปลอดภัยของบัญชีคุณ</p>
    </div>

    <div class="row g-4" data-aos="fade-up">
        <!-- Left: Profile Card -->
        <div class="col-12 col-md-4">
            <div class="card-glass text-center h-100">
                <div class="avatar-wrap">
                    <div class="avatar-inner">
                        <?php if ($avatar_url): ?>
                            <img src="<?= htmlspecialchars($avatar_url) ?>" onerror="this.style.display='none';this.parentElement.innerHTML='<i class=\'fa-duotone fa-user\'></i>';" alt="avatar">
                        <?php else: ?>
                            <i class="fa-duotone fa-user"></i>
                        <?php endif; ?>
                    </div>
                </div>
                
                <h2 class="user-name"><?= htmlspecialchars($currentUser['username']) ?></h2>
                <div class="user-email"><?= htmlspecialchars($currentUser['email']) ?></div>

                <div class="balance-box">
                    <div class="balance-label"><i class="fa-duotone fa-coins"></i> ยอดเงินคงเหลือ</div>
                    <div class="balance-val">฿<?= number_format($balance, 2) ?></div>
                </div>

                <div class="mb-4">
                    <div class="info-row">
                        <span class="info-label"><i class="fa-duotone fa-id-badge"></i> ID</span>
                        <span class="info-value">#<?= $currentUser['id'] ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fa-duotone fa-calendar"></i> สมัครเมื่อ</span>
                        <span class="info-value"><?= date('d/m/Y', strtotime($currentUser['created_at'])) ?></span>
                    </div>
                </div>

                <div class="row g-2 mt-auto">
                    <div class="col-6">
                        <a href="history.php" class="btn-action btn-primary-action">
                            <i class="fa-duotone fa-clock-rotate-left"></i> ประวัติ
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="angpao.php" class="btn-action btn-outline-action">
                            <i class="fa-duotone fa-wallet"></i> เติมเงิน
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Edit Panel -->
        <div class="col-12 col-md-8">
            <!-- Tabs -->
            <div class="tab-nav">
                <button class="tab-btn active" onclick="showTab('tab-avatar', this)"><i class="fa-duotone fa-image"></i> รูปโปรไฟล์</button>
                <button class="tab-btn" onclick="showTab('tab-info', this)"><i class="fa-duotone fa-pen"></i> ข้อมูลส่วนตัว</button>
                <button class="tab-btn" onclick="showTab('tab-pass', this)"><i class="fa-duotone fa-lock"></i> รหัสผ่าน</button>
            </div>

            <!-- Avatar Tab -->
            <div id="tab-avatar" class="tab-pane">
                <div class="card-glass">
                    <div class="mb-4">
                        <h3 style="font-size:1.1rem; font-weight:700; color:var(--text);"><i class="fa-duotone fa-image" style="color:var(--main);"></i> เปลี่ยนรูปโปรไฟล์</h3>
                    </div>
                    <form id="avatarForm">
                        <div class="mb-4">
                            <label class="form-label">ลิงก์รูปภาพใหม่ (URL)</label>
                            <input type="url" class="form-control" id="avatar_url" value="<?= htmlspecialchars($avatar_url) ?>" placeholder="https://example.com/image.jpg">
                            <div class="form-text mt-2" style="font-size:0.8rem; color:var(--text-mute);">วางลิงก์รูปภาพที่ต้องการใช้เป็นรูปโปรไฟล์</div>
                        </div>
                        <button type="submit" class="btn-save">
                            <i class="fa-duotone fa-check"></i> บันทึกรูปโปรไฟล์
                        </button>
                    </form>
                </div>
            </div>

            <!-- Edit Info Tab -->
            <div id="tab-info" class="tab-pane" style="display:none;">
                <div class="card-glass">
                    <div class="mb-4">
                        <h3 style="font-size:1.1rem; font-weight:700; color:var(--text);"><i class="fa-duotone fa-pen" style="color:var(--main);"></i> แก้ไขข้อมูลส่วนตัว</h3>
                    </div>
                    <form id="editProfileForm">
                        <div class="mb-3">
                            <label class="form-label">ชื่อผู้ใช้</label>
                            <input type="text" class="form-control" id="new_username" value="<?= htmlspecialchars($currentUser['username']) ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">อีเมล</label>
                            <input type="email" class="form-control" id="new_email" value="<?= htmlspecialchars($currentUser['email']) ?>" placeholder="อีเมล">
                        </div>
                        <button type="submit" class="btn-save">
                            <i class="fa-duotone fa-save"></i> บันทึกการเปลี่ยนแปลง
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password Tab -->
            <div id="tab-pass" class="tab-pane" style="display:none;">
                <div class="card-glass">
                    <div class="mb-4">
                        <h3 style="font-size:1.1rem; font-weight:700; color:var(--text);"><i class="fa-duotone fa-lock" style="color:var(--main);"></i> เปลี่ยนรหัสผ่าน</h3>
                    </div>
                    <form id="changePasswordForm">
                        <div class="mb-3">
                            <label class="form-label">รหัสผ่านเก่า</label>
                            <input type="password" class="form-control" id="current_pass" placeholder="กรอกรหัสผ่านปัจจุบัน">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">รหัสผ่านใหม่</label>
                            <input type="password" class="form-control" id="new_pass" placeholder="อย่างน้อย 6 ตัวอักษร">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
                            <input type="password" class="form-control" id="confirm_pass" placeholder="กรอกรหัสผ่านใหม่อีกครั้ง">
                        </div>
                        <button type="submit" class="btn-save">
                            <i class="fa-duotone fa-key"></i> เปลี่ยนรหัสผ่าน
                        </button>
                    </form>
                </div>
            </div>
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
    document.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(id).style.display = 'block';
    btn.classList.add('active');
}

// ----------------------------------------------------
// ระบบ AJAX (เหมือนเดิม 100% เพียงแค่เปลี่ยน Toast)
// ----------------------------------------------------

// เปลี่ยนรูปโปรไฟล์
$('#avatarForm').on('submit', function(e) {
    e.preventDefault();
    var url = $('#avatar_url').val().trim();
    var btn = $(this).find('button[type=submit]');
    
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังบันทึก...');
    
    $.post('services/profile.php', { action: 'update_avatar', avatar_url: url }, function(res) {
        if (res.status === 'success') {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message, showConfirmButton: false, timer: 2500, timerProgressBar: true });
            setTimeout(() => location.reload(), 1000);
        } else {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: res.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
            btn.prop('disabled', false).html('<i class="fa-duotone fa-check"></i> บันทึกรูปโปรไฟล์');
        }
    }, 'json').fail(() => {
        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        btn.prop('disabled', false).html('<i class="fa-duotone fa-check"></i> บันทึกรูปโปรไฟล์');
    });
});

// แก้ไขข้อมูล
$('#editProfileForm').on('submit', function(e) {
    e.preventDefault();
    var username = $('#new_username').val().trim();
    var email    = $('#new_email').val().trim();
    if (!username || !email) {
        Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'กรุณากรอกข้อมูลให้ครบ', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        return;
    }
    
    var btn = $(this).find('button[type=submit]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังบันทึก...');
    
    $.post('services/profile.php', { action: 'edit', username: username, email: email }, function(res) {
        Swal.fire({ toast: true, position: 'top-end', icon: res.status === 'success' ? 'success' : 'error', title: res.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
        btn.prop('disabled', false).html('<i class="fa-duotone fa-save"></i> บันทึกการเปลี่ยนแปลง');
    }, 'json').fail(function() {
        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        btn.prop('disabled', false).html('<i class="fa-duotone fa-save"></i> บันทึกการเปลี่ยนแปลง');
    });
});

// เปลี่ยนรหัสผ่าน
$('#changePasswordForm').on('submit', function(e) {
    e.preventDefault();
    var curr = $('#current_pass').val().trim();
    var np   = $('#new_pass').val().trim();
    var cp   = $('#confirm_pass').val().trim();
    
    if (!curr || !np || !cp) {
        Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'กรุณากรอกข้อมูลให้ครบ', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        return;
    }
    if (np !== cp) {
        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'รหัสผ่านใหม่ไม่ตรงกัน', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        return;
    }
    if (np.length < 6) {
        Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'รหัสผ่านต้องมีอย่างน้อย 6 ตัว', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        return;
    }
    
    var btn = $(this).find('button[type=submit]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังดำเนินการ...');
    
    $.post('services/profile.php', { action: 'change_password', current_pass: curr, new_pass: np }, function(res) {
        if (res.status === 'success') {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
            $('#changePasswordForm')[0].reset();
        } else {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: res.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
        }
        btn.prop('disabled', false).html('<i class="fa-duotone fa-key"></i> เปลี่ยนรหัสผ่าน');
    }, 'json').fail(function() {
        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        btn.prop('disabled', false).html('<i class="fa-duotone fa-key"></i> เปลี่ยนรหัสผ่าน');
    });
});
</script>
<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>