<?php
require 'db.php';
require_staff();
$db = get_db();

$daily_revenue = $db->query("
    SELECT DATE(p.payment_date) AS sale_day, SUM(p.amount) AS revenue
    FROM payments p
    JOIN cafe_orders o ON o.order_id = p.order_id
    WHERE p.payment_status = 'Paid' AND o.order_status <> 'Cancelled'
    GROUP BY DATE(p.payment_date)
    ORDER BY sale_day DESC
    LIMIT 30
")->fetchAll();

$best_sellers = $db->query("
    SELECT m.item_name, SUM(oi.quantity) AS quantity_sold,
           SUM(oi.quantity * oi.unit_price) AS sales_total
    FROM order_items oi
    JOIN menu_items m ON m.menu_item_id = oi.menu_item_id
    JOIN cafe_orders o ON o.order_id = oi.order_id
    WHERE o.order_status <> 'Cancelled'
    GROUP BY m.menu_item_id, m.item_name
    ORDER BY quantity_sold DESC, m.item_name
    LIMIT 10
")->fetchAll();

$page_title = 'Sales report';
require 'header.php';
?>
<h1>Sales report</h1>
<p class="muted">Paid revenue for the last 30 selling days and top items from non-cancelled orders.</p>

<div class="report-grid">
    <section class="card">
        <h2>Revenue by day</h2>
        <table>
            <thead><tr><th>Date</th><th class="num">Revenue</th></tr></thead>
            <tbody>
            <?php foreach ($daily_revenue as $day): ?>
                <tr><td><?= e($day['sale_day']) ?></td><td class="num"><?= money($day['revenue']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (!$daily_revenue): ?>
                <tr><td colspan="2" class="muted">No paid sales yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
    <section class="card">
        <h2>Best-selling items</h2>
        <table>
            <thead><tr><th>Item</th><th class="num">Qty sold</th><th class="num">Sales</th></tr></thead>
            <tbody>
            <?php foreach ($best_sellers as $item): ?>
                <tr><td><?= e($item['item_name']) ?></td><td class="num"><?= (int) $item['quantity_sold'] ?></td><td class="num"><?= money($item['sales_total']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (!$best_sellers): ?>
                <tr><td colspan="3" class="muted">No sales yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</div>
<?php require 'footer.php'; ?>
