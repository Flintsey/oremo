<?php
session_start();
require '../config/db.php';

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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $college = $_POST['target_college'];
    $year = $_POST['target_year'];
    // Removed $status

    $sql = "UPDATE memos SET title = ?, target_college = ?, target_year = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $college, $year, $id]);

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Memo - OREMO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav>
        <h1 style="color: white;">Edit Memo</h1>
        <a href="dashboard.php" class="login-btn">Cancel & Go Back</a>
    </nav>
    
    <div class="container">
        <form method="POST">
            <label>Memo Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($memo['title']) ?>" required>
    
            <label>Target College</label>
            <select name="target_college">
                <?php 
                $colleges = ['All', 'CEA', 'CITC', 'CSM', 'CSTE', 'COT', 'COM', 'IGIS', 'SHS'];
                foreach($colleges as $c) {
                    $selected = ($memo['target_college'] == $c) ? 'selected' : '';
                    echo "<option value='$c' $selected>$c</option>";
                }
                ?>
            </select>

            <label>Target Year</label>
            <select name="target_year">
                <?php 
                $years = ['All', '1st Year', '2nd Year', '3rd Year', '4th Year'];
                foreach($years as $y) {
                    $selected = ($memo['target_year'] == $y) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>

            <button type="submit">Update Memo</button>
        </form>
    </div>
</body>
</html>