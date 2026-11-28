<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";
$pageTitle = $pageTitle ?? "Tita's Gulayan";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 920px; margin: 1.5rem auto; padding: 0 1rem; line-height: 1.5; color: #222; }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #2e7d32; padding-bottom: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.75rem; }
        nav a { margin-right: 1rem; text-decoration: none; color: #2e7d32; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .stat { border: 1px solid #d0d7de; border-radius: 6px; padding: 1rem; background: #f8faf8; }
        .banner-ok { background: #e6f4ea; border: 1px solid #1e7e34; color: #134e21; padding: 0.75rem; margin-bottom: 1rem; border-radius: 4px; }
        .banner-err { background: #fdecea; border: 1px solid #b00020; color: #7f0017; padding: 0.75rem; margin-bottom: 1rem; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 0.55rem; text-align: left; }
        th { background: #f1f5f1; }
        form.inline { display: inline; }
        .form-row { display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: flex-end; margin-bottom: 1rem; }
        label { display: block; font-size: 0.9rem; font-weight: bold; margin-bottom: 0.25rem; }
        input, select { padding: 0.45rem; border: 1px solid #bbb; border-radius: 4px; }
        button { padding: 0.5rem 0.9rem; background: #2e7d32; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button.danger { background: #b00020; }
        footer { margin-top: 2.5rem; padding-top: 0.75rem; border-top: 1px solid #ddd; font-size: 0.85rem; color: #666; }
    </style>
</head>
<body>
    <header>
        <div>
            <strong>Tita's Gulayan</strong>
            <span style="color:#555;"> | Welcome, <?php echo e((string) $_SESSION["user"]["name"]); ?></span>
        </div>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="produce.php">Produce Inventory</a>
            <a href="customers.php">Customers</a>
            <a href="orders.php">Orders</a>
            <form class="inline" method="POST" action="logout.php">
                <button type="submit" class="danger">Log Out</button>
            </form>
        </nav>
    </header>
    <main></main>