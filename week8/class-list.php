<?php
session_start();
$pageTitle = "Class List | WST Week 8";
require '../week7/header.php';

$students =$_SESSION['students'] ?? [];
?>

<?php if (isset($_GET['saved']) &&$_GET['saved'] == '1'): ?>
    <div style="padding: 12px; margin-bottom: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;">
        <strong>Success!</strong> Student record saved successfully.
    </div>
<?php endif; ?>

<h2>Class Roster</h2>

<?php if (empty($students)): ?>
    <p>No student records added yet. <a href="add-student.php">Add one now</a>.</p>
<?php else: ?>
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
                <th>Section</th>
                <th>Remark</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as$student): ?>
                <?php 
                    $score = (int)$student['score'];
                    $remark =$score >= 75 ? "Passing" : "Failing";
                    $isFailing = ($score < 75); 
                ?>
                <tr class="<?= $isFailing ? 'failing' : '' ?>">
                    <td><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $score ?></td>
                    <td><?= htmlspecialchars($student['section'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $remark ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p style="margin-top: 20px;"><a href="add-student.php">&larr; Add Another Student</a></p>

<?php require '../week7/footer.php'; ?>