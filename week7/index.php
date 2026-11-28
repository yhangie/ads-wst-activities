<!--lessn 1-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Week 7 - Task 1</title>
</head>
<body>
    <h1>Welcome to Web Systems and Technologies</h1>
    <p>Today's date is: <?php echo date("l, j F Y"); ?></p>
</body>
</html>

<!--
VIEW SOURCE OBSERVATION:
When pressing Ctrl+U in the browser, the output shows the fully rendered HTML 
including the generated date string (e.g., "Sunday, 11 October 2026"), but 
contains NO trace of the PHP block or the `date()` function itself. 
-->

<?php
/*lesson 2*/
$pageTitle = "Home | WST Week 7";
require 'header.php';
?>

<h1>Welcome to Week 7</h1>
<p>This is the home page demonstrating a shared layout framework utilizing reusable header and footer partials.</p>

<?php require 'footer.php'; ?>
