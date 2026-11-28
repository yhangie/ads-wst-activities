<?php
$pageTitle = "Orders — Tita's Gulayan";
require_once __DIR__ . "/header.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customerId = (int) ($_POST["customer_id"] ?? 0);
    $produceId  = (int) ($_POST["produce_id"] ?? 0);
    $quantity   = (float) ($_POST["quantity"] ?? 0);

    if ($customerId <= 0) {
        $errors[] = "Please select a customer.";
    }
    if ($produceId <= 0) {
        $errors[] = "Please select a produce item.";
    }
    if ($quantity <= 0) {
        $errors[] = "Quantity must be greater than 0.";
    }

    if (count($errors) === 0) {
        try {
            $pdo->beginTransaction();

            $itemStmt = $pdo->prepare("
                SELECT produce_id, produce_name, unit_price, stock_qty
                FROM produce_items
                WHERE produce_id = :id
                FOR UPDATE
            ");
            $itemStmt->execute([":id" => $produceId]);
            $produce = $itemStmt->fetch();

            if (!$produce) {
                throw new RuntimeException("Selected produce item was not found.");
            }
            if ((float) $produce["stock_qty"] < $quantity) {
                throw new RuntimeException("Insufficient stock for " . $produce["produce_name"] . ".");
            }

            $lineTotal = round((float) $produce["unit_price"] * $quantity, 2);

            $orderStmt = $pdo->prepare("INSERT INTO orders (customer_id, status) VALUES (:cid, 'completed')");
            $orderStmt->execute([":cid" => $customerId]);
            $orderId = (int) $pdo->lastInsertId();

            $lineStmt = $pdo->prepare("
                INSERT INTO order_items (order_id, produce_id, quantity, line_total)
                VALUES (:oid, :pid, :qty, :total)
            ");
            $lineStmt->execute([
                ":oid"   => $orderId,
                ":pid"   => $produceId,
                ":qty"   => $quantity,
                ":total" => $lineTotal,
            ]);

            $stockStmt = $pdo->prepare("
                UPDATE produce_items
                SET stock_qty = stock_qty - :qty
                WHERE produce_id = :pid
            ");
            $stockStmt->execute([
                ":qty" => $quantity,
                ":pid" => $produceId,
            ]);

            $pdo->commit();
            header("Location: orders.php?placed=1");
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = $e->getMessage();
        }
    }
}

$customers = $pdo->query("SELECT customer_id, full_name FROM customers ORDER BY full_name ASC")->fetchAll();
$produceList = $pdo->query("SELECT produce_id, produce_name, unit_label, unit_price, stock_qty FROM produce_items ORDER BY produce_name ASC")->fetchAll();

$orderHistory = $pdo->query("
    SELECT
        o.order_id,
        o.order_date,
        c.full_name AS customer_name,
        p.produce_name,
        p.unit_label,
        oi.quantity,
        oi.line_total
    FROM orders o
    JOIN customers c ON c.customer_id = o.customer_id
    JOIN order_items oi ON oi.order_id = o.order_id
    JOIN produce_items p ON p.produce_id = oi.produce_id
    ORDER BY o.order_date DESC, o.order_id DESC
")->fetchAll();
?>

<h1>Customer Orders</h1>

<?php if (isset($_GET["placed"]) && $_GET["placed"] === "1"): ?>
    <div class="banner-ok">Order recorded and inventory stock updated.</div>
<?php endif; ?>

<?php if (count($errors) > 0): ?>
    <div class="banner-err">
        <?php foreach ($errors as $err): ?>
            <div><?php echo e($err); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<h2>Record New Sale</h2>
<form method="POST" action="orders.php" class="form-row">
    <div>
        <label for="customer_id">Customer</label>
        <select id="customer_id" name="customer_id">
            <option value="">-- Select Customer --</option>
            <?php foreach ($customers as $c): ?>
                <option value="<?php echo (int) $c["customer_id"]; ?>">
                    <?php echo e($c["full_name"]); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label for="produce_id">Produce Item</label>
        <select id="produce_id" name="produce_id">
            <option value="">-- Select Produce --</option>
            <?php foreach ($produceList as $p): ?>
                <option value="<?php echo (int) $p["produce_id"]; ?>">
                    <?php echo e($p["produce_name"]); ?> (PHP <?php echo number_format((float) $p["unit_price"], 2); ?> / <?php echo e($p["unit_label"]); ?> — Stock: <?php echo number_format((float) $p["stock_qty"], 2); ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" step="0.01" min="0.01" placeholder="2">
    </div>

    <button type="submit">Record Order</button>
</form>

<h2>Order History</h2>
<?php if (count($orderHistory) === 0): ?>
    <p>No orders recorded yet.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Produce</th>
                <th>Quantity</th>
                <th>Total (PHP)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderHistory as $row): ?>
                <tr>
                    <td>#<?php echo (int) $row["order_id"]; ?></td>
                    <td><?php echo e($row["order_date"]); ?></td>
                    <td><?php echo e($row["customer_name"]); ?></td>
                    <td><?php echo e($row["produce_name"]); ?></td>
                    <td><?php echo number_format((float) $row["quantity"], 2) . " " . e($row["unit_label"]); ?></td>
                    <td><?php echo number_format((float) $row["line_total"], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . "/footer.php"; ?>