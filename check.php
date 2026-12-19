<?php
// ไฟล์สำหรับเช็คปัญหา (Diagnostic)
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบตรวจสอบ (Diagnostic Check)</title>
    <style>
        body { font-family: 'Kanit', sans-serif; background: #f1f5f9; padding: 20px; }
        .box { background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .box h2 { margin-top: 0; color: #1e293b; font-size: 1.2rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .success { color: #16a34a; font-weight: bold; }
        .error { color: #dc2626; font-weight: bold; }
        
        /* ==========================================
           ตรวจสอบที่ 1: อนิเมชันโลโก้
           ========================================== */
        @keyframes floatTest {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-30px); }
            100% { transform: translateY(0px); }
        }
        .test-logo {
            width: 100px;
            height: 100px;
            background: #3b82f6;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            animation: floatTest 2s ease-in-out infinite !important;
            margin: 30px auto;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>1. ตรวจสอบอนิเมชัน (Logo Floating)</h2>
        <p>ถ้าสี่เหลี่ยมสีฟ้าด้านล่าง <b>ขยับขึ้นลง</b> แสดงว่า CSS อนิเมชันทำงานปกติดี (ถ้าในหน้า Home ไม่ขยับแสดงว่าโค้ดในหน้า Home มีอะไรไปทับมัน)</p>
        <div class="test-logo">TEST</div>
    </div>

    <div class="box">
        <h2>2. ตรวจสอบการโหลดไฟล์</h2>
        <?php
        $files = [
            'services/styles/theme.css',
            'services/styles/styles.css',
            'services/js/bgm.js'
        ];
        foreach ($files as $f) {
            if (file_exists($f)) {
                echo "<p><span class='success'>[OK]</span> พบไฟล์: <code>$f</code></p>";
            } else {
                echo "<p><span class='error'>[ERROR]</span> หาไฟล์ไม่พบ: <code>$f</code> (เช็คโฟลเดอร์ด้วยว่าวางถูกที่หรือไม่)</p>";
            }
        }
        ?>
    </div>

    <div class="box">
        <h2>3. ตรวจสอบระบบเพลง (YouTube API)</h2>
        <p>ถ้ากดปุ่มด้านล่างแล้วเพลงดัง แสดงว่า ID เพลง <code>bpsv7kY0zTc</code> สามารถเล่นได้ปกติ (ปัญหาอาจจะอยู่ที่เบราว์เซอร์บล็อกเสียงอัตโนมัติในหน้า Home)</p>
        
        <!-- ปุ่มสำหรับเล่นเพลง -->
        <button id="playTest" style="padding: 10px 20px; background: #8b5cf6; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">
            ▶ กดเพื่อทดสอบเปิดเพลง
        </button>

        <!-- ซ่อน Iframe ไว้สุดขอบจอ ไม่ให้เห็น MP4 -->
        <div style="position: fixed; bottom: 0; left: 0; width: 1px; height: 1px; opacity: 0.01; pointer-events: none; z-index: -9999; overflow: hidden;">
            <iframe id="ytPlayer" width="200" height="200" src="https://www.youtube.com/embed/bpsv7kY0zTc?enablejsapi=1&autoplay=0" frameborder="0" allow="autoplay"></iframe>
        </div>
    </div>

    <script>
        // สคริปต์สำหรับควบคุมปุ่มกดเพลง
        document.getElementById('playTest').addEventListener('click', function() {
            var iframe = document.getElementById('ytPlayer');
            // สั่งให้ Iframe เล่นวิดีโอ
            iframe.contentWindow.postMessage('{"event":"command","func":"playVideo","args":""}', '*');
            this.innerText = "🎵 กำลังเล่นเพลง...";
            this.style.background = "#16a34a";
        });
    </script>

</body>
</html>