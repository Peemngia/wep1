<?php
// Razex – รายการสินค้าที่ถูกใจ
session_start();
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$uid = (int)$_SESSION['user_id'];
$products = json_read('products.json');
$pMap = [];
foreach ($products as $p) $pMap[(int)$p['id']] = $p;

$items = [];
foreach (array_reverse(json_read('wishlist.json')) as $w) {
    if ((int)$w['user_id'] === $uid && isset($pMap[(int)$w['product_id']])) {
        $items[] = ['p' => $pMap[(int)$w['product_id']], 'at' => $w['created_at']];
    }
}
$siteName = 'Razex Studio';
$siteLogo = 'https://img2.pic.in.th/-Razex.webp';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>รายการโปรด – <?= htmlspecialchars($siteName) ?></title>
<link rel="shortcut icon" href="<?= htmlspecialchars($siteLogo) ?>">
<link rel="stylesheet" href="services/styles/styles.css">
<link rel="stylesheet" href="services/styles/theme.css">
<link rel="stylesheet" href="services/styles/responsive.css">
<link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet">
<link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
<link href="services/vendor/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="services/styles/premium.css">
<style>
.wl-wrap { max-width: 1100px; margin: 40px auto; padding: 0 16px; }
.wl-head { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:22px; }
.wl-head h1 { font-size: 1.8rem; font-weight: 800; margin: 0; }
.wl-head h1 i { color: #f43f5e; }
.wl-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(230px,1fr)); gap:18px; }
.wl-card { background: var(--pm-surface); border:1px solid var(--pm-border); border-radius: var(--pm-radius); overflow:hidden; box-shadow: var(--pm-shadow); transition: transform .3s var(--ease), box-shadow .3s; display:flex; flex-direction:column; }
.wl-card:hover { transform: translateY(-5px); box-shadow: var(--pm-shadow-hover); }
.wl-img { aspect-ratio: 4/3; background: rgba(var(--main-rgb),.08); display:grid; place-items:center; overflow:hidden; }
.wl-img img { width:100%; height:100%; object-fit:cover; }
.wl-img i { font-size: 2.4rem; color: var(--main); }
.wl-body { padding: 14px 16px; display:flex; flex-direction:column; gap:8px; flex:1; }
.wl-name { font-weight:700; color: var(--pm-text); text-decoration:none; }
.wl-price { font-weight:800; color: var(--main); }
.wl-stock { font-size:.85rem; color: var(--pm-text-soft); }
.wl-stock.out { color:#e11d48; }
.wl-actions { display:flex; gap:8px; margin-top:auto; }
.wl-actions .btn { flex:1; border-radius: 999px; }
.wl-empty { text-align:center; padding: 60px 20px; color: var(--pm-text-soft); }
.wl-empty i { font-size: 3rem; color: #f43f5e; opacity:.6; }
</style>
</head>
<body>
<div class="wl-wrap">
    <div class="wl-head">
        <h1><i class="fa-solid fa-heart"></i> รายการโปรดของฉัน</h1>
        <a href="shop.php" class="btn btn-outline-primary"><i class="fa-solid fa-bag-shopping me-1"></i>เลือกซื้อสินค้าต่อ</a>
    </div>

    <?php if (!$items): ?>
        <div class="wl-empty">
            <i class="fa-solid fa-heart-crack"></i>
            <p class="mt-3 mb-0">ยังไม่มีสินค้าในรายการโปรด<br>กดปุ่มหัวใจในหน้าสินค้าเพื่อบันทึกไว้ที่นี่</p>
        </div>
    <?php else: ?>
    <div class="wl-grid">
        <?php foreach ($items as $it): $p = $it['p']; $out = (int)$p['stock'] <= 0; ?>
        <div class="wl-card">
            <a class="wl-img" href="product.php?id=<?= (int)$p['id'] ?>">
                <?php if (!empty($p['image_url'])): ?>
                    <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                <?php else: ?>
                    <i class="fa-solid fa-box-open"></i>
                <?php endif; ?>
            </a>
            <div class="wl-body">
                <a class="wl-name" href="product.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a>
                <div class="wl-price"><?= number_format((float)$p['price']) ?> ฿</div>
                <div class="wl-stock <?= $out ? 'out' : '' ?>"><?= $out ? 'สินค้าหมด' : 'คงเหลือ ' . (int)$p['stock'] . ' ชิ้น' ?></div>
                <div class="wl-actions">
                    <a class="btn btn-primary btn-sm" href="product.php?id=<?= (int)$p['id'] ?>">ดูสินค้า</a>
                    <form method="post" action="services/wishlist.php" class="m-0">
                        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                        <input type="hidden" name="back" value="wishlist.php">
                        <button class="btn btn-outline-danger btn-sm" type="submit" title="เอาออก"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<script src="services/vendor/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
<script src="services/js/premium.js" defer></script>
<script src="services/js/bgm.js"></script>
</body>
</html>
