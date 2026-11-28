<?php
$pageTitle = "Dashboard — Tita's Gulayan";
require_once __DIR__ . "/header.php";

$produceCount  = (int) $pdo->query("SELECT COUNT(*) FROM produce_items")->fetchColumn();
$customerCount = (int) $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$orderCount    = (int) $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalSales    = (float) $pdo->query("SELECT COALESCE(SUM(line_total), 0) FROM order_items")->fetchColumn();

$topProduce = $pdo->query("
    SELECT
        p.produce_name,
        p.unit_label,
        p.stock_qty,
        COALESCE(SUM(oi.quantity), 0) AS total_sold,
        COALESCE(SUM(oi.line_total), 0) AS revenue
    FROM produce_items p
    LEFT JOIN order_items oi ON oi.produce_id = p.produce_id
    GROUP BY p.produce_id, p.produce_name, p.unit_label, p.stock_qty
    ORDER BY total_sold DESC, p.produce_name ASC
")->fetchAll();
?>

<h1>Store Overview</h1>

<div class="grid">
    <div class="stat">
        <div>Produce Varieties</div>
        <h2><?php echo $produceCount; ?></h2>
    </div>
    <div class="stat">
        <div>Registered Customers</div>
        <h2><?php echo $customerCount; ?></h2>
    </div>
    <div class="stat">
        <div>Completed Orders</div>
        <h2><?php echo $orderCount; ?></h2>
    </div>
    <div class="stat">
        <div>Total Revenue</div>
        <h2>PHP <?php echo number_format($totalSales, 2); ?></h2>
    </div>
</div>

<h2>Inventory &amp; Sales Breakdown</h2>
<table>
    <thead>
        <tr>
            <th>Produce</th>
            <th>Unit</th>
            <th>Available Stock</th>
            <th>Units Sold</th>
            <th>Revenue (PHP)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($topProduce as $row): ?>
            <tr>
                <td><?php echo e($row["produce_name"]); ?></td>
                <td><?php echo e($row["unit_label"]); ?></td>
                <td><?php echo number_format((float) $row["stock_qty"], 2); ?></td>
                <td><?php echo number_format((float) $row["total_sold"], 2); ?></td>
                <td><?php echo number_format((float) $row["revenue"], 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . "/footer.php"; ?>