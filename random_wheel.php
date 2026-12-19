<?php session_start(); require_once __DIR__ . '/_settings.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta property="og:title" content="<?= $siteName ?> - มินิเกม">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= $siteLogo ?>">
    <meta property="og:description" content="<?= $siteName ?> มินิเกมเสี่ยงโชค">
    <meta name="twitter:card" content="summary_large_image">

    <title>มินิเกม - <?= $siteName ?></title>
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
   LOADER
   ============================================ */
.loader {
    position: fixed; inset: 0; display: flex; justify-content: center; align-items: center;
    z-index: 9999; background: linear-gradient(135deg, var(--main), var(--sub));
    transition: opacity 0.8s var(--ease), visibility 0.8s;
}
.loader.fade-out { opacity: 0; visibility: hidden; pointer-events: none; }
.loader-ring {
    width: 52px; height: 52px;
    border: 3px solid rgba(255,255,255,0.25);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.9s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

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
.nav-btn-ghost {
    display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px;
    border-radius: var(--r-full); font-size: 0.85rem; font-weight: 600;
    color: var(--text) !important; text-decoration: none;
    transition: all 0.25s var(--ease);
    background: rgba(255,255,255,0.6); border: 1px solid var(--line-strong);
}
.nav-btn-ghost:hover { background: var(--main-10); border-color: var(--main-30); color: var(--main) !important; }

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
    display: inline-flex; align-items: center; gap: 8px;
    padding: 5px; border-radius: var(--r-full);
    background: var(--main-10); border: 1px solid var(--main-20);
    text-decoration: none; color: var(--text) !important;
    font-weight: 600; font-size: 0.85rem; transition: all 0.25s var(--ease);
}
.nav-user:hover { background: var(--main-20); }
.nav-user img, .nav-user .avatar-icon {
    width: 30px; height: 30px; border-radius: 50%; object-fit: cover;
    border: 2px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
   HERO SECTION
   ============================================ */
.page-hero {
    position: relative; text-align: center; padding: 40px 16px; margin-bottom: 20px;
}
.page-hero-title {
    font-family: 'Space Grotesk', 'Kanit', sans-serif;
    font-size: clamp(2rem, 4vw, 3rem); font-weight: 800;
    color: var(--text); margin-bottom: 12px; letter-spacing: -0.03em;
    display: flex; align-items: center; justify-content: center; gap: 12px;
}
.page-hero-title i { color: var(--main) !important; }
.page-hero-sub { font-size: 1.05rem; color: var(--text-soft); margin: 0; }

/* ============================================
   GAME CARDS
   ============================================ */
.game-card {
    display: flex; flex-direction: column;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-radius: var(--r-lg); overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.85);
    box-shadow: var(--shadow-sm);
    text-decoration: none; height: 100%;
    transition: all 0.4s var(--ease);
}
.game-card:hover {
    transform: translateY(-6px); box-shadow: var(--shadow-lg);
    border-color: var(--main-30); background: #fff;
}
.game-thumb {
    position: relative; aspect-ratio: 16/10; overflow: hidden; background: var(--main-05);
}
.game-thumb img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform 0.6s var(--ease); display: block;
}
.game-card:hover .game-thumb img { transform: scale(1.08); }
.game-body { padding: 24px; flex: 1; display: flex; flex-direction: column; text-align: center; }
.game-title {
    font-size: 1.25rem; font-weight: 700; color: var(--text);
    margin: 0 0 10px; line-height: 1.3;
}
.game-desc {
    font-size: 0.88rem; color: var(--text-mute); line-height: 1.6;
    margin-bottom: 20px; flex: 1;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.game-btn {
    width: 100%; padding: 12px; border-radius: var(--r-sm);
    background: var(--main-10); color: var(--main) !important;
    border: 1px solid var(--main-20);
    font-size: 0.95rem; font-weight: 600;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    transition: all 0.25s var(--ease);
}
.game-card:hover .game-btn {
    background: linear-gradient(135deg, var(--main), var(--sub));
    color: #fff !important; border-color: transparent;
    box-shadow: 0 8px 20px rgba(var(--main-rgb), 0.35);
}
.game-card:hover .game-btn i { color: #fff !important; }
.game-btn i { color: var(--main) !important; transition: color 0.25s; }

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
   SNOW & SANTA (keep from original)
   ============================================ */
canvas#snowCanvas { position: fixed; inset: 0; pointer-events: none; z-index: 4; }
#santa-layer { position: fixed; inset: 0; pointer-events: none; z-index: 5; overflow: hidden; }
.santa-move { position: absolute; will-change: transform; }
.santa-float { animation: float 3.5s ease-in-out infinite; }
.santa { width: 140px; display: block; }
@keyframes float { 0%, 100% { transform: translateY(0) rotate(-6deg); } 50% { transform: translateY(-18px) rotate(6deg); } }
@keyframes moveLTR { from { transform: translateX(-200px); } to { transform: translateX(calc(100vw + 200px)); } }
@keyframes moveRTL { from { transform: translateX(calc(100vw + 200px)); } to { transform: translateX(-200px); } }
</style>
    <link rel="stylesheet" href="services/styles/premium.css">
</head>

<body>

<!-- ====== LOADER ====== -->
<div class="loader" id="loader">
    <div class="loader-ring"></div>
</div>

<!-- ====== SNOW & SANTA ====== -->
<canvas id="snowCanvas"></canvas>
<div id="santa-layer"></div>

<script>
(function () {
    var aosStarted = false;
    function startAOS() {
        if (aosStarted || typeof AOS === "undefined") return;
        aosStarted = true;
        try { AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' }); } catch (e) {}
    }
    var hidden = false;
    function hideLoader() {
        if (hidden) return;
        hidden = true;
        var l = document.getElementById("loader");
        if (l) l.classList.add("fade-out");
        startAOS();
    }
    setTimeout(hideLoader, 1200);
    window.addEventListener("load", startAOS);
})();

// Snow Lite
(() => {
  const c = document.getElementById("snowCanvas");
  if(!c) return;
  const ctx = c.getContext("2d");
  let w, h;
  function resize() { w = c.width = innerWidth; h = c.height = innerHeight; }
  resize(); addEventListener("resize", resize);
  const COUNT = Math.min(80, Math.floor(w / 14));
  const snow = [];
  let wind = 0, target = 0;
  setInterval(() => target = (Math.random() - .5) * .6, 4000);
  class Flake {
    constructor(){ this.reset(true); }
    reset(s){
      this.x = Math.random() * w; this.y = s ? Math.random() * h : -10;
      this.r = Math.random() * 2.8 + 1.4; this.v = Math.random() * 0.9 + 0.6;
      this.baseAlpha = Math.random() * 0.6 + 0.4; this.a = this.baseAlpha;
      this.t = Math.random() * Math.PI * 2; this.rot = Math.random() * Math.PI * 2;
      this.rotSpeed = (Math.random() - 0.5) * 0.01;
    }
    update(){
      wind += (target - wind) * 0.001; this.t += 0.01; this.rot += this.rotSpeed;
      this.x += Math.sin(this.t) * 0.7 + wind; this.y += this.v;
      const fadeStart = h * 0.8; const fadeEnd = h * 0.98;
      if (this.y > fadeStart) {
        const p = Math.min(1, (this.y - fadeStart) / (fadeEnd - fadeStart));
        this.a = this.baseAlpha * (1 - p);
      } else { this.a = this.baseAlpha; }
      if (this.y > h + 20 || this.x < -40 || this.x > w + 40) { this.reset(); }
    }
    draw(){
      if (this.a <= 0) return;
      ctx.save(); ctx.globalAlpha = this.a; ctx.translate(this.x, this.y); ctx.rotate(this.rot);
      ctx.beginPath(); ctx.ellipse(0, 0, this.r * 0.7, this.r, 0, 0, Math.PI * 2);
      ctx.fillStyle = "#fff"; ctx.fill(); ctx.restore();
    }
  }
  for(let i=0;i<COUNT;i++) snow.push(new Flake());
  (function loop(){
    ctx.clearRect(0,0,w,h);
    snow.forEach(f=>{f.update();f.draw();});
    requestAnimationFrame(loop);
  })();
})();

// Santa
(() => {
  const layer = document.getElementById("santa-layer");
  if(!layer) return;
  const IMG = "https://img2.pic.in.th/pic/Untitled-file-1.gif";
  function spawnSanta() {
    const move = document.createElement("div"); const float = document.createElement("div"); const img = document.createElement("img");
    move.className = "santa-move"; float.className = "santa-float"; img.className = "santa"; img.src = IMG;
    const fromLeft = Math.random() < 0.5; const y = innerHeight * (0.25 + Math.random() * 0.4); const duration = 12000;
    move.style.top = y + "px"; move.style.animation = `${fromLeft ? "moveLTR" : "moveRTL"} ${duration}ms linear forwards`;
    img.style.transform = fromLeft ? "scaleX(1)" : "scaleX(-1)";
    float.appendChild(img); move.appendChild(float); layer.appendChild(move);
    setTimeout(() => move.remove(), duration + 500);
  }
  spawnSanta(); setInterval(spawnSanta, 18000);
})();
</script>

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
                <li><a class="nav-link-item active" href="random_wheel.php"><i class="fa-duotone fa-dice"></i>มินิเกม</a></li>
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
                    <ul class="dropdown-menu dropdown-menu-end" style="border-radius: 16px; padding: 8px; min-width: 200px; border: 1px solid var(--line); box-shadow: var(--shadow-lg);">
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="profile.php"><i class="fa-duotone fa-user me-2" style="color: var(--main)"></i>โปรไฟล์</a></li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="history.php"><i class="fa-duotone fa-clock-rotate-left me-2" style="color: var(--main)"></i>ประวัติการสั่งซื้อ</a></li>
                        <li><a class="dropdown-item" style="border-radius: 10px; padding: 10px 12px; font-weight: 500;" href="angpao.php"><i class="fa-duotone fa-wallet me-2" style="color: var(--main)"></i>เติมเงิน</a></li>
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
<div class="container" style="max-width:1180px; padding-top: 20px; padding-bottom: 60px;">

    <!-- Hero Section -->
    <div class="page-hero" data-aos="fade-up">
        <h1 class="page-hero-title">
            <i class="fa-duotone fa-gamepad-modern"></i> มินิเกม
        </h1>
        <p class="page-hero-sub">เลือกเกมที่คุณต้องการเสี่ยงโชคด้านล่างนี้ได้เลย!</p>
    </div>

    <!-- Minigames Grid -->
    <div class="row g-4 justify-content-center" id="minigame-container">
        <div class="col-12 text-center mt-5">
            <div class="spinner-border" role="status" style="color: var(--main); width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3" style="color: var(--text-soft);">กำลังโหลดข้อมูล...</p>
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
            มินิเกมเสี่ยงโชคออนไลน์ บริการรวดเร็ว ปลอดภัย มั่นใจได้ทุกการเล่น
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

<!-- ====== BUY MODAL ====== -->
<div class="modal fade" id="buy_count" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--r-lg); border: none; box-shadow: var(--shadow-lg);">
            <div class="modal-header" style="border-bottom: 1px solid var(--line);">
                <h5 class="modal-title fw-bold"><i class="fa-duotone fa-cart-shopping" style="color: var(--main)"></i> สั่งซื้อสินค้า</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 pb-2">
                <div class="d-flex justify-content-between pe-3 ps-3 mt-2">
                    <span class="m-0 align-self-center">สินค้าคงเหลือ 0 ชิ้น</span>
                    <span class="m-0 align-self-center" style="color: #fff; padding: 4px 10px; border-radius: 8px; background: var(--main); font-size: 0.8rem;">ยอดเงินคงเหลือ</span>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--line);">
                <button type="button" id="shop-btn" class="btn w-100" style="background: linear-gradient(135deg, var(--main), var(--sub)); color: #fff; border: none; border-radius: var(--r-sm); padding: 12px; font-weight: 600;" onclick="buybox()" data-id="" data-name="" data-price="">
                    <i class="fa-duotone fa-cart-shopping"></i> สั่งซื้อเลย
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Fetch minigames data & render
document.addEventListener("DOMContentLoaded", function() {
    fetch('minigames.json')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('minigame-container');
            let html = '';
            
            data.forEach((game, index) => {
                html += `
                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-delay="${index * 100}">
                    <a href="${game.url}" class="game-card">
                        <div class="game-thumb">
                            <img src="${game.image}" alt="${game.name}">
                        </div>
                        <div class="game-body">
                            <h4 class="game-title">${game.name}</h4>
                            <p class="game-desc">${game.description}</p>
                            <div class="game-btn">
                                <i class="fa-duotone fa-play"></i> เล่นเกมนี้
                            </div>
                        </div>
                    </a>
                </div>
                `;
            });
            
            container.innerHTML = html;
            if(typeof AOS !== 'undefined') AOS.refresh();
        })
        .catch(error => {
            console.error('Error loading minigames:', error);
            document.getElementById('minigame-container').innerHTML = `
                <div class="col-12 text-center mt-5" data-aos="fade-up">
                    <div class="empty-state" style="padding: 40px; background: rgba(255,255,255,0.7); border-radius: 20px; border: 1px dashed var(--line-strong);">
                        <i class="fa-duotone fa-triangle-exclamation" style="font-size: 3rem; color: #ff4d4d; margin-bottom: 16px;"></i>
                        <h4 class="font-bold">เกิดข้อผิดพลาด</h4>
                        <p style="color: var(--text-soft);">ไม่สามารถดึงข้อมูลมินิเกมได้ในขณะนี้</p>
                    </div>
                </div>`;
        });
});

// Restore Buybox Function
async function shake_alert(status, result) {
    if (status) {
        if (result.salt == "prize") {
            Swal.fire({ icon: 'success', title: 'สำเร็จ', text: result.message })
                .then(() => window.location = "history.php");
        } else {
            Swal.fire({ icon: 'error', title: 'เสียใจด้วย', text: result.message });
        }
    } else {
        Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: result.message });
    }
}

function buybox() {
    var name = $("#shop-btn").attr("data-name");
    var basePrice = parseFloat($("#shop-btn").attr("data-price"));
    var count = parseInt($("#b_count").val()) || 1;
    var discountCode = $("#discountCode").val()?.trim() || '';
    var finalPrice = basePrice * count;
    const discountInfo = $("#discountResult").text();
    if (discountInfo.includes("%")) {
        const percent = parseFloat(discountInfo.match(/\d+/)[0] || 0);
        finalPrice = finalPrice - (finalPrice * (percent / 100));
    } else if (discountInfo.includes("บาท")) {
        const baht = parseFloat(discountInfo.match(/\d+/)[0] || 0);
        finalPrice = Math.max(finalPrice - baht, 0);
    }
    var formData = new FormData();
    formData.append('id', $("#shop-btn").attr("data-id"));
    formData.append('count', count);
    if (discountCode) formData.append('discount_code', discountCode);

    Swal.fire({
        title: 'ยืนยันการสั่งซื้อ?',
        html: `<div style="text-align:left;"><b>สินค้า:</b> ${name}<br><b>จำนวน:</b> ${count} ชิ้น<br><b>ราคารวม:</b> <span style="color:var(--main);font-size:1.2em;font-weight:700;">${finalPrice.toLocaleString()} บาท</span></div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ซื้อเลย'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: 'services/buybox.php',
                data: formData,
                contentType: false, processData: false,
            }).done((res) => {
                shake_alert(true, res);
            }).fail((jqXHR) => {
                shake_alert(false, jqXHR.responseJSON);
            });
        }
    });
}

setTimeout(() => {
    window.scrollTo({ top: 0, behavior: "smooth" });
}, 2000);
</script>
<script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>
</html>