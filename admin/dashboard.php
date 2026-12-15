<?php
session_start();
require '../config/db.php'; 

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM memos ORDER BY date_uploaded DESC");
$memos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>OREMO Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <script src="../assets/js/admin_memo_form.js?v=<?= filemtime(__DIR__ . '/../assets/js/admin_memo_form.js') ?>" defer></script>
</head>
<body>
    <nav>
        <h1 style="color: white;">Admin Dashboard</h1>
        <div>
            <a href="../index.php" class="login-btn" style="margin-right: 10px;">Student Site</a>
            <a href="../logout.php" class="login-btn" style="border-color: #ef4444; color: #ef4444;">Logout</a>
        </div>
    </nav>
    
    <div class="container" style="max-width: 900px;">
        
        <h2>Upload New Memo</h2>
        <?php if (isset($_GET['error'])): ?>
            <p role="alert" style="color: #ef4444;"><?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form action="../upload_logic.php" method="POST" enctype="multipart/form-data" style="margin-bottom: 2rem;">
            <label>Memo Title</label>
            <input type="text" name="title" required>
            
            <label>Target College (Who is this for?)</label>
            <select name="target_college">
                <option value="All">All Colleges</option>
                <option value="CEA">CEA</option>
                <option value="CITC">CITC</option>
                <option value="CSM">CSM</option>
                <option value="CSTE">CSTE</option>
                <option value="COT">COT</option>
                <option value="COM">COM</option>
                <option value="IGIS">IGIS</option>
                <option value="SHS">SHS</option>
            </select>

            <label>Target Year</label>
            <select name="target_year">
                <option value="All">All Years</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
                <option value="Grade 11">Grade 11</option>
                <option value="Grade 12">Grade 12</option>
            </select>

            <label for="memo-description">Description</label>
            <textarea id="memo-description" name="description" rows="4" placeholder="Add details students should know"></textarea>

            <label for="effect-type">Effect Type</label>
            <select id="effect-type" name="effect_type">
                <option value="indefinite" selected>Indefinite (until toggled off)</option>
                <option value="dated">Date Range</option>
                <option value="none">None</option>
            </select>

            <div id="effect-date-fields" hidden>
                <label for="effect-start">Start Date</label>
                <input id="effect-start" type="datetime-local" name="effect_start">

                <label for="effect-end">End Date</label>
                <input id="effect-end" type="datetime-local" name="effect_end">
            </div>

            <label>Attach File (PDF or Image)</label>
            <input type="file" name="memo_file" accept=".pdf, .jpg, .jpeg, .png">

            <button type="submit">Publish Memo</button>
        </form>

        <h2>Manage Existing Memos</h2>
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem; background-color: #2a2a35; color: white;">
            <thead>
                <tr style="background-color: #1a2a44; border-bottom: 2px solid #facc15;">
                    <th style="padding: 10px; text-align: left;">Title</th>
                    <th style="padding: 10px; text-align: left;">Target</th>
                    <th style="padding: 10px; text-align: left;">Effect</th>
                    <th style="padding: 10px; text-align: center;">Status</th>
                    <th style="padding: 10px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($memos as $memo): ?>
                <tr style="border-bottom: 1px solid #444;">
                    <td style="padding: 10px;"><?= htmlspecialchars($memo['title']) ?></td>
                    <td style="padding: 10px;"><?= htmlspecialchars($memo['target_college']) ?> - <?= htmlspecialchars($memo['target_year']) ?></td>
                    <td style="padding: 10px;">
                        <?php if (($memo['effect_type'] ?? 'indefinite') === 'dated'): ?>
                            <?= htmlspecialchars(date('M d, Y h:i A', strtotime($memo['effect_start'])), ENT_QUOTES, 'UTF-8') ?>
                            –
                            <?= htmlspecialchars(date('M d, Y h:i A', strtotime($memo['effect_end'])), ENT_QUOTES, 'UTF-8') ?>
                        <?php elseif (($memo['effect_type'] ?? 'indefinite') === 'none'): ?>
                            None
                        <?php else: ?>
                            Indefinite
                        <?php endif; ?>
                    </td>
                    <td style="padding: 10px; text-align: center;">
                        <?= (int) $memo['is_active'] === 1 ? 'Active' : 'Inactive' ?>
                        <form action="toggle_active.php" method="POST" style="display: inline; background: none; padding: 0; margin: 0;">
                            <input type="hidden" name="id" value="<?= (int) $memo['id'] ?>">
                            <button type="submit" style="width: auto; margin: 0 0 0 6px; padding: 5px 8px;">
                                <?= (int) $memo['is_active'] === 1 ? 'Deactivate' : 'Activate' ?>
                            </button>
                        </form>
                    </td>
                    <td style="padding: 10px; text-align: center;">
                        <a href="edit.php?id=<?= $memo['id'] ?>" style="color: #facc15; text-decoration: none; margin-right: 15px;">✏️ Edit</a>
                        <a href="delete.php?id=<?= $memo['id'] ?>" onclick="return confirm('Are you sure you want to delete this memo?');" style="color: #ef4444; text-decoration: none;">🗑️ Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>