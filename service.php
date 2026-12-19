<?php session_start(); require_once __DIR__ . '/db.php'; require_once __DIR__ . '/_settings.php'; $categories = json_read('categories.json'); ?>

    
<!-- Mirrored from razex.xyz/service by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 08 Apr 2026 12:01:23 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>

        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta property="og:title" content="<?= $siteName ?> - ยินดีต้อนรับ">
        <meta property="og:type" content="website">
        <meta property="og:url" content="razex.html">
        <meta name="twitter:card" content="summary_large_image">
        <meta property="og:image" content="<?= $siteLogo ?>">
        <meta property="og:description" content="Razex Studio บริการปล่อยเช่าเว็บไซต์ราคาถูกเริ่มต้น 25/เดือน">

        <title><?= $siteName ?></title>
        <link rel="shortcut icon" href="<?= $siteLogo ?>" type="image/png" sizes="16x16">

        <link rel="stylesheet" href="services/styles/styles.css">
        <link rel="stylesheet" href="services/styles/theme.css">
        <link rel="stylesheet" href="services/styles/responsive.css">
        <link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
        <script src="services/vendor/bootstrap-5.1.3/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
        <script src="services/vendor/jquery/jquery.min.js" integrity="sha512-pumBsjNRGGqkPzKHndZMaAG+bir374sORyzM3uulLV14lN5LyykqNk8eEeUlUkB3U0M4FApyaHraT65ihJhDpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <!-- <link rel="stylesheet" href="services/gshake/css/box.css"> -->
        <link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
        <script src="services/vendor/sweetalert2/sweetalert2.all.min.js"></script>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <link href="services/vendor/aos/aos.css" rel="stylesheet">
        <script src="services/vendor/aos/aos.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
        <link href="services/vendor/fonts.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/chart.js/2.8.0/chart.bundle.min.js"></script>

        <style>
            :root {
                --main: <?= $colorPrimary ?>;
                --sub: <?= $colorSec ?>;
                --font: #000000;
                --sub-opa-50: <?= $colorSec ?>50;
                --sub-opa-25: <?= $colorSec ?>25;
                --main-opa-50: <?= $colorPrimary ?>50;
                --main-opa-25: <?= $colorPrimary ?>25;
            }
            th, td {
                color: var(--font);
            }
            .table-striped>tbody>tr:nth-of-type(odd)>* {
                color: var(--font);
            }
            .btn-main {
                background: var(--main-opa-25);
                color: var(--main) !important;
                border-radius: 12px;
                transition: all 0.3s;
            }
            
            .btn-main i {
                color: var(--main) !important;
                transition: all 0.3s;
            }
            .btn-main:hover i {
                
                color: var(--main) !important;
            }
            .btn-main:hover {
                background: var(--main-opa-25);
                border: 1px solid var(--main);
                color: var(--main);
            }
        </style>
        <link rel="stylesheet" href="services/styles/styles.css">
        <style>
            *,
            html,
            body,
            h1,
            h2,
            h3,
            h4,
            h5,
            h6,
            span,
            small,
            p,
            button,
            .btn,
            .nav-link,
            .text-dark,
            .text-white,
            .text-secondary,
            .underline-active {
                color: var(--font);
            }
            .bg-light{
              background: linear-gradient(135deg, rgba(255, 255,255 , 0.1)  ,  rgba(255, 255,255 , 0)  );
              backdrop-filter: blur(30px);
              -webkit-backdrop-filter: blur(30px);
              box-shadow: 0 8px 32px 0 rgba(0,0,0,0.37);
          }
            ::-webkit-scrollbar {
    width: 3px
}
            .owl-items {
                max-width: 220px;
                max-height: 220px;

            }


            .owl-items img {
                border-radius: 25px !important;
                animation: glow 2s infinite ease-in-out;
            }

            body {
                background-image: url('https://img1.pic.in.th/images/-8e042de33e6ceb682.png');
                background-repeat: no-repeat;
                background-attachment: fixed;
                background-position: center;
                background-size: cover;
                overflow-x: hidden;
            }

            
            
.text-main i{
    color: var(--main) !important;
}
            ::-webkit-scrollbar-track {
                background: #000
            }

            ::-webkit-scrollbar-thumb {
                border-radius: 25px;
                background: -webkit-linear-gradient(transparent,var(--main))
            }

            .bg-custom {
                background-color: #000000;
            }
            .font-bold {
                font-weight: 700;
            }
            .font-semibold {
                font-weight: 600;
            }  
.btn-check:focus+.btn, .btn:focus {
    outline: 0;
    box-shadow: none;
}
            </style>

                <!--width: 100%;
                height: 100%;
                background-color: #ffffff;
                background-image: radial-gradient(rgba(12, 12, 12, 0.171) 2px, transparent 0);
                background-size: 30px 30px;
                background-position: -5px -5px;-->

        <link rel="stylesheet" href="services/styles/premium.css">
</head>

    <style>
      .dropdown-item, .dropdown-item i {
transition: .4s ease; 
color: #111      
      }
      .dropdown-item:hover, .dropdown-item:hover i {
        color: var(--main);
      }
      .dropdown-item:active , .dropdown-item:active i{
        background: var(--main) !important;
      color: #f1f1f1;
   }
      .dropdown-menu {
        }
    </style>
    <style>
        #MainNav .nav-link ,
        #MainNav .nav-link i {
            color: var(--font);
            transition: .3s ease-in-out;
        }
        #MainNav .nav-link:hover , #MainNav .nav-link:hover i{
            color: var(--main);
        }
        .nav-link:focus , .nav-link:focus i {
               color: var(--main);
        }
    </style>

<!-- ////////////////////////////////////////////////////////////////////////////////// -->
<!-- ////////////////// LODING ///////////////////// -->
<!-- ///////////////////////////////////////////////////////////////////////////////// -->


<style>
  /* From Uiverse.io by abrahamcalsin */ 
.jelly-triangle {
  --uib-size: 2.8rem;
  --uib-speed: 1.75s;
  --uib-color: #ffffffff;
  position: relative;
  height: var(--uib-size);
  width: var(--uib-size);
  filter: url('#uib-jelly-triangle-ooze');
}

.jelly-triangle__dot,
.jelly-triangle::before,
.jelly-triangle::after {
  content: '';
  position: absolute;
  width: 33%;
  height: 33%;
  background: var(--uib-color);
  border-radius: 100%;
  box-shadow: 0 0 4px 5px #ffffff25;
}

.jelly-triangle__dot {
  top: 6%;
  left: 30%;
  animation: grow7132 var(--uib-speed) ease infinite;
}

.jelly-triangle::before {
  bottom: 6%;
  right: 0;
  animation: grow7132 var(--uib-speed) ease calc(var(--uib-speed) * -0.666)
    infinite;
}

.jelly-triangle::after {
  bottom: 6%;
  left: 0;
  animation: grow7132 var(--uib-speed) ease calc(var(--uib-speed) * -0.333)
    infinite;
}

.jelly-triangle__traveler {
  position: absolute;
  top: 6%;
  left: 30%;
  width: 33%;
  height: 33%;
  background: var(--uib-color);
  border-radius: 100%;
  animation: triangulate6214 var(--uib-speed) ease infinite;
}

.jelly-maker {
  width: 0;
  height: 0;
  position: absolute;
}

@keyframes triangulate6214 {
  0%,
  100% {
    transform: none;
  }

  33.333% {
    transform: translate(120%, 175%);
  }

  66.666% {
    transform: translate(-95%, 175%);
  }
}

@keyframes grow7132 {
  0%,
  100% {
    transform: scale(1.5);
  }

  20%,
  70% {
    transform: none;
  }
}
/* กล่องกลางโหลด */
.loader {
  position: fixed;
  inset: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  background: var(--main);
  opacity: 1;
  transition: opacity 1s ease;
}
/* ✅ เพิ่มส่วนนี้ไว้ท้ายสุด */
.fade-out {
  opacity: 0;
  pointer-events: none;
  transition: opacity 1s ease;
}

</style>
<div class="loader">
  <!-- From Uiverse.io by abrahamcalsin --> 
<div class="jelly-triangle">
    <div class="jelly-triangle__dot"></div>
    <div class="jelly-triangle__traveler"></div>
</div>

<svg width="0" height="0" class="jelly-maker">
    <defs>
        <filter id="uib-jelly-triangle-ooze">
            <feGaussianBlur in="SourceGraphic" stdDeviation="7.3" result="blur"></feGaussianBlur>
            <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="ooze"></feColorMatrix>
            <feBlend in="SourceGraphic" in2="ooze"></feBlend>
        </filter>
    </defs>
</svg>
</div>


<script>
(function () {
  // ปิด loader ด้วยเวลาที่แน่นอน ไม่รอ load event
  // (รูปภาพ/สคริปต์ภายนอกที่โหลดช้าเคยทำให้ loader บังทุกปุ่มจนกว่าจะโหลดครบ)
  var aosStarted = false;
  function startAOS() {
    if (aosStarted || typeof AOS === "undefined") return;
    aosStarted = true;
    try { AOS.init({ once: false, duration: 800 }); } catch (e) {}
  }
  var hidden = false;
  function hideLoader() {
    if (hidden) return;
    hidden = true;
    var l = document.querySelector(".loader");
    if (l) {
      l.classList.add("fade-out");
      setTimeout(function () { l.style.display = "none"; }, 1000);
    }
    startAOS();
  }
  setTimeout(hideLoader, 2800);
  window.addEventListener("load", startAOS);
})();
</script>
  
<!-- /////////////////////////////////////////////////////////////////////////////////////////// -->






  <!-- ///////////////////////////////////////////////////////////////////////////////////////////// -->
  <!-- ///////////////////////////////////////////////////////////////////////////////////////////// -->

  
<style>
/* ================= SNOW ================= */
canvas#snowCanvas {
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 4;
}

/* ================= SANTA ================= */
#santa-layer {
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 5;
  overflow: hidden;
}

/* เดินข้ามจอ */
.santa-move {
  position: absolute;
  will-change: transform;
}

/* ลอยขึ้นลง */
.santa-float {
  animation: float 3.5s ease-in-out infinite;
}

/* ตัวภาพ */
.santa {
  width: 140px;
  display: block;
}

/* ===== Animations ===== */
@keyframes float {
  0%   { transform: translateY(0) rotate(-6deg); }
  50%  { transform: translateY(-18px) rotate(6deg); }
  100% { transform: translateY(0) rotate(-6deg); }
}

@keyframes moveLTR {
  from { transform: translateX(-200px); }
  to   { transform: translateX(calc(100vw + 200px)); }
}

@keyframes moveRTL {
  from { transform: translateX(calc(100vw + 200px)); }
  to   { transform: translateX(-200px); }
}
</style>

<canvas id="snowCanvas"></canvas>
<div id="santa-layer"></div>

<script>
/* ================= SNOW LITE ================= */
(() => {
  const c = document.getElementById("snowCanvas");
  const ctx = c.getContext("2d");
  let w, h;

  function resize() {
    w = c.width = innerWidth;
    h = c.height = innerHeight;
  }
  resize();
  addEventListener("resize", resize);

  const COUNT = Math.min(80, Math.floor(w / 14));
  const snow = [];
  let wind = 0, target = 0;

  setInterval(() => target = (Math.random() - .5) * .6, 4000);

 class Flake {
  constructor(){ this.reset(true); }

  reset(s){
    this.x = Math.random() * w;
    this.y = s ? Math.random() * h : -10;

    this.r = Math.random() * 2.8 + 1.4;
    this.v = Math.random() * 0.9 + 0.6;

    this.baseAlpha = Math.random() * 0.6 + 0.4; // เก็บค่าเดิม
    this.a = this.baseAlpha;

    this.t = Math.random() * Math.PI * 2;

    this.rot = Math.random() * Math.PI * 2;
    this.rotSpeed = (Math.random() - 0.5) * 0.01;
  }

  update(){
    wind += (target - wind) * 0.001;

    this.t += 0.01;
    this.rot += this.rotSpeed;

    this.x += Math.sin(this.t) * 0.7 + wind;
    this.y += this.v;

    /* ===== fade out near bottom ===== */
    const fadeStart = h * 0.8;   // เริ่มเฟดที่ 80%
    const fadeEnd   = h * 0.98;  // หายเกือบสุดจอ

    if (this.y > fadeStart) {
      const p = Math.min(1, (this.y - fadeStart) / (fadeEnd - fadeStart));
      this.a = this.baseAlpha * (1 - p);
    } else {
      this.a = this.baseAlpha;
    }

    if (this.y > h + 20 || this.x < -40 || this.x > w + 40) {
      this.reset();
    }
  }

  draw(){
    if (this.a <= 0) return;

    ctx.save();
    ctx.globalAlpha = this.a;

    ctx.translate(this.x, this.y);
    ctx.rotate(this.rot);

    ctx.beginPath();
    ctx.ellipse(
      0,
      0,
      this.r * 0.7,
      this.r,
      0,
      0,
      Math.PI * 2
    );

    ctx.fillStyle = "#fff";
    ctx.fill();
    ctx.restore();
  }
}

  for(let i=0;i<COUNT;i++) snow.push(new Flake());
  (function loop(){
    ctx.clearRect(0,0,w,h);
    snow.forEach(f=>{f.update();f.draw();});
    requestAnimationFrame(loop);
  })();
})();

/* ================= SANTA (FIXED) ================= */
(() => {
  const layer = document.getElementById("santa-layer");
  const IMG = "https://img2.pic.in.th/pic/Untitled-file-1.gif";

  function spawnSanta() {
    const move = document.createElement("div");
    const float = document.createElement("div");
    const img = document.createElement("img");

    move.className = "santa-move";
    float.className = "santa-float";
    img.className = "santa";
    img.src = IMG;

    const fromLeft = Math.random() < 0.5;
    const y = innerHeight * (0.25 + Math.random() * 0.4);
    const duration = 12000;

    move.style.top = y + "px";
    move.style.animation =
      `${fromLeft ? "moveLTR" : "moveRTL"} ${duration}ms linear forwards`;

    /*
      ภาพต้นฉบับหันขวา
      → ไปซ้าย (RTL) : ไม่กลับ
      → ไปขวา (LTR) : กลับ
    */
    img.style.transform = fromLeft ? "scaleX(1)" : "scaleX(-1)";

    float.appendChild(img);
    move.appendChild(float);
    layer.appendChild(move);

    setTimeout(() => move.remove(), duration + 500);
  }

  spawnSanta();
  setInterval(spawnSanta, 18000);
})();
</script>






    <body>
      <!-- <div id="snow" count="50"></div> -->
        <nav id="MainNav" class="navbar glass navbar-expand-lg navbar-light sticky-top shadow-sm p-0 mb-2" style="padding-top: 10px !important; padding-bottom: 10px !important; width: 75%; margin: 10px auto !important; left: 0; right: 0;">
            
      

   <style>
.container-s1 {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.4rem 0rem;
  border-radius: 20px;
  width: 20%;
}

#MainNav {/* 20px = 10 ซ้าย + 10 ขวา */   /* กันการยุบตัว */
  transform: scaleX(0);
  transform-origin: center;  /* ยืดจากกลาง */
  animation: nav 1.8s ease forwards;
  animation-delay: 4s;
       /* หรือ fixed */
  top: 0;
}

@keyframes nav {
  0% {
    height: 0;
    transform: scaleX(0);
  }
  100% {
    height: 100%;
    transform: scaleX(1);
  }
}

#MainNav a,#MainNav button,#MainNav ul,#MainNav img {
  opacity: 0;
animation: navlink 1s ease forwards;
animation-delay: 5s;
}
@keyframes navlink {
  0% {opacity: 0;}
  100% {opacity: 1;}
}
@media screen and (max-width: 768px) {

#MainNav a,#MainNav button,#MainNav ul,#MainNav img {
  animation: none;
  opacity: 1;
}
.logo {
  opacity: 0;
animation: navlink 1s ease forwards;
animation-delay: 5s;
}
}
.container-s1 img {
  height: 45px;
  width: auto;
  transition: transform 0.3s ease;
}

.container-s1 img:hover {
  transform: scale(1.05);
}

/* ปุ่มค้นหา */
#openSearch {
  background: white;
  color: #8b2eff;
  border: 2px solid #b772ff;
  border-radius: 50px;
  font-weight: 600;
  padding: 5px 14px;
  font-size: 0.85rem;
  transition: 0.3s;
}

#openSearch i {
  margin-right: 6px;
  transition: 0.3s;
}

#openSearch:hover {
  background: #b772ff;
  color: white;
}

#openSearch:hover i {
  color: white;
}
/* ✅ มือถือ */
@media (max-width: 768px) {
  .container-s1 {
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 1rem;
    border-radius: 1.5rem;
  }

  #openSearch {
    width: 100%;
    margin-top: 10px;
    padding: 10px;
    font-size: 1rem;
  }

  .container-s1 img {
    height: 55px;
  }
}
</style>

<div class="container-s1">
  <a class="navbar-brand" href="home.php">
    <img class="logo" src="<?= $siteLogo ?>" alt="Logo">
  </a>

</div>
</div>
<style>
    .container-s1 {
    padding-right: var(--bs-gutter-x, .75rem);
    padding-left: var(--bs-gutter-x, .75rem);
    margin-right: auto;
    margin-left: auto
    }
    .modal-content , .search-box {
        border-radius: 1rem;
    }
</style>
                <button class="navbar-toggler" type="button"  data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa-duotone fa-bars fa-fade"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                        <ul class="navbar-nav justify-content-center flex-grow-1 pe-3">

                        <style>
                            .bg-main-opa-50 {
                                background: var(--main-opa-ff);
                            }
                            .font-medium {
                                font-weight: 500;
                            }
                            .nav-link.active , .underline-active.active i{
                                color: var(--main) !important
                            }
                            .underline-active.active::after {
                                width: 0 !important;
                            }
                            /* ✅ Pill/circle active style for nav menu */
                            .underline-active.active {
                                background: var(--main-opa-ff) !important;
                                border: 1.5px solid var(--main-opa-50) !important;
                                border-radius: 50px !important;
                                color: var(--main) !important;
                                padding-left: 14px !important;
                                padding-right: 14px !important;
                                box-shadow: 0 0 10px var(--main-opa-25);
                            }
                            .underline-active {
                                border-radius: 50px;
                                border: 1.5px solid transparent;
                                transition: background 0.25s, border 0.25s, box-shadow 0.25s, color 0.25s;
                            }
                            .underline-active:hover {
                                background: var(--main-opa-ff) !important;
                                border: 1.5px solid var(--main-opa-50) !important;
                                border-radius: 50px !important;
                                color: var(--main) !important;
                            }
                        </style>

                      <a class="nav-link font-bold align-self-center underline-active me-2 " 
   href="home.php" >
   <i class="fa-duotone fa-home"></i>&nbsp;หน้าหลัก
</a>

<a class="nav-link font-bold align-self-center underline-active me-2  " 
   href="shop.php" >
   <i class="fa-duotone fa-store"></i>&nbsp;ร้านค้า
</a>

<a class="nav-link font-bold align-self-center underline-active me-2 " 
   href="random_wheel.php" >
   <i class="fa-duotone fa-dice"></i>&nbsp;มินิเกม
</a>

 
                      

                                                    <a class="nav-link font-bold align-self-center underline-active me-2 " aria-current="page" href="app.php" >
                                <img src="https://www.nicepng.com/png/full/12-127235_netflix-logo-png.png" width="10" class="mb-1">&nbsp;แอพพรีเมี่ยม
                            </a>
                        
                        <a class="nav-link font-bold align-self-center underline-active me-2 " aria-current="page" href="angpao.php" ><i class="fa-duotone fa-wallet"></i>&nbsp;เติมเงิน</a>
                                                <a class="nav-link font-bold align-self-center underline-active me-2 " aria-current="page" href="contact.php" ><i class="fa-duotone fa-headset"></i>&nbsp;ติดต่อ</a>
                        
                    </ul>
                                            <ul class="navbar-nav ms-auto  mb-2 mb-lg-0 ml-2 " style="margin-right: 1rem;">
                            <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="nav-item ms-3 mb-2 align-self-center mx-2">
                                <a class="nav-link font-bold" href="profile.php"><i class="fa-duotone fa-user-circle" style="font-weight:700;"></i>&nbsp;<?php echo htmlspecialchars($_SESSION['username']); ?></a>
                            </li>
                            <li class="nav-item ms-3 mb-2 align-self-center">
                                <a class="btn bg-main-opa-50 font-bold" href="logout.php" style="border-radius: 1vh; color:var(--main)"><i class="fa-duotone fa-sign-out" style="font-weight:700;color:var(--main)"></i>&nbsp;ออกจากระบบ</a>
                            </li>
                            <?php else: ?>
                            <li class="nav-item ms-3 mb-2 align-self-center mx-2 ">
                                <a class="nav-link font-bold" aria-current="page"  href="login.php"><i class="fa-duotone fa-sign-in" style="font-weight: 700; "></i>&nbsp;เข้าสู่ระบบ</a>
                            </li>
                            <li class="nav-item ms-3 mb-2 align-self-center">
                                <a class="btn bg-main-opa-50 font-bold" aria-current="page"  href="register.php" style="border-radius: 1vh; color:var(--main)"><i class="fa-duotone fa-user-plus" style="font-weight: 700;color:var(--main)"></i>&nbsp;สมัครสมาชิก</a>
                            </li>
                            <?php endif; ?>
                        </ul>
                                    </div>
                </div>

            </div>
        </nav>


<style>
    .smodal {
    transition: opacity 0.3s ease;
    border-radius: 1rem;
    }
    .search-modal {
  background: rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(10px);
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s ease;
}
  #search-result a {
  background: var(--main-opa-50);
  color: var(--font);
  transition: 0.2s;
}
.text-color {
  color: var(--font);
}
#search-result a:hover {
  background: var(--main);
  color: #fff;
}
#openSearch {
    border-radius: 1rem;
    top: 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    color: var(--main);
    border: 1px solid var(--main-opa-50);
    background: var(--main-opa-25);
    justify-self: center;
    left: 0;
}

#openSearch i , #openSearchmb i {
    color: var(--main);
}
#openSearchmb i {
    margin-top: 2px;
}
#openSearchmb {
    display: none; /* ← เพิ่ม ; ตรงนี้ */
    color: var(--main);
    border-radius: 1rem;
    top: 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border: 1px solid var(--main-opa-50);
    background: var(--main-opa-25);
    justify-self: center;
    left: 0;
    margin: auto;
}

@media screen and (max-width: 1024px) {
     #openSearch { font-size: .8rem; margin-bottom: 2rem}
     .nav-link { font-size: .9rem}
}
@media screen and (max-width: 768px) {
    #openSearch {
        display: none;
    }
    #openSearchmb {
        display: block;
    }
}
.search-input {
    border-bottom: 1px solid #00000040;
    box-shadow: none;
}
.search-input input:focus {
  box-shadow: none;
  border-color: #00000080;
}
.search-item {
  cursor: pointer;
  transition: background 0.2s ease;
  background: #ffffff40;
}
.search-item:hover {
  background: #ffffff80;
}

.search-modal.show {
  opacity: 1;
  pointer-events: auto;
}

.search-box {
  background: rgba(30, 30, 30, 0.9);
  color: white;
  transform: scale(0.9);
  opacity: 0;
  transition: transform 0.25s ease, opacity 0.25s ease;
}

.search-modal.show .search-box {
  transform: scale(1);
  opacity: 1;
}

.search-muted {
    text-align: center;
  background: transparent !important;
}
</style>
<script>
const openBtn = document.getElementById('openSearch');
const modal = document.getElementById('searchModal');
const input = document.getElementById('searchInput');
const resultsBox = document.getElementById('searchResults');
const openBtnMb = document.getElementById('openSearchmb');
// เปิด modal พร้อมแอนิเมชัน
if (openBtn) openBtn.addEventListener('click', () => {
  modal.classList.remove('d-none');
  setTimeout(() => modal.classList.add('show'), 10); // หน่วงให้ transition ทำงาน
  input.focus();
  resultsBox.innerHTML = showRecentProducts?.() || '';
});
// ✅ ปุ่มเปิด modal สำหรับมือถือ
if (openBtnMb) {
  openBtnMb.addEventListener('click', () => {
    modal.classList.remove('d-none');
    setTimeout(() => modal.classList.add('show'), 10);
    input.focus();
    resultsBox.innerHTML = showRecentProducts?.() || '';
  });
}

// ปิด modal เมื่อคลิกนอกกล่อง
// ปิด modal เมื่อคลิกนอกกล่อง
if (modal) modal.addEventListener('click', (e) => {
  const box = document.querySelector('#searchModal .search-box');
  if (!box.contains(e.target)) {
    closeModal();
  }
});
// กันไม่ให้คลิกในกล่องแล้ว modal ปิด
document.querySelector('#searchModal .search-box')?.addEventListener('click', (e) => e.stopPropagation());

// ปิดด้วยคีย์ ESC
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeModal();
});
function closeModal(){
  modal.classList.remove('show');
  setTimeout(() => modal.classList.add('d-none'), 300); // 0.3s = ระยะเวลา fade out
}

// โหลดผลลัพธ์แบบ realtime
if (input) input.addEventListener('keyup', () => {
  const q = input.value.trim();
  if (!q) {
    resultsBox.innerHTML = showRecentProducts();
    return;
  }
  fetch("search03d2.html?q=" + encodeURIComponent(q))
    .then(res => res.text())
    .then(data => {
      resultsBox.innerHTML = data;

      // เมื่อคลิกผลลัพธ์ ให้บันทึกสินค้าใน localStorage
      resultsBox.querySelectorAll('.search-item').forEach(item => {
        item.addEventListener('click', () => {
          const product = {
            name: item.dataset.name,
            image: item.dataset.image,
            price: item.dataset.price,
            link: item.href
          };
          saveProduct(product);
        });
      });
    });
});

// ========================
// ฟังก์ชันบันทึกสินค้า
// ========================
function saveProduct(product){
  let history = JSON.parse(localStorage.getItem('productHistory') || '[]');

  // ป้องกันซ้ำ
  history = history.filter(p => p.name !== product.name);

  // เก็บล่าสุดไว้บนสุด
  history.unshift(product);
  if (history.length > 5) history.pop();
  localStorage.setItem('productHistory', JSON.stringify(history));
}

// ========================
// ฟังก์ชันแสดงประวัติ
// ========================
function showRecentProducts(){
  let history = JSON.parse(localStorage.getItem('productHistory') || '[]');
  if (history.length === 0) {
    return `<div class="list-group-item text-muted rounded search-muted">ยังไม่มีประวัติการค้นหา</div>`;
  }

  // ✅ สร้าง HTML ของประวัติ
  const html = history.map(p => `
    <a href="${p.link}" 
       class="list-group-item list-group-item-action d-flex align-items-center recent-item rounded mb-1 search-item"
       data-name="${p.name}" data-price="${p.price}" data-image="${p.image}" data-link="${p.link}">
      <img src="${p.image}" height="55" class="rounded me-3">
      <div>
        <div class="fw-bold">${p.name}</div>
        <small class="text-muted">${p.price} บาท</small>
      </div>
      <i class="fa fa-clock ms-auto text-secondary"></i>
    </a>
  `).join('');

  // ✅ หลังจาก DOM render แล้ว ผูก event click
  setTimeout(() => {
    document.querySelectorAll('.recent-item').forEach(item => {
      item.addEventListener('click', () => {
        const product = {
          name: item.dataset.name,
          image: item.dataset.image,
          price: item.dataset.price,
          link: item.dataset.link
        };
        updateRecentProduct(product);
      });
    });
  }, 100);

  return html;
}

// ✅ ฟังก์ชัน: ย้ายสินค้าที่คลิกขึ้นบนสุด
function updateRecentProduct(product) {
  let history = JSON.parse(localStorage.getItem('productHistory') || '[]');
  history = history.filter(p => p.name !== product.name); // ลบของเก่า
  history.unshift(product); // ใส่บนสุด
  if (history.length > 5) history.pop(); // จำกัด 5 ชิ้น
  localStorage.setItem('productHistory', JSON.stringify(history));
}

</script>
        <style>
            #searchModal {
  pointer-events: auto;
  z-index: 1055;
}

            .glass {
                background: #ffffff;
                backdrop-filter: blur(2px)
            }
            #MainNav {
  transition: all 1s ease;
  border-radius: 4vh;
  z-index: 99;
  width: 75%;
  margin: 10px auto !important;
  left: 0;
  right: 0;
}
#MainNav.scrolled {
  top: 10px;
  box-shadow: 0 6px 25px rgba(0,0,0,0.45);
  border-radius: 4vh;
}

        </style>
  <script>
window.addEventListener("scroll", () => {
  const nav = document.getElementById("MainNav");
  if (window.scrollY > 20) {
    nav.classList.add("scrolled");
  } else {
    nav.classList.remove("scrolled");
  }
});
</script>

        <style>
    .shops {
        padding: 20px;
        border-radius: 1vh;
    }

    .shops-body {
        position: relative;
        color: #fff;
        font-weight: 600;
        height: 100%;
    }

    .shops-body>.shops-img {
        width: 100%;
        height: 100%;
        border-radius: 1vh;
        transition: all .5s ease;
    }

    .shops-body>.shops-img:hover {
        transform: scale(1.035);
    }

    .shops-body>.shops-text-center {
        position: absolute;
        top: 80%;
        left: 20%;
        transform: translate(-50%, -50%);
        opacity: 0;
        transition: all .5s ease;
    }

    .shops-body:hover>.shops-text-center {
        left: 50%;
        opacity: 1;
        font-size: 20px;
        padding: 0 20px;
        border-radius: 2vh;
        background-color: ;
    }
</style>
<style>
   .img-anim {
        position: relative;
        text-align: center;
        overflow: hidden;
        border-radius: 1vh;
    }

    .img-anim img {
        width: 100%;
        height: auto;
        margin-left: auto;
    }

    .img-anim>img {
        background-size: cover;
        background-position: center;
        transition: all 0.3s ease;
    }

    .img-anim>div.bg {
        position: absolute;
        z-index: 2;
        opacity: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(1, 1, 1, 0.3);
        transition: all 0.3s ease;
    }

    .img-anim>div.text {
        position: absolute;
        z-index: 3;
        top: 120%;
        left: 50%;
        opacity: 0;
        color: #fff;
        font-size: 20px;
        border-bottom: 3px solid transparent;
        border-image: linear-gradient(to right, var(--main), var(--main));
        border-image-slice: 1;
        transform: translate(-50%, -50%);
        transition: all 0.3s ease;
    }

    .img-anim:hover>img {
        transform: scale(1.1);
    }

    .img-anim:hover>div {
        opacity: 1;
    }

    .img-anim:hover>div.text {
        top: 80%;
        opacity: 1;
    }

    .content {
        height: auto;
        border: 3px solid rgba(0, 0, 0, .3);
        transition: all .5s ease;
    }

    .content:hover {
        border: 3.5px solid var(--main);
    }
    .font-bold {
        font-weight: 700;
    }
    .font-semibold {
        font-weight: 600;
    }  
    .border-hov {
        border: 1px solid #ccc;
        transition: 0.3s ease-in-out;
    }
</style>

<div class="container-fluid  mt-4 p-0 " data-aos="fade-up" data-aos-duration="600">
        <div class="container p-4 pt-0 pb-0 m-cent">
            <div id="carouselExampleControls" class="carousel slide border-spe" data-bs-ride="carousel" style="border-radius: 1vh;">
                <div class="carousel-inner" style="border-radius: 1vh;">
                                            <div class="carousel-item active">
                            <img src="https://img1.pic.in.th/images/IMG_2909cc766b4a15867090.webp" class="d-block w-100" alt="..." style="border-radius: 1vh;">
                        </div>
                                    </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
<div class="container mt-0 p-0 " data-aos="fade-up" data-aos-duration="800">

    <div class="container m-cent p-2 pt-2 pb-0 " style="border-radius: 1vh;" data-aos="fade-up" data-aos-duration="800">

        
    <style>
.stat-card {
  position: relative;
  background: rgba(20, 20, 20, 0.9);
  border-radius: 1vh;
  padding: 1.5rem;
  height: 100%;
  overflow: hidden;
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.stat-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.3);
}

/* ✅ icon BG (element แยกออกจากกัน) */
.stat-bg-icon {
  position: absolute;
  bottom: -10px;
  right: -10px;
  rotate: -15deg;
  font-size: 6rem;
  color: var(--main-opa-50);
  z-index: 0;
  pointer-events: none;
  transition: all 0.5s ease-in-out;
}
.stat-card:hover .stat-bg-icon {
  color: var(--main-opa-50);
  transform: scale(1.05) rotateY(360deg);
}

/* ✅ ข้อความ */
.stat-title {
  font-size: 1.2rem;
  color: var(--font);
  font-weight: 600;
  margin-bottom: 0.25rem;
  z-index: 1;
}

.stat-value {
  font-size: 1.6rem;
  color: var(--main);
  font-weight: 700;
  z-index: 1;
}

/* ✅ layout responsive */
@media (max-width: 992px) {
  .stat-col {
    flex: 0 0 50%;
    max-width: 50%;
  }
}

@media (max-width: 576px) {
  .stat-bg-icon {
    font-size: 4rem;
  }
  .stat-title {
    font-size: 1rem;
  }
  .stat-value {
    font-size: 1.3rem;
  }
}
/* 💡 ปรับให้กล่องทั้งหมด scale ลงในมือถือ */
@media (max-width: 768px) {
  .stat-card {
    transform: scale(0.85);   /* ลดขนาดโดยรวม 85% */
    transform-origin: top center;
  }

  .stat-card .stat-title {
    font-size: 1rem;          /* ลด font ตาม */
  }

  .stat-card .stat-value {
    font-size: 1rem;
  }

  .stat-card .fa-3x .icst {
    font-size: 2.2rem;
  }

  .stat-bg-icon {
    font-size: 4rem;
    right: 5px;
    bottom: -8px;
  }
}

/* ✅ ปรับในมือถือ */
@media (max-width: 768px) {

  /* กล่องทั้งหมดให้เล็กลงหน่อย */
  .stat-card {
    padding: 0.9rem 1rem;
    border-radius: 0.8vh;
    transform: scale(0.9);
    transform-origin: top center;
  }

  /* ข้อความ */
  .stat-title {
    font-size: 0.9rem;
    line-height: 1.1rem;
    word-break: keep-all ;
  }

  .stat-value {
    font-size: .7rem;
    line-height: 1.3rem;
  }

  /* ไอคอนหลัก */
  .stat-card i.fa-3x .icst {
    font-size: 1.9rem !important;
  }

  /* ไอคอนจางด้านหลัง */
  .stat-bg-icon {
    font-size: 3.3rem;
    right: 5px;
    bottom: -6px;
  }

  /* ลดช่องห่างระหว่างกล่อง */
  .row.g-3 {
    row-gap: 0rem !important;
  }
}

/* ✅ เพิ่มความสมูทตอนย่อ */
.stats-wrapper, .stat-card {
  transition: all 0.3s ease;
}

/* ปรับ layout เฉพาะมือถือ */
@media (max-width: 768px) {
  /* ลด padding และความสูงของการ์ด */
  .stat-card {
    padding: 0.6rem 0.8rem !important;
    border-radius: 0.6vh !important;
    transform: scale(0.9);
    transform-origin: top center;
    margin-bottom: 0.5rem !important;
  }

  /* ลดขนาด font ทั้งหมดในกล่อง */
  .stat-title {
    font-size: 0.85rem !important;
    line-height: 1rem !important;
  }

  .stat-value {
    font-size: 1rem !important;
    line-height: 1.2rem !important;
  }

  /* ย่อขนาด icon หลักให้เหมาะกับจอมือถือ */
  .stat-card i.fa-3x .icst {
    font-size: 1.7rem !important;
  }

  /* ปรับขนาด overlay icon พื้นหลังให้เล็กลงด้วย */
  .stat-bg-icon {
    font-size: 3rem !important;
    right: 4px;
    bottom: -6px;
    opacity: 0.1;
  }

  /* ปรับระยะห่างระหว่างคอลัมน์ให้แน่นขึ้น */
  .row.g-3 {
    --bs-gutter-x: 0rem;
    --bs-gutter-y: 0rem;
  }

  /* ให้ทุกกล่องสูงใกล้เคียงกัน */
  .stat-card {
    min-height: 90px !important;
  }
}

/* ให้การเปลี่ยนขนาดนุ่มนวล */
.stat-card {
  transition: all 0.25s ease;
}
.stat-card .icst {
    transition: transform 0.35s ease;
    transform: translateX(-18px) scale(2.3) rotate(-35deg) ;
}
.stat-card:hover .icst {
    transform: scale(1.5);
}

@media (max-width: 768px) {
  .stat-card .icst {
    transform: translateX(-15px) scale(1.2) rotate(-35deg) ;
  }
  .stat-card:hover .icst {
    transform: scale(1) translateX(-5px);
  }
  .stat-bg-icon {
    right: -20px;
    transform: scale(2) rotate(-42px) rotateY(360deg);
  }
  .stat-card:hover .stat-bg-icon {
    transform: scale(2.2) rotate(-42px) rotateY(360deg);
  }
}
</style>

<div class="container-fluid mt-3 mb-3">
  <div class="row g-3">

    <!-- สมาชิก -->
    <div class="col-lg-3 col-md-6 stat-col">
      <div class="stat-card bg-light">
        <div class="d-flex justify-content-between align-items-center position-relative" style="z-index:1;">
          <i class="fa-duotone fa-user fa-3x icst text-main"></i>
          <div class="text-end">
            <div class="stat-title">สมาชิกทั้งหมด</div>
            <div class="stat-value">3 คน</div>
          </div>
        </div>
        <i class="fa-duotone fa-user stat-bg-icon"></i>
      </div>
    </div>

    <!-- หมวดหมู่ -->
    <div class="col-lg-3 col-md-6 stat-col">
      <div class="stat-card bg-light">
        <div class="d-flex justify-content-between align-items-center position-relative" style="z-index:1;">
          <i class="fa-duotone fa-dollar fa-3x icst text-main"></i>
          <div class="text-end">
            <div class="stat-title">เติมเงินรวม</div>
            <div class="stat-value" >50 บาท</div>
          </div>
        </div>
        <i class="fa-duotone fa-dollar stat-bg-icon"></i>
      </div>
    </div>

    <!-- พร้อมจำหน่าย -->
    <div class="col-lg-3 col-md-6 stat-col">
      <div class="stat-card bg-light">
        <div class="d-flex justify-content-between align-items-center position-relative" style="z-index:1;">
          <i class="fa-duotone fa-box-taped fa-3x icst text-main"></i>
          <div class="text-end">
            <div class="stat-title">พร้อมจำหน่าย</div>
            <div class="stat-value">276 ชิ้น</div>
          </div>
        </div>
        <i class="fa-duotone fa-box-taped stat-bg-icon"></i>
      </div>
    </div>

    <!-- จำหน่ายไปแล้ว -->
    <div class="col-lg-3 col-md-6 stat-col">
      <div class="stat-card bg-light">
        <div class="d-flex justify-content-between align-items-center position-relative" style="z-index:1;">
          <i class="fa-duotone fa-box-open fa-3x icst text-main"></i>
          <div class="text-end">
            <div class="stat-title">จำหน่ายไปแล้ว</div>
            <div class="stat-value">45 ครั้ง</div>
          </div>
        </div>
        <i class="fa-duotone fa-box-open stat-bg-icon"></i>
      </div>
    </div>

  </div>
</div>


    <style>
      .hbtn { transition: transform 0.3s ease; }
      .hbtn:hover { transform: translateY(-10px); }
      .g-35 { --bs-gutter-x: 0.5rem; --bs-gutter-y: .5rem; }
    </style>
    

<div class="container-sm ps-4 pe-4 mb-3">
  <div class="bg-light shadow p-3" style="border-radius:1rem;">

    <!-- ประกาศ -->
    <div class="d-flex align-items-center gap-3 mb-3">
      <div class="flex-shrink-0 px-4 py-2 font-semibold text-white" style="background:var(--main);border-radius:0.6rem;font-size:15px;white-space:nowrap;">
        <i class="fa-duotone fa-bullhorn" style="color:#fff;"></i>&nbsp;ประกาศ
      </div>
      <div class="flex-grow-1 font-semibold text-main" style="overflow:hidden;">
        <marquee>Razex Studio บริการปล่อยเช่าเว็บราคาถูกเริ่มต้น 25/เดือน</marquee>
      </div>
    </div>

    <!-- รายการสั่งซื้อ -->
    <h5 class="mb-2 d-flex align-items-center gap-2" style="color:var(--font)">
      <i class="fa-duotone fa-bags-shopping"></i>
      <span>รายการสั่งซื้อ (ล่าสุด)</span>
    </h5>
    <div id="order-scroll" class="ocard-row mb-3">
              <div class="ocard">
          <img src="https://img1.pic.in.th/images/IMG_2910.webp" class="ocard-img" loading="lazy">
          <div class="ocard-body">
            <div class="ocard-name">เทส</div>
            <div class="ocard-time">19 ชั่วโมงที่แล้ว</div>
            <span class="ocard-badge"><i class="fa-solid fa-circle-check"></i> ขายแล้ว</span>
          </div>
        </div>
              <div class="ocard">
          <img src="https://img1.pic.in.th/images/IMG_2910.webp" class="ocard-img" loading="lazy">
          <div class="ocard-body">
            <div class="ocard-name">เทส</div>
            <div class="ocard-time">19 ชั่วโมงที่แล้ว</div>
            <span class="ocard-badge"><i class="fa-solid fa-circle-check"></i> ขายแล้ว</span>
          </div>
        </div>
              <div class="ocard">
          <img src="https://img1.pic.in.th/images/IMG_2910.webp" class="ocard-img" loading="lazy">
          <div class="ocard-body">
            <div class="ocard-name">เทส</div>
            <div class="ocard-time">19 ชั่วโมงที่แล้ว</div>
            <span class="ocard-badge"><i class="fa-solid fa-circle-check"></i> ขายแล้ว</span>
          </div>
        </div>
              <div class="ocard">
          <img src="https://img1.pic.in.th/images/IMG_2910.webp" class="ocard-img" loading="lazy">
          <div class="ocard-body">
            <div class="ocard-name">เทส</div>
            <div class="ocard-time">19 ชั่วโมงที่แล้ว</div>
            <span class="ocard-badge"><i class="fa-solid fa-circle-check"></i> ขายแล้ว</span>
          </div>
        </div>
              <div class="ocard">
          <img src="https://img1.pic.in.th/images/IMG_2910.webp" class="ocard-img" loading="lazy">
          <div class="ocard-body">
            <div class="ocard-name">เทส</div>
            <div class="ocard-time">19 ชั่วโมงที่แล้ว</div>
            <span class="ocard-badge"><i class="fa-solid fa-circle-check"></i> ขายแล้ว</span>
          </div>
        </div>
              <div class="ocard">
          <img src="https://img1.pic.in.th/images/IMG_2910.webp" class="ocard-img" loading="lazy">
          <div class="ocard-body">
            <div class="ocard-name">เทส</div>
            <div class="ocard-time">19 ชั่วโมงที่แล้ว</div>
            <span class="ocard-badge"><i class="fa-solid fa-circle-check"></i> ขายแล้ว</span>
          </div>
        </div>
          </div>

    <!-- helpbtn (1000x500) -->
    <div class="row justify-content-center g-35 w-100 m-0">
                  <div class="col-6 col-lg-3 d-flex justify-content-center">
        <a href="contact.php" style="text-decoration:none;display:inline-block;">
          <div class="text-center">
            <img class="hbtn" src="https://img2.pic.in.th/IMG_29003b09c2e02d771618.webp" style="width:100%;max-width:300px;height:auto;border-radius:.5rem;box-shadow:0 4px 8px #00000025;" alt="">
          </div>
        </a>
      </div>
                        <div class="col-6 col-lg-3 d-flex justify-content-center">
        <a href="shop.php" style="text-decoration:none;display:inline-block;">
          <div class="text-center">
            <img class="hbtn" src="https://img2.pic.in.th/IMG_29003b09c2e02d771618.webp" style="width:100%;max-width:300px;height:auto;border-radius:.5rem;box-shadow:0 4px 8px #00000025;" alt="">
          </div>
        </a>
      </div>
                        <div class="col-6 col-lg-3 d-flex justify-content-center">
        <a href="angpao.php" style="text-decoration:none;display:inline-block;">
          <div class="text-center">
            <img class="hbtn" src="https://img2.pic.in.th/IMG_29003b09c2e02d771618.webp" style="width:100%;max-width:300px;height:auto;border-radius:.5rem;box-shadow:0 4px 8px #00000025;" alt="">
          </div>
        </a>
      </div>
                        <div class="col-6 col-lg-3 d-flex justify-content-center">
        <a href="home.php" style="text-decoration:none;display:inline-block;">
          <div class="text-center">
            <img class="hbtn" src="https://img2.pic.in.th/IMG_29003b09c2e02d771618.webp" style="width:100%;max-width:300px;height:auto;border-radius:.5rem;box-shadow:0 4px 8px #00000025;" alt="">
          </div>
        </a>
      </div>
                </div>

  </div>
</div>

<style>
.ocard-row {
  display: flex;
  gap: 8px;
  overflow-x: hidden;
  scrollbar-width: none;
  padding: 4px 2px;
}
.ocard-row::-webkit-scrollbar { display: none; }
.ocard {
  flex: 0 0 155px;
  display: flex;
  align-items: center;
  border-radius: 12px;
  background: #e8e9ee;
  overflow: hidden;
  transition: transform 0.15s ease;
  min-height: 82px;
}
.ocard:hover { transform: translateY(-3px); }
.ocard-img {
  width: 76px;
  height: 82px;
  object-fit: cover;
  flex-shrink: 0;
  display: block;
  border-radius: 12px 0 0 12px;
}
.ocard-body {
  flex: 1;
  min-width: 0;
  padding: 8px;
}
.ocard-name {
  font-weight: 600;
  color: var(--main);
  font-size: 0.8rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-bottom: 2px;
}
.ocard-time {
  color: #999;
  font-size: 0.68rem;
  margin-bottom: 5px;
}
.ocard-badge {
  background: #16a34a;
  color: #fff;
  font-size: 10.5px;
  padding: 2px 7px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  gap: 3px;
  white-space: nowrap;
}
.ocard-badge i { color: #fff; font-size: 10px; }
@media (max-width: 576px) {
  .ocard { flex: 0 0 138px; }
  .ocard-img { width: 64px; height: 74px; }
}
@media (min-width: 992px) {
  .ocard { flex: 0 0 170px; }
  .ocard-img { width: 84px; height: 90px; }
}
</style>

<script>
(() => {
  const scroll = document.getElementById('order-scroll');
  if (!scroll) return;
  const items = scroll.querySelectorAll('.ocard');
  if (items.length < 2) return;
  const originalWidth = scroll.scrollWidth;
  scroll.innerHTML += scroll.innerHTML;
  let speed = 0.8, isPaused = false;
  const loop = () => {
    if (!isPaused) {
      scroll.scrollLeft += speed;
      if (scroll.scrollLeft >= originalWidth) scroll.scrollLeft = 0;
    }
    requestAnimationFrame(loop);
  };
  requestAnimationFrame(loop);
  scroll.addEventListener('mouseenter', () => { isPaused = true; });
  scroll.addEventListener('mouseleave', () => { isPaused = false; });
  scroll.addEventListener('touchstart', () => { isPaused = true; }, { passive: true });
  scroll.addEventListener('touchend', () => { isPaused = false; }, { passive: true });
})();
</script>







    <!-- หมวดหมู่แนะนำ -->
   

        <center>
            <div class="col-12 col-lg-12  p-2 mb-2" style="border-radius: 1vh;">
                <div class="d-flex justify-content-between">
                    <div class="text-center text-lg-start">
                        <h2 class=" mt-2 mb-0 font-bold"><b>หมวดหมู่แนะนำ</b></h2>
                        <h5 class=" mb-0" style="color: var(--font)">Category Recommended</h5>
                    </div>
                    <a class="btn nav-link align-self-center bg-main mt-4 font-semibold" href="shop.php" style="height: fit-content;border-radius: 1vh;"><b style="color: #ffffff;">เลือกดูทั้งหมด</b></a>
                </div>
            </div>
        </center>
            
            <style>
                .cc {
                    width: 100%;
                    max-width: 250px;
                }

                @media only screen and (max-width: 1000px) {
                    .cc {
                        width: 100%;
                        max-width: 100vh;
                    }
                }
            </style>
            
                        <div class="row justify-content-center justify-content-lg-start">
                <?php
                $cat_cols = count($categories) <= 2 ? 6 : (count($categories) <= 4 ? 6 : 4);
                foreach ($categories as $cat):
                ?>
                <div class="col-12 col-lg-<?= $cat_cols ?> mb-3">
                    <a href="category.php?id=<?= $cat['id'] ?>">
                        <div class="img-anim content w-100">
                            <img class="bg" src="https://img1.pic.in.th/images/IMG_2909cc766b4a15867090.webp">
                            <div class="text font-bold">
                                <i class="fa-duotone <?= htmlspecialchars($cat['icon']) ?> me-2"></i><?= htmlspecialchars($cat['name']) ?>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
                    </a>
                </div>
                                </div>

            <center>
                <div class="col-12 col-lg-12  p-2 mb-2" style="border-radius: 1vh;">
                    <div class="d-flex justify-content-between">
                        <div class="text-center text-lg-start">
                            <h2 class=" mt-2 mb-0 font-bold"><b>สินค้าแนะนำ</b></h2>
                            <h5 class=" mb-0" style="color: var(--font)">Product Recommended</h5>
                        </div>
                        <a class="btn nav-link align-self-center bg-main mt-4 font-semibold" href="shop.php" style="height: fit-content;border-radius: 1vh;"><b style="color: #ffffff;">เลือกดูทั้งหมด</b></a>
                    </div>
                </div>
            </center>
    
        

            <style>
                .cc {
                    width: 100%;
                    max-width: 250px;
                }

                @media only screen and (max-width: 1000px) {
                    .cc {
                        width: 100%;
                        max-width: 100vh;
                    }
                }

                .card-anim-main {
                    border: 1px solid #ffffff00;
                    transition: all .5s ease;
                }

                .border-hov {
                    border: 1px solid #ccc;
                    transition: 0.3s ease-in-out;
                }

                .card-anim:hover .card-anim-main {
                    border: 1px solid var(--main);
                }
                .hot-badge {
    position: absolute;
    top: -20px;
    right: -20px;
    width: 65px;
    height: 65px;
    background: url('https://img5.pic.in.th/file/secure-sv1/Hot-.webp') no-repeat center;
    background-size: contain;
    z-index: 5;
    animation: pulse 1.5s infinite ease-in-out;
    pointer-events: none;
}
     .new-badge {
    position: absolute;
    top: -9.9px;
    right: -5.9px;
    width: 65px;
    height: 65px;
    background: url('https://img5.pic.in.th/file/secure-sv1/ChatGPT_Image_22_.._2568_05_42_16-removebg-preview-2-1.png') no-repeat center;
    background-size: contain;
    z-index: 5;
    animation: pulse 1.5s infinite ease-in-out;
    pointer-events: none;
}

            </style><style>
  .mb {
    display: none;
  }
  .pc {
    display: flex;
  }

  @media only screen and (max-width: 768px) {
    .card-product h5 {
      font-size: .9rem;
    }
    .card-product p {
      font-size: .6rem;
      margin-bottom: .3rem !important;
    }
    .mb {
      display: block;
    }
    .pc {
      display: none !important;
    }
    .card-product .btn-main {
      font-size: .55rem !important;
    }
  }

  .card-product {
    border-radius: 1rem;
    height: fit-content;
  }

  .normal-mouse {
    cursor: default;
  }

  a {
    text-decoration: none;
  }

  .product-img {
    height: 100%;
    width: 100%;
  }

  .fade-mask {
    -webkit-mask-image: linear-gradient(to top, rgba(0,0,0,0) 0%, rgba(0,0,0,1) 40%);
    mask-image: linear-gradient(to top, rgba(0,0,0,0) 0%, rgba(0,0,0,1) 40%);
    -webkit-mask-repeat: no-repeat;
    mask-repeat: no-repeat;
    -webkit-mask-size: 100% 100%;
    mask-size: 100% 100%;
  }

  .btn-buy {
    color: var(--main);
    background: var(--main-30);
    border: 1px solid var(--main);
    transition: all .5s ease;
  }
  .btn-buy.active {
    color: white;
    background-color: var(--main);
    border: 1px solid var(--main);
  }
  .btn-buy.active i {
    color: white !important;
  }
  .btn-buy i {
    color: var(--main);
    transition: all .5s ease;
  }
  .btn-buy:hover i {
    color: white;
  }
  .btn-buy:hover {
    color: white;
    background-color: var(--main);
    border: 1px solid var(--main);
  }

  @media only screen and (max-width: 500px) {
    .pd-sm-font {
      font-size: 13px !important;
    }
    .pd-h-font {
      font-size: 16px;
    }
  }.soldout-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 1vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ff0000;
    font-size: clamp(1.8rem, 8vw, 3.5rem);
    font-weight: bold;
    z-index: 5;
}

.soldout-overlay::after {
    content: "";
    display: block;
    width: 100%;
    text-align: center;
    line-height: 1;
    padding: 0 4px;
    word-break: break-word;
}

.soldout-overlay img {
    display: none;
}
.product-img {
    position: relative; /* สำคัญมาก ให้ overlay ซ้อนบนรูปได้ */
}
.soldout-gray {
    filter: grayscale(100%) brightness(70%);
    transition: 0.3s ease;
}

</style>


<div class="row justify-content-center justify-content-lg-start normal-mouse">
  <div class="col-6 col-md-6 col-lg-3 mb-4 justify-content-center"
       data-aos="fade-up" data-aos-duration="800">

    <div class="card-product bg-light">
      <div class="">
        
        
        <a href="buyd708.php?id=3">
          <div class="product-img">
            <center>
        <img
  class="img-fluid fade-mask "
  src="https://img1.pic.in.th/images/IMG_2910.webp"
  alt="product"
  onerror="this.onerror=null;this.src='https://img5.pic.in.th/file/secure-sv1/ChatGPT-Image-14-..-2568-22_11_46.jpeg';"
  style="
    width: 100%;
    max-width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 12px;
  "
>


            </center>
                        </div>

          <div class="p-3 pt-3 pb-1">
            <h5 class="text-strongest mb-1" style="word-wrap: break-word;">
              เทส            </h5>

            <!-- โชว์แบบ PC -->
            <div class="d-flex justify-content-between mb-2 pc">
              <div class="d-flex">
                <p class="text-main align-self-center m-0 h6 me-1">
                  <strong>คงเหลือ 273 ชิ้น</strong>
                </p>
              </div>
              <p class="text-white main-badge bg-main align-self-center m-0">
                <strong style="color: #ffffff;">
                  33 บาท
                </strong>
              </p>
            </div>

            <!-- โชว์แบบ Mobile -->
            <div class="mb text-center">
              <p class="text-main align-self-center m-0 h6 me-1">
                <strong>คงเหลือ 273 ชิ้น</strong>
              </p>
              <p class="text-main align-self-center m-0">
                <strong style="color: var(--main);">
                  33 บาท
                </strong>
              </p>
            </div>

            <center>
              <a class="btn-buy btn w-100 pd-sm-font mb-2 font-semibold"
                 href="buyd708.php?id=3"
                 style="border-radius: 10px;">
                <i class="fa-duotone fa-basket-shopping"></i> ซื้อเลย
              </a>
            </center>
          </div>
        </a>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-6 col-lg-3 mb-4 justify-content-center"
       data-aos="fade-up" data-aos-duration="800">

    <div class="card-product bg-light">
      <div class="">
        
        
        <a href="buydcfd.php?id=4">
          <div class="product-img">
            <center>
        <img
  class="img-fluid fade-mask soldout-gray"
  src="https://img1.pic.in.th/images/IMG_2910.webp"
  alt="product"
  onerror="this.onerror=null;this.src='https://img5.pic.in.th/file/secure-sv1/ChatGPT-Image-14-..-2568-22_11_46.jpeg';"
  style="
    width: 100%;
    max-width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 12px;
  "
>


            </center>
                      <div class="soldout-overlay">
            <!-- แบบข้อความธรรมดา -->
            <!-- SOLD OUT -->

            <!-- หรือใช้รูปแทน -->
            <img src="https://img5.pic.in.th/file/secure-sv1/soldout2921683eab1b756d.png" alt="">
        </div>
              </div>

          <div class="p-3 pt-3 pb-1">
            <h5 class="text-strongest mb-1" style="word-wrap: break-word;">
              เทส            </h5>

            <!-- โชว์แบบ PC -->
            <div class="d-flex justify-content-between mb-2 pc">
              <div class="d-flex">
                <p class="text-main align-self-center m-0 h6 me-1">
                  <strong>คงเหลือ 0 ชิ้น</strong>
                </p>
              </div>
              <p class="text-white main-badge bg-main align-self-center m-0">
                <strong style="color: #ffffff;">
                  44 บาท
                </strong>
              </p>
            </div>

            <!-- โชว์แบบ Mobile -->
            <div class="mb text-center">
              <p class="text-main align-self-center m-0 h6 me-1">
                <strong>คงเหลือ 0 ชิ้น</strong>
              </p>
              <p class="text-main align-self-center m-0">
                <strong style="color: var(--main);">
                  44 บาท
                </strong>
              </p>
            </div>

            <center>
              <a class="btn-buy btn w-100 pd-sm-font mb-2 font-semibold"
                 href="buydcfd.php?id=4"
                 style="border-radius: 10px;">
                <i class="fa-duotone fa-basket-shopping"></i> ซื้อเลย
              </a>
            </center>
          </div>
        </a>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-6 col-lg-3 mb-4 justify-content-center"
       data-aos="fade-up" data-aos-duration="800">

    <div class="card-product bg-light">
      <div class="">
        
                  <div class="new-badge"></div>
        
        <a href="buy0b30.php?id=2">
          <div class="product-img">
            <center>
        <img
  class="img-fluid fade-mask "
  src="https://img1.pic.in.th/images/IMG_2910.webp"
  alt="product"
  onerror="this.onerror=null;this.src='https://img5.pic.in.th/file/secure-sv1/ChatGPT-Image-14-..-2568-22_11_46.jpeg';"
  style="
    width: 100%;
    max-width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 12px;
  "
>


            </center>
                        </div>

          <div class="p-3 pt-3 pb-1">
            <h5 class="text-strongest mb-1" style="word-wrap: break-word;">
              เทส            </h5>

            <!-- โชว์แบบ PC -->
            <div class="d-flex justify-content-between mb-2 pc">
              <div class="d-flex">
                <p class="text-main align-self-center m-0 h6 me-1">
                  <strong>คงเหลือ 3 ชิ้น</strong>
                </p>
              </div>
              <p class="text-white main-badge bg-main align-self-center m-0">
                <strong style="color: #ffffff;">
                  22 บาท
                </strong>
              </p>
            </div>

            <!-- โชว์แบบ Mobile -->
            <div class="mb text-center">
              <p class="text-main align-self-center m-0 h6 me-1">
                <strong>คงเหลือ 3 ชิ้น</strong>
              </p>
              <p class="text-main align-self-center m-0">
                <strong style="color: var(--main);">
                  22 บาท
                </strong>
              </p>
            </div>

            <center>
              <a class="btn-buy btn w-100 pd-sm-font mb-2 font-semibold"
                 href="buy0b30.php?id=2"
                 style="border-radius: 10px;">
                <i class="fa-duotone fa-basket-shopping"></i> ซื้อเลย
              </a>
            </center>
          </div>
        </a>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-6 col-lg-3 mb-4 justify-content-center"
       data-aos="fade-up" data-aos-duration="800">

    <div class="card-product bg-light">
      <div class="">
        
        
        <a href="buyd61c.php?id=5">
          <div class="product-img">
            <center>
        <img
  class="img-fluid fade-mask soldout-gray"
  src="https://img1.pic.in.th/images/IMG_2910.webp"
  alt="product"
  onerror="this.onerror=null;this.src='https://img5.pic.in.th/file/secure-sv1/ChatGPT-Image-14-..-2568-22_11_46.jpeg';"
  style="
    width: 100%;
    max-width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 12px;
  "
>


            </center>
                      <div class="soldout-overlay">
            <!-- แบบข้อความธรรมดา -->
            <!-- SOLD OUT -->

            <!-- หรือใช้รูปแทน -->
            <img src="https://img5.pic.in.th/file/secure-sv1/soldout2921683eab1b756d.png" alt="">
        </div>
              </div>

          <div class="p-3 pt-3 pb-1">
            <h5 class="text-strongest mb-1" style="word-wrap: break-word;">
              เท            </h5>

            <!-- โชว์แบบ PC -->
            <div class="d-flex justify-content-between mb-2 pc">
              <div class="d-flex">
                <p class="text-main align-self-center m-0 h6 me-1">
                  <strong>คงเหลือ 0 ชิ้น</strong>
                </p>
              </div>
              <p class="text-white main-badge bg-main align-self-center m-0">
                <strong style="color: #ffffff;">
                  55 บาท
                </strong>
              </p>
            </div>

            <!-- โชว์แบบ Mobile -->
            <div class="mb text-center">
              <p class="text-main align-self-center m-0 h6 me-1">
                <strong>คงเหลือ 0 ชิ้น</strong>
              </p>
              <p class="text-main align-self-center m-0">
                <strong style="color: var(--main);">
                  55 บาท
                </strong>
              </p>
            </div>

            <center>
              <a class="btn-buy btn w-100 pd-sm-font mb-2 font-semibold"
                 href="buyd61c.php?id=5"
                 style="border-radius: 10px;">
                <i class="fa-duotone fa-basket-shopping"></i> ซื้อเลย
              </a>
            </center>
          </div>
        </a>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-6 col-lg-3 mb-4 justify-content-center"
       data-aos="fade-up" data-aos-duration="800">

    <div class="card-product bg-light">
      <div class="">
        
                  <div class="new-badge"></div>
        
        <a href="buy681a.php?id=1">
          <div class="product-img">
            <center>
        <img
  class="img-fluid fade-mask soldout-gray"
  src="https://img1.pic.in.th/images/IMG_2910.webp"
  alt="product"
  onerror="this.onerror=null;this.src='https://img5.pic.in.th/file/secure-sv1/ChatGPT-Image-14-..-2568-22_11_46.jpeg';"
  style="
    width: 100%;
    max-width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 12px;
  "
>


            </center>
                      <div class="soldout-overlay">
            <!-- แบบข้อความธรรมดา -->
            <!-- SOLD OUT -->

            <!-- หรือใช้รูปแทน -->
            <img src="https://img5.pic.in.th/file/secure-sv1/soldout2921683eab1b756d.png" alt="">
        </div>
              </div>

          <div class="p-3 pt-3 pb-1">
            <h5 class="text-strongest mb-1" style="word-wrap: break-word;">
              เทส            </h5>

            <!-- โชว์แบบ PC -->
            <div class="d-flex justify-content-between mb-2 pc">
              <div class="d-flex">
                <p class="text-main align-self-center m-0 h6 me-1">
                  <strong>คงเหลือ 0 ชิ้น</strong>
                </p>
              </div>
              <p class="text-white main-badge bg-main align-self-center m-0">
                <strong style="color: #ffffff;">
                  11 บาท
                </strong>
              </p>
            </div>

            <!-- โชว์แบบ Mobile -->
            <div class="mb text-center">
              <p class="text-main align-self-center m-0 h6 me-1">
                <strong>คงเหลือ 0 ชิ้น</strong>
              </p>
              <p class="text-main align-self-center m-0">
                <strong style="color: var(--main);">
                  11 บาท
                </strong>
              </p>
            </div>

            <center>
              <a class="btn-buy btn w-100 pd-sm-font mb-2 font-semibold"
                 href="buy681a.php?id=1"
                 style="border-radius: 10px;">
                <i class="fa-duotone fa-basket-shopping"></i> ซื้อเลย
              </a>
            </center>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>



            <!--<center>
                <div class="col-12 col-lg-12  p-2 mb-2" style="border-radius: 1vh;">
                    <div class="d-flex justify-content-between">
                        <div class="text-center text-lg-start">
                            <h2 class=" mt-2 mb-0 font-bold"><b>สุ่มรางวัล</b></h2>
                            <h5 class=" mb-0" style="color: var(--font)">Random Prizes</h5>
                        </div>
                        <a class="btn nav-link align-self-center bg-main mt-4 font-semibold" href="/random_wheel" style="height: fit-content;border-radius: 1vh;"><b style="color: #ffffff;">เลือกดูทั้งหมด</b></a>
                    </div>
                </div>
            </center>

            <div class="row justify-content-center justify-content-lg-start">

                
                <div class="col-12 col-lg-6 mb-3">
                    <a href="/play&wheel=3">
                        <div class="container-fluid p-0 bg-light border-hov p-3 mb-2 shadow" style="border-radius: 1vh;">
                            <div class="img-anim content w-100">
                                <img class="bg" src="https://media.discordapp.net/attachments/1178225356499603486/1178225396043493486/p1.png?ex=65755ee8&amp;is=6562e9e8&amp;hm=01646f86d75e073e2fd77ba68b0c1244abbd2ebc12dade23cb8dafcb9a0b9bbe&amp;=&amp;format=webp&amp;width=1800&amp;height=375">
                                <div class="text">
                                    spin 1                                </div>
                            </div>
                            <center>
                                <a class="btn-main btn w-100 pd-sm-font mb-0 mt-2 font-semibold" href="/play&wheel=3" style="border-radius: 10px;">เริ่มสุ่ม spin 1 เลย</a>
                            </center>
                        </div>
                    </a>
                </div>

                
                <div class="col-12 col-lg-6 mb-3">
                    <a href="/play&wheel=4">
                        <div class="container-fluid p-0 bg-light border-hov p-3 mb-2 shadow" style="border-radius: 1vh;">
                            <div class="img-anim content w-100">
                                <img class="bg" src="https://media.discordapp.net/attachments/1178225356499603486/1178225396043493486/p1.png?ex=65755ee8&amp;is=6562e9e8&amp;hm=01646f86d75e073e2fd77ba68b0c1244abbd2ebc12dade23cb8dafcb9a0b9bbe&amp;=&amp;format=webp&amp;width=1800&amp;height=375">
                                <div class="text">
                                    spinx                                </div>
                            </div>
                            <center>
                                <a class="btn-main btn w-100 pd-sm-font mb-0 mt-2 font-semibold" href="/play&wheel=4" style="border-radius: 10px;">เริ่มสุ่ม spinx เลย</a>
                            </center>
                        </div>
                    </a>
                </div>

                
            </div>-->

        </div>
    </div>

   
    <!-- </div>
</div> -->

    <script src="services/js/countup.js"></script>
</div>
</div>
</div>
</div>        
        <div class="modal fade" id="buy_count" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal_title"><i class="fa-duotone fa-cart-shopping"></i>&nbsp;&nbsp;สั่งซื้อสินค้า</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3 pb-2">
                        <div class="row mt-2">
                            <div class="col">
                                <hr>
                            </div>
                            <div class="col-auto">จำนวนสินค้าที่จะซื้อ</div>
                            <div class="col">
                                <hr>
                            </div>
                            <div class="mb-2">
                            </div>
                            <div class="d-flex justify-content-between pe-3 ps-3 mt-2">
                                <span class="m-0 align-self-center">สินค้าคงเหลือ 0 ชิ้น</span>
                                <span class="m-0 align-self-center" style="color: white; padding: 3.5px 5px; border-radius: 1vh; background-color: var(--main);">ยอดเงินคงเหลือ </span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="shop-btn" class="btn w-100" style="background-color: var(--main); color: #fff;" onclick="buybox()" data-id="" data-name="" data-price=""><i class=" fa-duotone fa-cart-shopping"></i>&nbsp;&nbsp;สั่งซื้้อเลย</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br />
<style>
.ft2-root{background:#f8f8f8;color:var(--font);font-family:'Kanit','Sarabun','Segoe UI',sans-serif;border-top:1px solid var(--main-opa-25);margin-top:48px}
.ft2-ticker-bar{background:var(--main);overflow:hidden;padding:10px 0}
.ft2-ticker-inner{display:flex;gap:64px;animation:ft2Tick 22s linear infinite;white-space:nowrap;width:max-content}
@keyframes ft2Tick{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.ft2-ticker-item{display:flex;align-items:center;gap:10px;font-size:12px;font-weight:700;color:#fff;letter-spacing:.08em;text-transform:uppercase;flex-shrink:0}
.ft2-main{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;padding:56px 48px 40px;max-width:1200px;margin:0 auto}
.ft2-logo-wrap{width:180px;height:180px;border:2px solid var(--main-opa-50);border-radius:24px;display:flex;align-items:center;justify-content:center;margin-bottom:16px;background:var(--main-opa-25);overflow:hidden;cursor:pointer;transition:border-color .2s;text-decoration:none}
.ft2-logo-wrap:hover{border-color:var(--main)}
.ft2-logo-wrap img{width:100%;height:100%;object-fit:contain;border-radius:20px;padding:8px}
.ft2-logo-placeholder{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;color:var(--font);font-size:10px;letter-spacing:.05em;opacity:.5}
.ft2-brand-name{font-size:30px;font-weight:700;color:var(--font);line-height:1.15;margin-bottom:20px}
.ft2-brand-name span{color:var(--main)}
.ft2-social-row{display:flex;gap:10px;margin-top:4px}
.ft2-social-btn{width:40px;height:40px;border-radius:10px;border:1px solid var(--main-opa-50);background:var(--main-opa-25);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;text-decoration:none}
.ft2-social-btn:hover{border-color:var(--main);background:var(--main-opa-50)}
.ft2-social-btn svg{width:16px;height:16px;fill:var(--font);opacity:.6;transition:all .2s}
.ft2-social-btn:hover svg{fill:var(--main);opacity:1}
.ft2-col-label{font-size:10px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--font);opacity:.4;margin-bottom:20px}
.ft2-col-links{list-style:none;padding:0;margin:0}
.ft2-col-links li{margin-bottom:12px}
.ft2-col-links a{color:var(--font);opacity:.6;text-decoration:none;font-size:14px;font-weight:400;display:flex;align-items:center;gap:8px;transition:all .18s}
.ft2-col-links a::before{content:'';width:4px;height:4px;border-radius:50%;background:var(--main-opa-50);flex-shrink:0;transition:background .18s}
.ft2-col-links a:hover{color:var(--main);opacity:1}
.ft2-col-links a:hover::before{background:var(--main)}
.ft2-divider{border:none;border-top:1px solid var(--main-opa-25);margin:0 48px}
.ft2-stripe{padding:14px 48px;max-width:1200px;margin:0 auto;overflow:hidden}
.ft2-stripe-inner{display:flex;gap:32px;animation:ft2Tick 18s linear infinite;white-space:nowrap;width:max-content}
.ft2-stripe-item{display:flex;align-items:center;gap:8px;font-size:11px;font-weight:600;color:var(--font);opacity:.3;letter-spacing:.1em;text-transform:uppercase;flex-shrink:0}
.ft2-stripe-diamond{color:var(--main);opacity:1;font-size:10px}
.ft2-bottom{max-width:1200px;margin:0 auto;padding:16px 48px 32px;display:flex;align-items:center;flex-wrap:wrap;gap:12px;border-top:1px solid var(--main-opa-25)}
.ft2-copy{font-size:12px;color:var(--font);opacity:.4}
@media(max-width:700px){.ft2-main{grid-template-columns:1fr 1fr;gap:32px;padding:40px 24px 32px}.ft2-main>div:first-child{grid-column:1/-1}.ft2-divider,.ft2-stripe,.ft2-bottom{margin-left:24px;margin-right:24px;padding-left:0;padding-right:0}}
</style>
<div class="ft2-root">
  <div class="ft2-ticker-bar">
    <div class="ft2-ticker-inner">
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
            <div class="ft2-ticker-item"><span style="font-size:14px">✦</span> ปลอดภัย</div>
          </div>
  </div>
  <div class="ft2-main">
    <div>
      <a href="<?= $siteLogo ?>" target="_blank" class="ft2-logo-wrap">
                  <img src="<?= $siteLogo ?>" alt="logo">
              </a>
      <div class="ft2-brand-name">Razex<br><span>Studio</span></div>
      <div class="ft2-social-row">
                <a href="https://discord.gg/YR76zwahrX" target="_blank" class="ft2-social-btn" title="Discord">
          <svg viewBox="0 0 24 24"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028 14.09 14.09 0 0 0 1.226-1.994.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03z"/></svg>
        </a>
                        <a href="https://www.facebook.com/profile.php?id=61584070599179" target="_blank" class="ft2-social-btn" title="Facebook">
          <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        </a>
                      </div>
    </div>
    <div>
      <p class="ft2-col-label">Navigate</p>
      <ul class="ft2-col-links">
        <li><a href="home.php">หน้าหลัก</a></li>
        <li><a href="shop.php">ซื้อสินค้า</a></li>
        <li><a href="random_wheel.php">มินิเกม</a></li>
        <li><a href="contact.php">ช่องทางติดต่อ</a></li>
        <li><a href="angpao.php">เติมเงิน</a></li>
      </ul>
    </div>
    <div>
      <p class="ft2-col-label">Services</p>
      <ul class="ft2-col-links">
        <li><a href="service.php">บริการทั้งหมด</a></li>
        <li><a href="redeem.php">กรอกโค้ด</a></li>
        <li><a href="slip.php">โอนธนาคาร</a></li>
        <li><a href="history.php">ประวัติการซื้อ</a></li>
      </ul>
    </div>
    <div>
      <p class="ft2-col-label">Support</p>
      <ul class="ft2-col-links">
        <li><a href="https://discord.gg/YR76zwahrX" target="_blank">Discord</a></li>        <li><a href="https://www.facebook.com/profile.php?id=61584070599179" target="_blank">Facebook</a></li>                <li><a href="history.php">ตรวจสอบออเดอร์</a></li>
      </ul>
    </div>
  </div>
  <hr class="ft2-divider">
  <div class="ft2-stripe">
    <div class="ft2-stripe-inner">
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
            <span class="ft2-stripe-item"><span class="ft2-stripe-diamond">✦</span>ปลอดภัย</span>
          </div>
  </div>
  <div class="ft2-bottom" style="flex-direction:column;align-items:center;text-align:center;gap:6px;padding:24px 48px 28px;">
    <p style="font-size:14px;font-weight:700;color:var(--font);margin:0;">
      &copy; 2026 &ndash; <?= $siteName ?>    </p>
    <p style="font-size:13px;font-weight:700;color:var(--font);margin:0;">
      Power by <a href="https://www.facebook.com/profile.php?id=61584070599179" target="_blank" style="color:var(--main);text-decoration:none;" onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'"><?= $siteName ?></a>
    </p>
    <a href="https://www.facebook.com/profile.php?id=61584070599179" target="_blank"
       style="font-size:13px;font-weight:600;color:var(--font);opacity:.5;text-decoration:none;margin-top:4px;transition:opacity .2s;"
       onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.5'">
      แจ้งปัญหาร้านค้าโกง / กดเพื่อติดต่อเรา
    </a>
  </div>
</div>

            <script>
                async function shake_alert(status, result) {
                    if (status) {
                        if (result.salt == "prize") {
                            // await GShake();
                            Swal.fire({
                                icon: 'success',
                                title: 'สำเร็จ',
                                text: result.message
                            }).then(function() {
                                window.location = "history.php";
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'เสียใจด้วย',
                                text: result.message
                            });
                        }
                    } else {
                        if (result.salt == "salt") {
                            // await GShake();
                            Swal.fire({
                                icon: 'error',
                                title: 'เสียใจด้วย',
                                text: result.message
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'ผิดพลาด',
                                text: result.message
                            });
                        }
                    }
                }

          function buybox() {
    var name = $("#shop-btn").attr("data-name");
    var basePrice = parseFloat($("#shop-btn").attr("data-price"));
    var count = parseInt($("#b_count").val());
    var discountCode = $("#discountCode").val().trim(); // ✅ รับโค้ดส่วนลด
    var discountValue = 0;
    var discountType = null;
    var finalPrice = basePrice * count;

    // ✅ ตรวจสอบว่ามีส่วนลดหรือไม่ (จากข้อความใน #discountResult)
    const discountInfo = $("#discountResult").text();
    if (discountInfo.includes("%")) {
        const percent = parseFloat(discountInfo.match(/\d+/)[0] || 0);
        discountType = "percent";
        discountValue = percent;
        finalPrice = finalPrice - (finalPrice * (percent / 100));
    } else if (discountInfo.includes("บาท")) {
        const baht = parseFloat(discountInfo.match(/\d+/)[0] || 0);
        discountType = "fixed";
        discountValue = baht;
        finalPrice = Math.max(finalPrice - baht, 0);
    }

    // ✅ เตรียมข้อมูลส่งไป PHP
    var formData = new FormData();
    formData.append('id', $("#shop-btn").attr("data-id"));
    formData.append('count', count);
    if (discountCode) formData.append('discount_code', discountCode); // ส่งโค้ดส่วนลดด้วย

    // ✅ ยืนยันราคาหลังหักส่วนลด
    Swal.fire({
        title: 'ยืนยันการสั่งซื้อ?',
        html: `
            <div style="text-align:left; color: #000">
                <b style="color: #000">สินค้า:</b> ${name}<br>
                <b style="color: #000">จำนวน:</b> ${count} ชิ้น<br>
                <b style="color: #000">ราคาต่อชิ้น:</b> ${basePrice.toLocaleString()} บาท<br>
                ${discountCode ? `<b style="color: #000">โค้ดส่วนลด:</b> ${discountCode} (${discountType === "percent" ? discountValue + "%" : discountValue + " บาท"})<br>` : ""}
                <hr>
                <b style="color: #000">ราคาสุทธิ:</b> <span style="color:var(--main);font-size:1.2em;">${finalPrice.toLocaleString()} บาท</span>
            </div>
        `,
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
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#btn_buyid').attr('disabled', 'disabled');
                    $('#btn_buyid').html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>รอสักครู่...');
                },
            }).done(function(res) {
                console.log(res);
                shake_alert(true, res);
                $('#btn_buyid').html('<i class="fa-duotone fa-shopping-cart mr-1"></i>สั่งซื้อสินค้า');
                $('#btn_buyid').removeAttr('disabled');
            }).fail(function(jqXHR) {
                console.log(jqXHR);
                var res = jqXHR.responseJSON;
                shake_alert(false, res);
                $('#btn_buyid').html('<i class="fa-duotone fa-shopping-cart mr-1"></i>สั่งซื้อสินค้า');
                $('#btn_buyid').removeAttr('disabled');
            });
        }
    });
}


                
            </script>
            <script>
                // var options = {
                //     strings: [``],
                //     typeSpeed: 40,
                //     color: "#fff"
                // };
  // var typed = new Typed('#typing', options);
            </script>
            <!-- ตัวไฟล์กัน f12 และ คลิ๊กขวา -->
         <script>

</script>
<script>
    setTimeout(() => {
     window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }, 2000);
</script>


    <script src="services/js/bgm.js"></script>
<script src="services/js/premium.js" defer></script>
</body>

    
<!-- Mirrored from razex.xyz/service by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 08 Apr 2026 12:01:23 GMT -->
</html>
