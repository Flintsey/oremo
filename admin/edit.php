<?php
session_start();
require '../config/db.php';
require '../config/memo_effect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM memos WHERE id = ?");
$stmt->execute([$id]);
$memo = $stmt->fetch();

if (!$memo) {
    die("Memo not found.");
}

$effectTypeInput = $memo['effect_type'] ?? 'indefinite';
$effectStartInput = !empty($memo['effect_start']) ? str_replace(' ', 'T', substr($memo['effect_start'], 0, 16)) : '';
$effectEndInput = !empty($memo['effect_end']) ? str_replace(' ', 'T', substr($memo['effect_end'], 0, 16)) : '';
$error = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $college = $_POST['target_college'] ?? 'All';
    $year = $_POST['target_year'] ?? 'All';
    $descriptionInput = $_POST['description'] ?? '';
    $effectTypeInput = is_string($_POST['effect_type'] ?? null) ? $_POST['effect_type'] : 'indefinite';
    $effectStartInput = is_string($_POST['effect_start'] ?? null) ? $_POST['effect_start'] : '';
    $effectEndInput = is_string($_POST['effect_end'] ?? null) ? $_POST['effect_end'] : '';

    try {
        if (!is_string($descriptionInput)) {
            throw new InvalidArgumentException('Description must be text.');
        }
        $description = trim($descriptionInput);
        $effect = memoEffectFieldsFromInput($_POST);
        $sql = "UPDATE memos SET title = ?, target_college = ?, target_year = ?, description = ?, effect_type = ?, effect_start = ?, effect_end = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $title,
            $college,
            $year,
            $description,
            $effect['effect_type'],
            $effect['effect_start'],
            $effect['effect_end'],
            $id,
        ]);

        header("Location: dashboard.php");
        exit();
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Memo - OREMO</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <script src="../assets/js/admin_memo_form.js?v=<?= filemtime(__DIR__ . '/../assets/js/admin_memo_form.js') ?>" defer></script>
</head>
<body>
    <nav>
        <h1 style="color: white;">Edit Memo</h1>
        <a href="dashboard.php" class="login-btn">Cancel & Go Back</a>
    </nav>
    
    <div class="container">
        <form method="POST">
            <?php if ($error !== null): ?>
                <p role="alert" style="color: #ef4444;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <label>Memo Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($title ?? $memo['title'], ENT_QUOTES, 'UTF-8') ?>" required>
    
            <label>Target College</label>
            <select name="target_college">
                <?php 
                $colleges = ['All', 'CEA', 'CITC', 'CSM', 'CSTE', 'COT', 'COM', 'IGIS', 'SHS'];
                foreach($colleges as $c) {
                    $selected = (($college ?? $memo['target_college']) == $c) ? 'selected' : '';
                    echo "<option value='$c' $selected>$c</option>";
                }
                ?>
            </select>

            <label>Target Year</label>
            <select name="target_year">
                <?php 
                $years = ['All', '1st Year', '2nd Year', '3rd Year', '4th Year', 'Grade 11', 'Grade 12'];
                foreach($years as $y) {
                    $selected = (($year ?? $memo['target_year']) == $y) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>

            <label for="memo-description">Description</label>
            <textarea id="memo-description" name="description" rows="4" placeholder="Add details students should know"><?= htmlspecialchars($description ?? $memo['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="effect-type">Effect Type</label>
            <select id="effect-type" name="effect_type">
                <option value="indefinite" <?= $effectTypeInput === 'indefinite' ? 'selected' : '' ?>>Indefinite (until toggled off)</option>
                <option value="dated" <?= $effectTypeInput === 'dated' ? 'selected' : '' ?>>Date Range</option>
                <option value="none" <?= $effectTypeInput === 'none' ? 'selected' : '' ?>>None</option>
            </select>

            <div id="effect-date-fields" <?= $effectTypeInput === 'dated' ? '' : 'hidden' ?>>
                <label for="effect-start">Start Date</label>
                <input id="effect-start" type="datetime-local" name="effect_start" value="<?= htmlspecialchars($effectStartInput, ENT_QUOTES, 'UTF-8') ?>">

                <label for="effect-end">End Date</label>
                <input id="effect-end" type="datetime-local" name="effect_end" value="<?= htmlspecialchars($effectEndInput, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <button type="submit">Update Memo</button>
        </form>
    </div>
</body>
</html>