<?php
$pageTitle = "Produce Inventory — Tita's Gulayan";
require_once __DIR__ . "/header.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = (string) ($_POST["action"] ?? "");

    if ($action === "create") {
        $name  = trim((string) ($_POST["produce_name"] ?? ""));
        $unit  = trim((string) ($_POST["unit_label"] ?? ""));
        $price = trim((string) ($_POST["unit_price"] ?? ""));
        $stock = trim((string) ($_POST["stock_qty"] ?? ""));

        if ($name === "" || mb_strlen($name, "UTF-8") > 80) {
            $errors[] = "Produce name is required (max 80 characters).";
        }
        if ($unit === "" || mb_strlen($unit, "UTF-8") > 20) {
            $errors[] = "Unit label is required (e.g., kg, bundle, pack).";
        }
        if ($price === "" || !is_numeric($price) || (float) $price <= 0) {
            $errors[] = "Unit price must be greater than 0.";
        }
        if ($stock === "" || !is_numeric($stock) || (float) $stock < 0) {
            $errors[] = "Initial stock must be 0 or greater.";
        }

        if (count($errors) === 0) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO produce_items (produce_name, unit_label, unit_price, stock_qty)
                    VALUES (:name, :unit, :price, :stock)
                ");
                $stmt->execute([
                    ":name"  => $name,
                    ":unit"  => $unit,
                    ":price" => (float) $price,
                    ":stock" => (float) $stock,
                ]);
                header("Location: produce.php?msg=added");
                exit;
            } catch (PDOException $e) {
                $errors[] = "Could not add produce (name may already exist).";
            }
        }
    } elseif ($action === "restock") {
        $produceId = (int) ($_POST["produce_id"] ?? 0);
        $addQty    = (float) ($_POST["add_qty"] ?? 0);
        $newPrice  = (float) ($_POST["unit_price"] ?? 0);

        if ($produceId > 0 && $addQty >= 0 && $newPrice > 0) {
            $stmt = $pdo->prepare("
                UPDATE produce_items
                SET stock_qty = stock_qty + :add_qty,
                    unit_price = :unit_price
                WHERE produce_id = :id
            ");
            $stmt->execute([
                ":add_qty"    => $addQty,
                ":unit_price" => $newPrice,
                ":id"         => $produceId,
            ]);
            header("Location: produce.php?msg=updated");
            exit;
        }
        $errors[] = "Invalid restock quantity or price.";
    } elseif ($action === "delete") {
        $produceId = (int) ($_POST["produce_id"] ?? 0);
        try {
            $stmt = $pdo->prepare("DELETE FROM produce_items WHERE produce_id = :id");
            $stmt->execute([":id" => $produceId]);
            header("Location: produce.php?msg=deleted");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Cannot delete produce that already appears in past orders.";
        }
    }
}

$items = $pdo->query("SELECT * FROM produce_items ORDER BY produce_name ASC")->fetchAll();
$msg = (string) ($_GET["msg"] ?? "");
?>

<h1>Produce Inventory</h1>

<?php if ($msg !== ""): ?>
    <div class="banner-ok">Produce inventory <?php echo e($msg); ?> successfully.</div>
<?php endif; ?>

<?php if (count($errors) > 0): ?>
    <div class="banner-err">
        <?php foreach ($errors as $err): ?>
            <div><?php echo e($err); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<h2>Add New Produce</h2>
<form method="POST" action="produce.php" class="form-row">
    <input type="hidden" name="action" value="create">
    <div>
        <label for="produce_name">Produce Name</label>
        <input type="text" id="produce_name" name="produce_name" placeholder="Talong">
    </div>
    <div>
        <label for="unit_label">Unit</label>
        <input type="text" id="unit_label" name="unit_label" placeholder="kg / bundle">
    </div>
    <div>
        <label for="unit_price">Price (PHP)</label>
        <input type="number" id="unit_price" name="unit_price" step="0.01" min="0.01" placeholder="60.00">
    </div>
    <div>
        <label for="stock_qty">Initial Stock</label>
        <input type="number" id="stock_qty" name="stock_qty" step="0.01" min="0" placeholder="15">
    </div>
    <button type="submit">Add Produce</button>
</form>

<h2>Current Stock</h2>
<table>
    <thead>
        <tr>
            <th>Produce</th>
            <th>Unit</th>
            <th>Current Stock</th>
            <th>Update Price &amp; Add Stock</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo e($item["produce_name"]); ?></td>
                <td><?php echo e($item["unit_label"]); ?></td>
                <td><?php echo number_format((float) $item["stock_qty"], 2); ?></td>
                <td>
                    <form method="POST" action="produce.php" class="inline">
                        <input type="hidden" name="action" value="restock">
                        <input type="hidden" name="produce_id" value="<?php echo (int) $item["produce_id"]; ?>">
                        Price:
                        <input type="number" name="unit_price" step="0.01" min="0.01" style="width:80px;" value="<?php echo e((string) $item["unit_price"]); ?>">
                        +Stock:
                        <input type="number" name="add_qty" step="0.01" min="0" style="width:70px;" value="0">
                        <button type="submit">Save</button>
                    </form>
                </td>
                <td>
                    <form method="POST" action="produce.php" class="inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="produce_id" value="<?php echo (int) $item["produce_id"]; ?>">
                        <button type="submit" class="danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . "/footer.php"; ?>