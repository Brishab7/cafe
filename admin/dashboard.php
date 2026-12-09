<?php
declare(strict_types=1);
$adminTitle = 'Dashboard & Analytics';
require __DIR__ . '/includes/admin_header.php';

$pdo = getDB();

$stats = [
    'total_products'    => (int)$pdo->query('SELECT COUNT(*) FROM menu_products')->fetchColumn(),
    'avail_products'    => (int)$pdo->query('SELECT COUNT(*) FROM menu_products WHERE is_available = 1')->fetchColumn(),
    'unavail_products'  => (int)$pdo->query('SELECT COUNT(*) FROM menu_products WHERE is_available = 0')->fetchColumn(),
    'featured_products' => (int)$pdo->query('SELECT COUNT(*) FROM menu_products WHERE is_featured = 1')->fetchColumn(),
    'pending_res'       => (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn(),
    'confirmed_res'     => (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'confirmed'")->fetchColumn(),
    'unread_msgs'       => (int)$pdo->query('SELECT COUNT(*) FROM customer_messages WHERE is_read = 0')->fetchColumn(),
    'pending_reviews'   => (int)$pdo->query('SELECT COUNT(*) FROM customer_feedback WHERE is_approved = 0')->fetchColumn(),
    'visitors_30d'      => (int)$pdo->query('SELECT COUNT(DISTINCT visitor_hash) FROM page_views WHERE viewed_at >= NOW() - INTERVAL 30 DAY')->fetchColumn(),
    'pageviews_30d'     => (int)$pdo->query('SELECT COUNT(*) FROM page_views WHERE viewed_at >= NOW() - INTERVAL 30 DAY')->fetchColumn(),
];

$availPercent = $stats['total_products'] > 0
    ? (int)round(($stats['avail_products'] / $stats['total_products']) * 100)
    : 0;

// 7-day traffic trend from real page_views
$rawTrend = $pdo->query(
    "SELECT DATE(viewed_at) AS day_date, COUNT(*) AS views, COUNT(DISTINCT visitor_hash) AS visitors
     FROM page_views
     WHERE viewed_at >= CURDATE() - INTERVAL 6 DAY
     GROUP BY DATE(viewed_at)
     ORDER BY day_date ASC"
)->fetchAll();

$trendMap = [];
foreach ($rawTrend as $row) {
    $trendMap[$row['day_date']] = [
        'views'    => (int)$row['views'],
        'visitors' => (int)$row['visitors'],
    ];
}

$last7Days = [];
$maxDayViews = 1;
for ($i = 6; $i >= 0; $i--) {
    $dt = date('Y-m-d', strtotime("-{$i} days"));
    $views = $trendMap[$dt]['views'] ?? 0;
    $visitors = $trendMap[$dt]['visitors'] ?? 0;
    if ($views > $maxDayViews) {
        $maxDayViews = $views;
    }
    $last7Days[] = [
        'label'    => date('D', strtotime($dt)),
        'fullDate' => date('M j', strtotime($dt)),
        'views'    => $views,
        'visitors' => $visitors,
    ];
}

// Most-viewed menu products
$topProducts = $pdo->query(
    'SELECT p.id, p.name, p.price_npr, p.view_count, c.name AS category_name
     FROM menu_products p
     JOIN menu_categories c ON p.category_id = c.id
     WHERE p.view_count > 0
     ORDER BY p.view_count DESC
     LIMIT 6'
)->fetchAll();
$maxProductViews = !empty($topProducts) ? max(1, (int)$topProducts[0]['view_count']) : 1;

// Popular menu categories
$topCategories = $pdo->query(
    'SELECT c.name, COALESCE(SUM(p.view_count), 0) AS total_views, COUNT(p.id) AS item_count
     FROM menu_categories c
     LEFT JOIN menu_products p ON p.category_id = c.id
     GROUP BY c.id
     HAVING total_views > 0
     ORDER BY total_views DESC
     LIMIT 5'
)->fetchAll();
$maxCategoryViews = !empty($topCategories) ? max(1, (int)$topCategories[0]['total_views']) : 1;

// Upcoming pending reservations
$upcomingPending = $pdo->query(
    "SELECT reference_code, customer_name, phone, reservation_date, reservation_time, guests
     FROM reservations
     WHERE status = 'pending'
     ORDER BY reservation_date ASC, reservation_time ASC
     LIMIT 5"
)->fetchAll();
?>

<style>
/* Revival / editorial premium dashboard */
:root {
    --rd-ink:#20231f; --rd-muted:#85877f; --rd-line:#e9e8e1;
    --rd-paper:#fbfaf7; --rd-white:#fff; --rd-olive:#66745a;
    --rd-olive-dark:#46523d; --rd-soft:#f1f2eb; --rd-gold:#b69a68;
}
.premium-dashboard{color:var(--rd-ink);font-family:inherit;padding-bottom:30px}
.premium-dashboard *{box-sizing:border-box}
.rd-topline{display:flex;align-items:center;justify-content:space-between;gap:18px;margin:2px 0 25px}
.rd-heading{display:flex;align-items:flex-start;gap:15px}
.rd-mark{width:46px;height:46px;border-radius:15px;background:var(--rd-ink);color:#fff;display:grid;place-items:center;font-family:Georgia,serif;font-size:22px;flex:none}
.rd-overline{font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--rd-olive);font-weight:800;margin:1px 0 7px}
.rd-title{font-family:Georgia,'Times New Roman',serif;font-size:clamp(27px,3vw,37px);font-weight:500;letter-spacing:-.045em;line-height:1.05;margin:0}
.rd-subtitle{font-size:13px;color:var(--rd-muted);margin:8px 0 0}
.rd-date{font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#73766e;white-space:nowrap}
.rd-actions{display:flex;gap:9px;flex-wrap:wrap;margin-bottom:23px}
.rd-action{display:inline-flex;align-items:center;gap:9px;padding:11px 15px;border-radius:9px;background:#fff;border:1px solid var(--rd-line);color:var(--rd-ink);text-decoration:none;font-size:12px;font-weight:700;transition:.2s}
.rd-action.primary{background:var(--rd-olive-dark);border-color:var(--rd-olive-dark);color:#fff}
.rd-action:hover{transform:translateY(-2px);box-shadow:0 8px 22px #25291d12}
.rd-action .rd-arrow{font-size:15px;opacity:.7}
.rd-section-label{display:flex;align-items:center;gap:12px;margin:27px 0 13px}
.rd-section-label span{font-size:10px;letter-spacing:.18em;text-transform:uppercase;color:#8b8d84;font-weight:800;white-space:nowrap}
.rd-section-label:after{content:"";height:1px;background:var(--rd-line);width:100%}
.rd-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}
.rd-kpi{position:relative;overflow:hidden;background:var(--rd-white);border:1px solid var(--rd-line);border-radius:13px;padding:18px 19px 17px;min-height:142px;box-shadow:0 3px 14px #1d241008;transition:.22s}
.rd-kpi:hover{transform:translateY(-3px);box-shadow:0 14px 30px #1d24100e}
.rd-kpi.dark{background:var(--rd-ink);border-color:var(--rd-ink);color:#fff}
.rd-kpi-head{display:flex;align-items:center;justify-content:space-between;gap:8px}
.rd-kpi-label{font-size:10px;text-transform:uppercase;letter-spacing:.12em;font-weight:800;color:#85877f}
.rd-kpi.dark .rd-kpi-label{color:#c2c7bb}
.rd-kpi-icon{width:29px;height:29px;border-radius:9px;background:var(--rd-soft);color:var(--rd-olive-dark);display:grid;place-items:center;font-size:13px}
.rd-kpi.dark .rd-kpi-icon{background:#ffffff19;color:#fff}
.rd-kpi-value{display:block;font-family:Georgia,serif;font-size:37px;line-height:1;margin:18px 0 8px;letter-spacing:-.05em;font-weight:500}
.rd-kpi-value small{font-family:inherit;font-size:18px;color:#9a9b94;letter-spacing:0}
.rd-kpi-foot{font-size:11px;color:#898b83}
.rd-kpi.dark .rd-kpi-foot{color:#c1c5bb}
.rd-chip{display:inline-flex;align-items:center;padding:5px 8px;border-radius:20px;background:#f3f4ef;color:#68745c;font-size:9px;font-weight:800;letter-spacing:.04em}
.rd-chip.warn{background:#fbf1df;color:#956b2b}
.rd-progress{height:4px;background:#eceee7;border-radius:20px;overflow:hidden;margin:11px 0 9px}
.rd-progress span{display:block;height:100%;background:var(--rd-olive);border-radius:20px}
.rd-grid{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:15px;margin-top:15px}
.rd-panel{background:#fff;border:1px solid var(--rd-line);border-radius:14px;padding:21px 22px;min-width:0;box-shadow:0 3px 14px #1d241008}
.rd-panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:20px}
.rd-eyebrow{display:block;font-size:9px;letter-spacing:.17em;text-transform:uppercase;color:var(--rd-olive);font-weight:800;margin-bottom:7px}
.rd-panel-title{font-family:Georgia,serif;font-weight:500;font-size:21px;letter-spacing:-.025em;margin:0}
.rd-panel-note{font-size:10px;color:#96988f;border:1px solid var(--rd-line);border-radius:20px;padding:6px 9px;white-space:nowrap}
.rd-link{font-size:11px;color:var(--rd-olive-dark);font-weight:800;text-decoration:none;white-space:nowrap}
.rd-link:hover{text-decoration:underline}
.rd-chart{height:205px;display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:12px;align-items:stretch;padding:5px 2px 0}
.rd-chart-col{display:flex;flex-direction:column;align-items:center;min-width:0}
.rd-chart-value{font-size:10px;font-weight:800;color:#62665c;height:20px}
.rd-chart-track{height:142px;width:100%;max-width:39px;background:#f2f3ee;border-radius:7px 7px 3px 3px;display:flex;align-items:flex-end;overflow:hidden}
.rd-chart-fill{width:100%;background:linear-gradient(180deg,#8d9a7b 0%,#536449 100%);border-radius:7px 7px 2px 2px;min-height:3px;transition:height .4s}
.rd-chart-day{font-size:10px;font-weight:800;margin-top:10px;color:#44483f}
.rd-chart-date{font-size:9px;color:#a0a197;margin-top:3px}
.rd-chart-legend{display:flex;align-items:center;gap:7px;font-size:10px;color:#8b8d84;margin-top:9px}
.rd-dot{width:7px;height:7px;border-radius:50%;background:var(--rd-olive)}
.rd-rank-list{display:flex;flex-direction:column;gap:17px}
.rd-rank-row{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:7px}
.rd-rank-name{font-size:12px;font-weight:750;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.rd-rank-index{font-family:Georgia,serif;color:#a3a59c;font-size:15px;margin-right:8px}
.rd-rank-cat{font-size:10px;color:#a0a197;margin-left:7px;font-weight:500}
.rd-rank-stat{font-size:10px;color:#65695e;font-weight:800;white-space:nowrap}
.rd-rank-track{height:5px;background:#f0f1eb;border-radius:20px;overflow:hidden}
.rd-rank-fill{height:100%;background:var(--rd-olive);border-radius:20px}
.rd-rank-fill.soft{background:#a8ad9c}
.rd-empty{padding:25px 18px;border:1px dashed #dedfd7;border-radius:10px;text-align:center;background:#fafaf7;color:#8d9086;font-size:11px;line-height:1.7}
.rd-table-wrap{overflow-x:auto}
.rd-table{width:100%;border-collapse:collapse;min-width:440px}
.rd-table th{text-align:left;padding:0 10px 11px;font-size:9px;text-transform:uppercase;letter-spacing:.13em;color:#9a9c93;font-weight:800;border-bottom:1px solid var(--rd-line)}
.rd-table td{padding:13px 10px;border-bottom:1px solid #f0f0eb;font-size:11px;vertical-align:middle}
.rd-table tr:last-child td{border-bottom:0}
.rd-guest{font-weight:800;color:#34382f}
.rd-small{font-size:10px;color:#96988f;margin-top:4px;display:block}
.rd-party{display:inline-flex;padding:5px 8px;border-radius:20px;background:#f2f3ed;color:#68745d;font-size:9px;font-weight:800;white-space:nowrap}
.rd-ref{font-family:monospace;font-size:9px;background:#f6f6f2;padding:5px 7px;border-radius:5px;color:#777a70;white-space:nowrap}
@media(max-width:1100px){.rd-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.rd-topline{align-items:flex-start;flex-direction:column}.rd-date{padding-left:61px}.rd-grid{grid-template-columns:1fr}.rd-panel{padding:18px}.rd-chart{gap:7px}}
@media(max-width:480px){.rd-kpis{grid-template-columns:1fr 1fr;gap:9px}.rd-kpi{padding:14px;min-height:130px}.rd-kpi-value{font-size:31px}.rd-kpi-label{font-size:9px}.rd-actions{display:grid;grid-template-columns:1fr 1fr}.rd-action{justify-content:center;padding:10px 8px;font-size:10px}.rd-actions .primary{grid-column:1/-1}.rd-panel-title{font-size:19px}}
</style>

<div class="premium-dashboard">
    <div class="rd-topline">
        <div class="rd-heading">
            <div class="rd-mark">@</div>
            <div>
                <div class="rd-overline"> Management Suite</div>
                <h1 class="rd-title">Good <?= (int)date('G') < 12 ? 'morning' : ((int)date('G') < 17 ? 'afternoon' : 'evening') ?>.</h1>
            </div>
        </div>
        <div class="rd-date"><?= e(date('l, F j, Y')) ?></div>
    </div>

    <div class="rd-actions">
        <a href="products.php" class="rd-action primary"><span>＋</span> Add menu item <span class="rd-arrow">↗</span></a>
        <a href="reservations.php" class="rd-action">Manage bookings <span class="rd-arrow">↗</span></a>
        <a href="qr.php" class="rd-action">Table QR <span class="rd-arrow">↗</span></a>
    </div>

    <div class="rd-section-label"><span>At a glance · Last 30 days</span></div>
    <div class="rd-kpis">
        <article class="rd-kpi dark">
            <div class="rd-kpi-head"><span class="rd-kpi-label">Unique visitors</span><span class="rd-kpi-icon">↗</span></div>
            <strong class="rd-kpi-value"><?= number_format($stats['visitors_30d']) ?></strong>
            <div class="rd-kpi-foot"><?= number_format($stats['pageviews_30d']) ?> total page views</div>
        </article>
        <article class="rd-kpi">
            <div class="rd-kpi-head"><span class="rd-kpi-label">Pending reservations</span><span class="rd-chip <?= $stats['pending_res'] > 0 ? 'warn' : '' ?>"><?= $stats['pending_res'] > 0 ? 'Needs attention' : 'All clear' ?></span></div>
            <strong class="rd-kpi-value"><?= number_format($stats['pending_res']) ?></strong>
            <div class="rd-kpi-foot"><?= number_format($stats['confirmed_res']) ?> confirmed bookings</div>
        </article>
        <article class="rd-kpi">
            <div class="rd-kpi-head"><span class="rd-kpi-label">Menu availability</span><span class="rd-chip"><?= $availPercent ?>% live</span></div>
            <strong class="rd-kpi-value"><?= number_format($stats['avail_products']) ?><small> / <?= number_format($stats['total_products']) ?></small></strong>
            <div class="rd-progress"><span style="width:<?= $availPercent ?>%"></span></div>
            <div class="rd-kpi-foot"><?= $stats['unavail_products'] ?> unavailable · <?= $stats['featured_products'] ?> featured</div>
        </article>
        <article class="rd-kpi">
            <div class="rd-kpi-head"><span class="rd-kpi-label">Guest messages</span><span class="rd-kpi-icon">✉</span></div>
            <strong class="rd-kpi-value"><?= number_format($stats['unread_msgs']) ?></strong>
            <div class="rd-kpi-foot"><?= number_format($stats['pending_reviews']) ?> reviews awaiting approval</div>
        </article>
    </div>

    <div class="rd-section-label"><span>Performance & engagement</span></div>
    <div class="rd-grid">
        <section class="rd-panel">
            <div class="rd-panel-head">
                <div><span class="rd-eyebrow">Traffic overview</span><h2 class="rd-panel-title">Your week, in visits.</h2></div>
                <span class="rd-panel-note">Last 7 days</span>
            </div>
            <div class="rd-chart" role="img" aria-label="7-day page view bar chart">
                <?php foreach ($last7Days as $day):
                    $heightPct = $day['views'] > 0 ? max(5, (int)round(($day['views'] / $maxDayViews) * 100)) : 3;
                ?>
                    <div class="rd-chart-col">
                        <span class="rd-chart-value"><?= number_format($day['views']) ?></span>
                        <div class="rd-chart-track"><div class="rd-chart-fill" style="height:<?= $heightPct ?>%" title="<?= e($day['fullDate']) ?>: <?= $day['views'] ?> views, <?= $day['visitors'] ?> unique visitors"></div></div>
                        <span class="rd-chart-day"><?= e($day['label']) ?></span>
                        <span class="rd-chart-date"><?= e($day['fullDate']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="rd-chart-legend"><span class="rd-dot"></span> Page views per day</div>
        </section>

        <section class="rd-panel">
            <div class="rd-panel-head">
                <div><span class="rd-eyebrow">Guest favourites</span><h2 class="rd-panel-title">Most-viewed items</h2></div>
                <a href="products.php" class="rd-link">All items ↗</a>
            </div>
            <?php if ($topProducts): ?>
                <div class="rd-rank-list">
                    <?php foreach ($topProducts as $idx => $tp):
                        $pct = (int)round(((int)$tp['view_count'] / $maxProductViews) * 100);
                    ?>
                        <div>
                            <div class="rd-rank-row">
                                <div class="rd-rank-name"><span class="rd-rank-index"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span><?= e($tp['name']) ?><span class="rd-rank-cat"><?= e($tp['category_name']) ?></span></div>
                                <span class="rd-rank-stat"><?= number_format((int)$tp['view_count']) ?></span>
                            </div>
                            <div class="rd-rank-track"><div class="rd-rank-fill" style="width:<?= $pct ?>%"></div></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="rd-empty">No product views recorded yet.<br>Guest interest will appear here as people explore your digital menu.</div>
            <?php endif; ?>
        </section>
    </div>

    <div class="rd-grid">
        <section class="rd-panel">
            <div class="rd-panel-head">
                <div><span class="rd-eyebrow">What guests explore</span><h2 class="rd-panel-title">Popular categories</h2></div>
                <a href="categories.php" class="rd-link">Categories ↗</a>
            </div>
            <?php if ($topCategories): ?>
                <div class="rd-rank-list">
                    <?php foreach ($topCategories as $tc):
                        $catPct = (int)round(((int)$tc['total_views'] / $maxCategoryViews) * 100);
                    ?>
                        <div>
                            <div class="rd-rank-row">
                                <div class="rd-rank-name"><?= e($tc['name']) ?><span class="rd-rank-cat"><?= (int)$tc['item_count'] ?> items</span></div>
                                <span class="rd-rank-stat"><?= number_format((int)$tc['total_views']) ?> views</span>
                            </div>
                            <div class="rd-rank-track"><div class="rd-rank-fill soft" style="width:<?= $catPct ?>%"></div></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="rd-empty">Category insights will appear here once guests begin browsing menu items.</div>
            <?php endif; ?>
        </section>

        <section class="rd-panel">
            <div class="rd-panel-head">
                <div><span class="rd-eyebrow">Front desk</span><h2 class="rd-panel-title">Reservation requests</h2></div>
                <a href="reservations.php" class="rd-link">View all ↗</a>
            </div>
            <?php if ($upcomingPending): ?>
                <div class="rd-table-wrap">
                    <table class="rd-table">
                        <thead><tr><th>Guest</th><th>Date & time</th><th>Party</th><th>Ref</th></tr></thead>
                        <tbody>
                        <?php foreach ($upcomingPending as $res): ?>
                            <tr>
                                <td><span class="rd-guest"><?= e($res['customer_name']) ?></span><span class="rd-small"><?= e($res['phone']) ?></span></td>
                                <td><?= e(date('M j, Y', strtotime($res['reservation_date']))) ?><span class="rd-small"><?= e(date('g:i A', strtotime($res['reservation_time']))) ?></span></td>
                                <td><span class="rd-party"><?= (int)$res['guests'] ?> guests</span></td>
                                <td><code class="rd-ref"><?= e($res['reference_code']) ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="rd-empty">No pending reservation requests.<br>Your front desk is all caught up.</div>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
