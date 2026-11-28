<?php
session_start();

$userRecord = [
    "username" => "student",
    "name"     => "Jane Doe",
    "hash"     => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
];

$pageTitle = "Login | WST Week 8";
require '../week7/header.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $vagueError = "Invalid username or password.";

    if ($username === $userRecord['username'] && password_verify($password, $userRecord['hash'])) {
        session_regenerate_id(true);

        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $userRecord['username'];
        $_SESSION['name'] = $userRecord['name'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = $vagueError;
    }
}
?>

<h2>User Login</h2>

<?php if (!empty($error)): ?>
    <div style="padding: 10px; margin-bottom: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST" action="login.php">
    <div style="margin-bottom: 15px;">
        <label for="username"><strong>Username:</strong></label><br>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" style="width: 100%; padding: 8px; margin-top: 5px;" required>
    </div>

    <div style="margin-bottom: 15px;">
        <label for="password"><strong>Password:</strong></label><br>
        <input type="password" id="password" name="password" style="width: 100%; padding: 8px; margin-top: 5px;" required>
    </div>

    <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Log In</button>
</form>

<?php require '../week7/footer.php'; ?>