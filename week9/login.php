<?php
ini_set("display_errors", "1");
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if (isset($_SESSION["user"]) && is_array($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

$staffUsers = [
    "tita@gulayan.local" => [
        "name"  => "Tita Caring",
        "email" => "tita@gulayan.local",
        "hash"  => password_hash("gulayan123", PASSWORD_DEFAULT),
    ],
];

$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = strtolower(trim((string) ($_POST["email"] ?? "")));
    $password = (string) ($_POST["password"] ?? "");

    $account = $staffUsers[$email] ?? null;

    if ($account !== null && password_verify($password, $account["hash"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = [
            "name"  => $account["name"],
            "email" => $account["email"],
        ];
        header("Location: index.php");
        exit;
    }

    $error = "Invalid email or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Tita's Gulayan</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 4rem auto; padding: 0 1rem; }
        .card { border: 1px solid #ccc; border-radius: 8px; padding: 1.5rem; }
        .field { margin-bottom: 1rem; }
        input { width: 100%; padding: 0.5rem; box-sizing: border-box; }
        button { padding: 0.6rem 1.2rem; background: #2e7d32; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #b00020; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Tita's Gulayan</h1>
        <p>Sign in to manage produce inventory and orders.</p>

        <?php if ($error !== ""): ?>
            <p class="error" role="alert"><?php echo e($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e($email); ?>" placeholder="tita@gulayan.local">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="gulayan123">
            </div>
            <button type="submit">Log In</button>
        </form>
    </div>
</body>
</html>