<?php
/*lesson 1*/
$name = "Gem";
$course = "BS Information Technology";
$score = 95;

$greetingDouble = "<p>Hello, $name! Welcome to $course. Your score is $score.</p>";

$greetingSingle = '<p>Hello, ' . $name . '! Welcome to ' . $course . '. Your score is ' . $score . '.</p>';

$student = [
    "name" => "Gem",
    "course" => "BS Information Technology",
    "score" => 95,
    "section" => "3B"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Week 7 - Task 2</title>
</head>
<body>
    <h2>Quote Styles Test</h2>
    <?php 
        echo $greetingDouble; 
        echo $greetingSingle; 
    ?>

    <h2>Associative Array Test</h2>
    <p>Student Name: <?php echo $student["name"]; ?></p>
    <p>Section: <?php echo $student["section"]; ?></p>
</body>
</html>