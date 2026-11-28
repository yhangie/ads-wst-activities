<?php
$pageTitle = "Class List | WST Week 7";
require 'header.php';

$className = "Web Systems & Technologies Section B";

function renderClassName(string $class): void {
    echo "<h2>Enrolled Class: " . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . "</h2>";
}

renderClassName($className);

$students = [
    ["name" => "Antony Pigafi", "score" => 92],
    ["name" => "Rainy Butter", "score" => 74],
    ["name" => "Missie Witnis", "score" => 99],
    ["name" => "Yowu Tingnin", "score" => 85],
    ["name" => "Mama Star", "score" => 60]
];

function transmute(int $score): string {
    return $score >= 75 ? "Passing" : "Failing";
}

function countPassing(array $rows): int {
    $count = 0;
    foreach ($rows as $student) {
        if ($student['score'] >= 75) {
            $count++;
        }
    }
    return $count;
}

$totalStudents = count($students);
$passingCount = countPassing($students);

$totalScore = 0;
foreach ($students as $student) {
    $totalScore += $student['score'];
}
$classAverage = $totalStudents > 0 ? ($totalScore / $totalStudents) : 0;
?>

<style>
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    th { background-color: #f8f9fa; }
    .failing { background-color: #ffe6e6; color: #a94442; }
</style>

<table>
    <thead>
        <tr>
            <th>Student Name</th>
            <th>Score</th>
            <th>Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $student): ?>
            <?php 
                $remark = transmute($student['score']);
                $isFailing = ($student['score'] < 75); 
            ?>
            <tr class="<?= $isFailing ? 'failing' : '' ?>">
                <td><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $student['score'] ?></td>
                <td><?= $remark ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div style="margin-top: 20px;">
    <p><strong>Total Passing Students:</strong> <?= $passingCount ?> / <?= $totalStudents ?></p>
    <p><strong>Class Average Score:</strong> <?= number_format($classAverage, 2) ?></p>
</div>

<?php require 'footer.php'; ?>