<?php
$pageTitle = "Customers — Tita's Gulayan";
require_once __DIR__ . "/header.php";

$errors = [];
$fullName = "";
$phone = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim((string) ($_POST["full_name"] ?? ""));
    $phone    = trim((string) ($_POST["phone"] ?? ""));
    $email    = strtolower(trim((string) ($_POST["email"] ?? "")));

    if ($fullName === "" || mb_strlen($fullName, "UTF-8") > 100) {
        $errors[] = "Customer full name is required (max 100 characters).";
    }
    if ($phone === "" || mb_strlen($phone, "UTF-8") > 20) {
        $errors[] = "Phone number is required (max 20 characters).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email address is required.";
    }

    if (count($errors) === 0) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO customers (full_name, phone, email)
                VALUES (:full_name, :phone, :email)
            ");
            $stmt->execute([
                ":full_name" => $fullName,
                ":phone"     => $phone,
                ":email"     => $email,
            ]);
            header("Location: customers.php?saved=1");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Email already exists for another customer.";
        }
    }
}

$customers = $pdo->query("
    SELECT
        c.customer_id,
        c.full_name,
        c.phone,
        c.email,
        COUNT(o.order_id) AS order_count
    FROM customers c
    LEFT JOIN orders o ON o.customer_id = c.customer_id
    GROUP BY c.customer_id, c.full_name, c.phone, c.email
    ORDER BY c.full_name ASC
")->fetchAll();
?>

<h1>Customers</h1>

<?php if (isset($_GET["saved"]) && $_GET["saved"] === "1"): ?>
    <div class="banner-ok">Customer registered successfully.</div>
<?php endif; ?>

<?php if (count($errors) > 0): ?>
    <div class="banner-err">
        <?php foreach ($errors as $err): ?>
            <div><?php echo e($err); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="customers.php" class="form-row">
    <div>
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" value="<?php echo e($fullName); ?>" placeholder="Aling Nena">
    </div>
    <div>
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="<?php echo e($phone); ?>" placeholder="09171234567">
    </div>
    <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo e($email); ?>" placeholder="nena@example.com">
    </div>
    <button type="submit">Register Customer</button>
</form>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Orders Placed</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td><?php echo e($c["full_name"]); ?></td>
                <td><?php echo e($c["phone"]); ?></td>
                <td><?php echo e($c["email"]); ?></td>
                <td><?php echo (int) $c["order_count"]; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . "/footer.php"; ?>