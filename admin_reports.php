<?php
// Razex – หน้ารายงานแอดมิน: กราฟรายได้ 14 วัน, สินค้าขายดี, สต็อกใกล้หมด, จัดการรีวิว
session_start();
require_once __DIR__ . '/db.php';

$me = null;
foreach (json_read('users.json') as $u) {
    if (isset($_SESSION['user_id']) && (int)$u['id'] === (int)$_SESSION['user_id']) { $me = $u; break; }
}
if (!$me || (int)($me['role'] ?? 0) !== 1) { header('Location: home.php'); exit; }

$siteName = 'Razex Admin';
$LOW_STOCK = 5;

// ---- ลบรีวิว ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_review') {
    $rid = (int)($_POST['review_id'] ?? 0);
    $reviews = array_values(array_filter(json_read('reviews.json'), fn($r) => (int)$r['id'] !== $rid));
    json_write('reviews.json', $reviews);
    header('Location: admin_reports.php?done=1#reviews'); exit;
}

$orders   = json_read('orders.json');
$products = json_read('products.json');
$reviews  = json_read('reviews.json');

// ---- รายได้ 14 วันล่าสุด ----
$days = [];
for ($i = 13; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i day"));
    $days[$d] = ['rev' => 0.0, 'cnt' => 0];
}
$totalRev = 0.0;
foreach ($orders as $o) {
    $totalRev += (float)$o['total'];
    $d = substr((string)$o['created_at'], 0, 10);
    if (isset($days[$d])) { $days[$d]['rev'] += (float)$o['total']; $days[$d]['cnt']++; }
}
$labels = array_map(fn($d) => date('d/m', strtotime($d)), array_keys($days));
$revs   = array_map(fn($x) => round($x['rev'], 2), array_values($days));
$cnts   = array_map(fn($x) => $x['cnt'], array_values($days));

// ---- สินค้าขายดี (ตามจำนวนชิ้น) ----
$sold = [];
foreach ($orders as $o) {
    $n = $o['product_name'] ?? '-';
    $sold[$n] = ($sold[$n] ?? 0) + (int)($o['count'] ?? 1);
}
arsort($sold);
$topSold = array_slice($sold, 0, 5, true);

// ---- สต็อกใกล้หมด ----
$lowStock = array_values(array_filter($products, fn($p) => (int)($p['stock'] ?? 0) <= $LOW_STOCK));
usort($lowStock, fn($a, $b) => (int)$a['stock'] <=> (int)$b['stock']);

// ---- รีวิว ----
$pMap = [];
foreach ($products as $p) $pMap[(int)$p['id']] = $p['name'];
$reviewsSorted = array_reverse($reviews);
$avgAll = count($reviews) ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 2) : 0;
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>รายงานแอดมิน – <?= htmlspecialchars($siteName) ?></title>
<link href="services/vendor/bootstrap-5.1.3/bootstrap.min.css" rel="stylesheet">
<link href="https://kit-pro.fontawesome.com/releases/v7.1.0/css/pro.min.css" rel="stylesheet">
<link href="services/vendor/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="services/styles/admin.css">
<link rel="stylesheet" href="services/styles/admin-premium.css">
<style>
.rp-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 22px; }
.rp-kpi { padding: 20px; }
.rp-kpi .v { font-size: 28px; font-weight: 800; background: linear-gradient(90deg,#39c3fe,#c4b5fd); -webkit-background-clip: text; background-clip: text; color: transparent; }
.rp-kpi .l { color: #9aa3c7; font-size: 13px; }
.rp-panel { padding: 20px; margin-bottom: 22px; }
.rp-panel h5 { font-weight: 700; margin-bottom: 14px; }
.rp-stars { color: #ffb547; letter-spacing: 2px; }
.rp-low { color: #ff6b8a; font-weight: 700; }
.rp-bar { height: 8px; border-radius: 99px; background: rgba(255,255,255,.08); overflow: hidden; }
.rp-bar > span { display: block; height: 100%; background: linear-gradient(90deg,#39c3fe,#7c5cff); border-radius: 99px; }
.rp-back { color: #9aa3c7; text-decoration: none; }
.rp-back:hover { color: #fff; }
</style>
</head>
<body data-no-site-music>
<div class="admin-topbar">
    <div class="brand"><i class="fa-solid fa-chart-column"></i> รายงานแอดมิน</div>
    <div class="topbar-right">
        <a href="admin.php" class="rp-back"><i class="fa-solid fa-arrow-left me-1"></i>กลับแผงควบคุม</a>
        <a href="home.php"><i class="fa-solid fa-house me-1"></i>หน้าหลัก</a>
    </div>
</div>

<div class="container-fluid px-3 px-md-4 py-4" style="max-width:1200px;">
    <h2 class="mb-4" style="font-weight:800;">ภาพรวมร้าน</h2>

    <div class="rp-grid">
        <div class="card rp-kpi"><div class="l">รายได้รวม</div><div class="v"><?= number_format($totalRev, 2) ?> ฿</div></div>
        <div class="card rp-kpi"><div class="l">คำสั่งซื้อทั้งหมด</div><div class="v"><?= number_format(count($orders)) ?></div></div>
        <div class="card rp-kpi"><div class="l">สินค้าใกล้หมด (≤ <?= $LOW_STOCK ?>)</div><div class="v"><?= count($lowStock) ?></div></div>
        <div class="card rp-kpi"><div class="l">คะแนนรีวิวเฉลี่ย</div><div class="v"><?= $avgAll ?: '-' ?> / 5</div></div>
    </div>

    <div class="card rp-panel">
        <h5><i class="fa-solid fa-chart-line me-2" style="color:#39c3fe"></i>รายได้ 14 วันล่าสุด</h5>
        <canvas id="revChart" height="90"></canvas>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card rp-panel h-100">
                <h5><i class="fa-solid fa-fire me-2" style="color:#ffb547"></i>สินค้าขายดี 5 อันดับ</h5>
                <?php if (!$topSold): ?>
                    <p class="text-secondary mb-0">ยังไม่มีคำสั่งซื้อ</p>
                <?php endif; ?>
                <?php $max = $topSold ? max($topSold) : 1; foreach ($topSold as $name => $qty): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1"><span><?= htmlspecialchars($name) ?></span><strong><?= $qty ?> ชิ้น</strong></div>
                        <div class="rp-bar"><span style="width:<?= round($qty / $max * 100) ?>%"></span></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card rp-panel h-100">
                <h5><i class="fa-solid fa-triangle-exclamation me-2" style="color:#ff6b8a"></i>สต็อกใกล้หมด</h5>
                <?php if (!$lowStock): ?>
                    <p class="text-secondary mb-0">ทุกสินค้ามีสต็อกเพียงพอ</p>
                <?php else: ?>
                <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead><tr><th>สินค้า</th><th class="text-end">คงเหลือ</th></tr></thead>
                    <tbody>
                    <?php foreach ($lowStock as $p): ?>
                        <tr><td><?= htmlspecialchars($p['name']) ?></td>
                            <td class="text-end rp-low"><?= (int)$p['stock'] ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card rp-panel" id="reviews">
        <h5><i class="fa-solid fa-star me-2" style="color:#ffb547"></i>จัดการรีวิวสินค้า</h5>
        <?php if (isset($_GET['done'])): ?>
            <div class="alert alert-success py-2">ลบรีวิวแล้ว</div>
        <?php endif; ?>
        <?php if (!$reviewsSorted): ?>
            <p class="text-secondary mb-0">ยังไม่มีรีวิว</p>
        <?php else: ?>
        <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead><tr><th>วันที่</th><th>สินค้า</th><th>ผู้รีวิว</th><th>คะแนน</th><th>ความเห็น</th><th class="no-export"></th></tr></thead>
            <tbody>
            <?php foreach ($reviewsSorted as $r): ?>
                <tr>
                    <td><?= htmlspecialchars(substr($r['created_at'], 0, 16)) ?></td>
                    <td><?= htmlspecialchars($pMap[(int)$r['product_id']] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['username']) ?></td>
                    <td class="rp-stars"><?= str_repeat('★', (int)$r['rating']) ?><span style="opacity:.25"><?= str_repeat('★', 5 - (int)$r['rating']) ?></span></td>
                    <td style="max-width:320px;"><?= htmlspecialchars($r['comment'] ?? '') ?: '<span class="text-secondary">-</span>' ?></td>
                    <td class="no-export">
                        <form method="post" onsubmit="return confirm('ลบรีวิวนี้?');">
                            <input type="hidden" name="action" value="delete_review">
                            <input type="hidden" name="review_id" value="<?= (int)$r['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="services/vendor/chartjs/chart.umd.min.js"></script>
<script>
(function () {
    var labels = <?= json_encode($labels, JSON_UNESCAPED_UNICODE) ?>;
    var revs = <?= json_encode($revs) ?>;
    var cnts = <?= json_encode($cnts) ?>;
    if (!window.Chart) return;
    var ctx = document.getElementById('revChart');
    var grad = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
    grad.addColorStop(0, 'rgba(57,195,254,.45)');
    grad.addColorStop(1, 'rgba(57,195,254,0)');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'รายได้ (฿)', data: revs, borderColor: '#39c3fe', backgroundColor: grad, fill: true, tension: .35, pointRadius: 3, yAxisID: 'y' },
                { label: 'จำนวนออเดอร์', data: cnts, borderColor: '#c4b5fd', borderDash: [6, 4], tension: .35, pointRadius: 2, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { labels: { color: '#9aa3c7' } } },
            scales: {
                x: { ticks: { color: '#9aa3c7' }, grid: { color: 'rgba(255,255,255,.05)' } },
                y: { position: 'left', ticks: { color: '#9aa3c7' }, grid: { color: 'rgba(255,255,255,.05)' } },
                y1: { position: 'right', ticks: { color: '#9aa3c7', precision: 0 }, grid: { display: false } }
            }
        }
    });
})();
</script>
<script src="services/js/bgm.js"></script>
</body>
</html>
