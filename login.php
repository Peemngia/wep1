<?php 
session_start(); 
if (isset($_SESSION["user_id"])) { header("Location: home.php"); exit; }
require_once __DIR__ . '/_settings.php'; 
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $siteName ?> - เข้าสู่ระบบ / สมัครสมาชิก</title>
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
    
    <!-- Google Fonts -->
    <link href="services/vendor/fonts.css" rel="stylesheet">

<style>
/* ============================================
   BASE & BACKGROUND
   ============================================ */
:root {
    --auth-primary: #7c3aed; /* สีม่วงตามภาพ */
    --auth-hover: #6d28d9;
    --auth-bg: rgba(255, 255, 255, 0.95);
    --text-dark: #1e1e2d;
    --text-muted: #8a92a6;
    --border-color: #e2e8f0;
    --input-bg: #f8fafc;
}

* { box-sizing: border-box; }
body {
    font-family: 'Prompt', 'Kanit', sans-serif;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-image: url('https://img1.pic.in.th/images/-8e042de33e6ceb682.png');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    position: relative;
}

/* พื้นหลังเบลอๆ สีเทาๆ เพื่อให้เห็นการ์ดชัดขึ้น */
body::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.4);
    backdrop-filter: blur(8px);
    z-index: 1;
}

/* ============================================
   AUTH CARD (กล่องล็อกอิน)
   ============================================ */
.auth-card {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 440px;
    background: var(--auth-bg);
    border-radius: 24px;
    padding: 40px 32px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    animation: slideUp 0.4s ease-out;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ปุ่มปิด (X) */
.btn-close-modal {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #f1f5f9;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-close-modal:hover { background: #e2e8f0; color: #0f172a; }

/* ไอคอนกล่อง 3D ด้านบน */
.auth-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, #a855f7, #7c3aed);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 20px -5px rgba(124, 58, 237, 0.5);
}
.auth-icon i {
    font-size: 2rem;
    color: #fff;
}

/* หัวข้อ */
.auth-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-dark);
    text-align: center;
    margin-bottom: 24px;
    font-family: 'Kanit', sans-serif;
}

/* ============================================
   TABS (ปุ่มสลับ เข้าสู่ระบบ / สมัครสมาชิก)
   ============================================ */
.auth-tabs {
    display: flex;
    background: #f1f5f9;
    border-radius: 12px;
    padding: 4px;
    margin-bottom: 28px;
}
.auth-tab {
    flex: 1;
    padding: 10px;
    text-align: center;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text-muted);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    background: transparent;
}
.auth-tab.active {
    background: #fff;
    color: var(--text-dark);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* ============================================
   FORM ELEMENTS
   ============================================ */
.form-group {
    margin-bottom: 20px;
    text-align: left;
}
.form-label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 8px;
}
.input-wrapper {
    position: relative;
}
.input-wrapper i.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 1rem;
}
.input-wrapper .toggle-password {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 1rem;
    cursor: pointer;
    transition: color 0.2s;
}
.input-wrapper .toggle-password:hover { color: var(--auth-primary); }

.form-control {
    width: 100%;
    padding: 14px 16px 14px 44px;
    border: 1.5px solid var(--border-color);
    border-radius: 10px;
    background: var(--input-bg);
    font-family: 'Prompt', sans-serif;
    font-size: 0.95rem;
    color: var(--text-dark);
    transition: all 0.2s ease;
}
.form-control:focus {
    border-color: var(--auth-primary);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
    outline: none;
}
.form-control::placeholder {
    color: #a0aec0;
    font-weight: 300;
}

/* ============================================
   BUTTONS & LINKS
   ============================================ */
.btn-auth {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    background: var(--auth-primary);
    color: #fff;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 10px;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
}
.btn-auth:hover {
    background: var(--auth-hover);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(124, 58, 237, 0.4);
}
.btn-auth:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.auth-links {
    margin-top: 20px;
    text-align: center;
    font-size: 0.85rem;
    color: var(--text-muted);
}
.auth-links a {
    color: var(--auth-primary);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}
.auth-links a:hover { color: var(--auth-hover); text-decoration: underline; }

/* Honeypot */
.hp { position: absolute; left: -9999px; top: -9999px; width:1px; height:1px; overflow:hidden; }

/* Responsive */
@media (max-width: 480px) {
    .auth-card { padding: 30px 20px; border-radius: 20px; margin: 16px; }
    .auth-title { font-size: 1.3rem; }
}
</style>
    <link rel="stylesheet" href="services/styles/premium.css">
</head>
<body>

<!-- ====== AUTH CARD ====== -->
<div class="auth-card">
    
    <!-- ปุ่มปิด กลับหน้าแรก -->
    <a href="home.php" class="btn-close-modal"><i class="fa-solid fa-xmark"></i></a>

    <!-- ไอคอน -->
    <div class="auth-icon">
        <i class="fa-solid fa-cube"></i>
    </div>

    <!-- หัวข้อ (จะเปลี่ยนตาม Tab) -->
    <h2 class="auth-title" id="authTitle">เข้าสู่ระบบบัญชีร้าน</h2>

    <!-- Tabs -->
    <div class="auth-tabs">
        <button class="auth-tab active" id="tab-login" onclick="switchTab('login')">เข้าสู่ระบบ</button>
        <button class="auth-tab" id="tab-register" onclick="switchTab('register')">สมัครสมาชิกใหม่</button>
    </div>

    <!-- Honeypot (ซ่อนไว้กันบอท) -->
    <div class="hp" aria-hidden="true">
        <input type="text" id="middle_name" name="middle_name" autocomplete="off" tabindex="-1" />
    </div>

    <!-- ================= FORM: LOGIN ================= -->
    <form id="form-login">
        <div class="form-group">
            <label class="form-label">ชื่อผู้ใช้ / อีเมล</label>
            <div class="input-wrapper">
                <i class="fa-duotone fa-user input-icon"></i>
                <input type="text" id="login_user" class="form-control" placeholder="กรอกชื่อผู้ใช้หรืออีเมล" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">รหัสผ่าน</label>
            <div class="input-wrapper">
                <i class="fa-duotone fa-lock input-icon"></i>
                <input type="password" id="login_pass" class="form-control" placeholder="กรอกรหัสผ่าน" required>
                <i class="fa-duotone fa-eye-slash toggle-password" onclick="togglePassword('login_pass', this)"></i>
            </div>
        </div>

        <div style="text-align: right; margin-bottom: 12px;">
            <a href="forgot_password.php" style="font-size: 0.8rem; color: var(--auth-primary); text-decoration: none;">ลืมรหัสผ่าน?</a>
        </div>

        <button type="submit" class="btn-auth" id="btn-login-submit">
            <i class="fa-duotone fa-arrow-right-to-bracket"></i> เข้าสู่ระบบ
        </button>
    </form>

    <!-- ================= FORM: REGISTER ================= -->
    <form id="form-register" style="display: none;">
        <div class="form-group">
            <label class="form-label">ชื่อผู้ใช้</label>
            <div class="input-wrapper">
                <i class="fa-duotone fa-user input-icon"></i>
                <input type="text" id="reg_user" class="form-control" placeholder="ภาษาอังกฤษ อย่างน้อย 3 ตัวอักษร" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">อีเมล (ไม่บังคับ หากไม่กรอกจะกู้บัญชีทางอีเมลไม่ได้)</label>
            <div class="input-wrapper">
                <i class="fa-duotone fa-envelope input-icon"></i>
                <input type="email" id="reg_email" class="form-control" placeholder="example@email.com (ถ้ามี)">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">รหัสผ่าน</label>
            <div class="input-wrapper">
                <i class="fa-duotone fa-lock input-icon"></i>
                <input type="password" id="reg_pass" class="form-control" placeholder="อย่างน้อย 6 ตัวอักษร" required>
                <i class="fa-duotone fa-eye-slash toggle-password" onclick="togglePassword('reg_pass', this)"></i>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">ยืนยันรหัสผ่าน</label>
            <div class="input-wrapper">
                <i class="fa-duotone fa-shield-check input-icon"></i>
                <input type="password" id="reg_confirm_pass" class="form-control" placeholder="ยืนยันรหัสผ่านอีกครั้ง" required>
            </div>
        </div>

        <button type="submit" class="btn-auth" id="btn-register-submit">
            <i class="fa-duotone fa-user-plus"></i> สมัครสมาชิก
        </button>
    </form>

</div>

<!-- ====== JAVASCRIPT LOGIC ====== -->
<script>
    // ฟังก์ชันสลับ Tab
    function switchTab(tab) {
        if (tab === 'login') {
            document.getElementById('tab-login').classList.add('active');
            document.getElementById('tab-register').classList.remove('active');
            document.getElementById('form-login').style.display = 'block';
            document.getElementById('form-register').style.display = 'none';
            document.getElementById('authTitle').innerText = 'เข้าสู่ระบบบัญชีร้าน';
        } else {
            document.getElementById('tab-register').classList.add('active');
            document.getElementById('tab-login').classList.remove('active');
            document.getElementById('form-login').style.display = 'none';
            document.getElementById('form-register').style.display = 'block';
            document.getElementById('authTitle').innerText = 'สร้างบัญชีร้านของคุณ';
        }
    }

    // ตรวจสอบ URL parameter (ถ้าเข้าจากปุ่ม "สมัครสมาชิก" ให้เปิดแท็บสมัครเลย)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab') === 'register') {
        switchTab('register');
    }

    // ฟังก์ชันซ่อน/แสดงรหัสผ่าน
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }

    // ================= LOGIN AJAX =================
    $('#form-login').on('submit', function(e) {
        e.preventDefault();
        var u = $('#login_user').val().trim();
        var p = $('#login_pass').val().trim();
        var hp = $('#middle_name').val(); // Honeypot

        if (!u || !p) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'กรุณากรอกข้อมูลให้ครบ', showConfirmButton: false, timer: 3000 });
            return;
        }
        if (hp) return; // ถ้าเป็นบอทให้หยุด

        var btn = $('#btn-login-submit');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังเข้าสู่ระบบ...');

        var formData = new FormData();
        formData.append('user', u);
        formData.append('pass', p);

        $.ajax({
            type: 'POST',
            url: 'services/login.php',
            data: formData,
            contentType: false,
            processData: false,
        }).done(function(res) {
            if (res.status == "success") {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'เข้าสู่ระบบสำเร็จ!', showConfirmButton: false, timer: 1500 });
                setTimeout(() => { window.location.href = 'home.php'; }, 1500);
            } else {
                Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: res.message, showConfirmButton: false, timer: 3000 });
                btn.prop('disabled', false).html('<i class="fa-duotone fa-arrow-right-to-bracket"></i> เข้าสู่ระบบ');
            }
        }).fail(() => {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', showConfirmButton: false, timer: 3000 });
            btn.prop('disabled', false).html('<i class="fa-duotone fa-arrow-right-to-bracket"></i> เข้าสู่ระบบ');
        });
    });

    // ================= REGISTER AJAX =================
    $('#form-register').on('submit', function(e) {
        e.preventDefault();
        var u = $('#reg_user').val().trim();
        var email = $('#reg_email').val().trim();
        var p = $('#reg_pass').val().trim();
            var cp = $('#reg_confirm_pass').val().trim();

        if (!u || !p || !cp) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'กรุณากรอกชื่อผู้ใช้และรหัสผ่านให้ครบ', showConfirmButton: false, timer: 3000 });
            return;
        }
        if (p !== cp) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'รหัสผ่านไม่ตรงกัน', showConfirmButton: false, timer: 3000 });
            return;
        }

        var btn = $('#btn-register-submit');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังสมัครสมาชิก...');

        var formData = new FormData();
        formData.append('user', u);
        formData.append('email', email);
        formData.append('pass', p);
        formData.append('pass2', cp);

        // ส่งข้อมูลไปที่ services/register.php (คุณต้องแน่ใจว่ามีไฟล์นี้)
        $.ajax({
            type: 'POST',
            url: 'services/register.php', 
            data: formData,
            contentType: false,
            processData: false,
        }).done(function(res) {
            if (res.status == "success") {
                Swal.fire({ icon: 'success', title: 'สมัครสมาชิกสำเร็จ!', text: 'กรุณาเข้าสู่ระบบ', confirmButtonText: 'ตกลง' }).then(() => {
                    switchTab('login'); // สลับไปหน้า Login อัตโนมัติ
                    $('#reg_user, #reg_email, #reg_pass, #reg_confirm_pass').val(''); // ล้างค่า
                });
            } else {
                Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: res.message });
            }
        }).fail(() => {
            Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้' });
        }).always(() => {
            btn.prop('disabled', false).html('<i class="fa-duotone fa-user-plus"></i> สมัครสมาชิก');
        });
    });
</script>

<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>
