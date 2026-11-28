<?php
session_start();

$pageTitle = "Add Student | WST Week 8";
require '../week7/header.php'; // Reusing Week 7 header

$errors = [];
$name = '';
$score = '';
$section = '';

$validSections = ['3-A', '3-B', '3-C']; // Task 1

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $scoreInput = trim($_POST['score'] ?? '');
    $section = trim($_POST['section'] ?? '');

    if ($name === '') {
        $errors['name'] = "Name is required.";
    } elseif (mb_strlen($name) > 60) {
        $errors['name'] = "Name must not exceed 60 characters.";
    }

    if ($scoreInput === '') {
        $errors['score'] = "Score is required.";
    } elseif (!is_numeric($scoreInput)) {
        $errors['score'] = "Score must be a valid number.";
    } else {
        $score = (int)$scoreInput;
        if ($score < 0 || $score > 100) {
            $errors['score'] = "Score must be between 0 and 100.";
        }
    }

    if (!in_array($section, ['3-A', '3-B', '3-C'], true)) {
        $errors['section'] = "Please select a valid section.";
    }

    if (empty($errors)) {
        // Initialize session storage array if not exists
        if (!isset($_SESSION['students'])) {
            $_SESSION['students'] = [];
        }

        $_SESSION['students'][] = [
            "name" => $name,
            "score" => $score,
            "section" => $section
        ];

        // Task 2
        header("Location: class-list.php?saved=1");
        exit;
    }
}
?>

<h2>Add New Student Record</h2>

<form method="POST" action="add-student.php" novalidate>
    <div style="margin-bottom: 15px;">
        <label for="name"><strong>Student Name:</strong></label><br>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" style="width: 100%; padding: 8px; margin-top: 5px;">
        <?php if (isset($errors['name'])): ?>
            <span style="color: red; font-size: 0.9em;"><?= $errors['name'] ?></span>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label for="score"><strong>Score (0–100):</strong></label><br>
        <input type="number" id="score" name="score" value="<?= htmlspecialchars((string)$score, ENT_QUOTES, 'UTF-8') ?>" style="width: 100%; padding: 8px; margin-top: 5px;">
        <?php if (isset($errors['score'])): ?>
            <span style="color: red; font-size: 0.9em;"><?= $errors['score'] ?></span>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label for="section"><strong>Section:</strong></label><br>
        <select id="section" name="section" style="width: 100%; padding: 8px; margin-top: 5px;">
            <option value="">--Select Section--</option>
            <option value="3-A" <?= $section === '3-A' ? 'selected' : '' ?>>3-A</option>
            <option value="3-B" <?= $section === '3-B' ? 'selected' : '' ?>>3-B</option>
            <option value="3-C" <?= $section === '3-C' ? 'selected' : '' ?>>3-C</option>
        </select>
        <?php if (isset($errors['section'])): ?>
            <span style="color: red; font-size: 0.9em;"><?= $errors['section'] ?></span>
        <?php endif; ?>
    </div>

    <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Save Student</button>
</form>

<?php require '../week7/footer.php'; ?>