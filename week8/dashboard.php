<?php
require 'auth.php';

$pageTitle = "Dashboard | WST Week 8";
require '../week7/header.php';
?>

<h2>Welcome to your Dashboard, <?= htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8') ?>!</h2>
<p>You have successfully authenticated and accessed a protected route.</p>

<form method="POST" action="logout.php" style="margin-top: 20px;">
    <button type="submit" style="padding: 8px 16px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">Log Out</button>
</form>

<?php require '../week7/footer.php'; ?>