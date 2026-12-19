<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Music System</title>
    <link rel="stylesheet" href="services/styles/theme.css">
        <link rel="stylesheet" href="services/styles/responsive.css">
    <link rel="stylesheet" href="services/styles/premium.css">
</head>
<body style="background: #eee; text-align: center; padding-top: 50px;">

    <h3>Music Player Status</h3>
    
    <button id="startBtn" style="padding: 15px; font-size: 16px; background: orange; cursor: pointer; border: none; border-radius: 5px;">
        1. คลิกเพื่อเริ่มเพลง
    </button>

    <button onclick="changePage('home.php')" style="padding: 15px; font-size: 16px; background: #007bff; color: white; cursor: pointer; border: none; border-radius: 5px; margin-left: 10px;">
        🏠 ไปหน้า Home.php
    </button>

    <div style="margin-top: 20px;">
        <audio id="player" controls loop>
            <source src="song.mp3" type="audio/mpeg">
        </audio>
    </div>

    <div id="status" style="margin-top: 20px; color: red; font-weight: bold;"></div>

    <hr>
    <iframe src="music.php" name="contentFrame" id="myIframe" style="width: 80%; height: 400px; border: 1px solid #ccc; background: white;"></iframe>

    <script>
        const audio = document.getElementById('player');
        const status = document.getElementById('status');
        const btn = document.getElementById('startBtn');

        // ฟังก์ชันเล่นเพลง
        btn.onclick = function() {
            audio.play().then(() => {
                status.innerText = "✅ เพลงกำลังเล่นแล้ว!";
                status.style.color = "green";
            }).catch((error) => {
                status.innerText = "❌ เล่นไม่ได้เพราะ: " + error.message;
            });
        };

        // ฟังก์ชันเปลี่ยนหน้าใน Iframe โดยไม่ทำให้หน้าหลัก Refresh (เพลงไม่ดับ)
        function changePage(url) {
            document.getElementById('myIframe').src = url;
            status.innerText = "กำลังไปหน้า: " + url;
            status.style.color = "blue";
        }

        audio.onerror = function() {
            status.innerText = "❌ หาไฟล์ 'song.mp3' ไม่เจอ!";
        };
    </script>
<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>
