<?php
// เริ่มต้น Session เพื่อให้สามารถเข้าถึงและล้างข้อมูลได้
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. ล้างค่าตัวแปรทั้งหมดใน Session
$_SESSION = array();

// 2. ถ้าต้องการล้าง Session Cookie ที่เก็บใน Browser ด้วย (เพื่อความปลอดภัยสูงสุด)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. ทำลาย Session ทิ้ง
session_destroy();

// 4. เด้งผู้ใช้กลับไปที่หน้าเข้าสู่ระบบ
header("Location: login.php");
exit;
?>