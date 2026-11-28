<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");

    if (empty($username)) {
        echo "<h2>Hello!</h2>";
        echo "<p>Please enter your name so I can greet you.</p>";
    } else {
        $safeName = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
        echo "<h2>Hello, $safeName!</h2>";
        echo "<p>Nice to meet you.</p>";
    }
}

?>