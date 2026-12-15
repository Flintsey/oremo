<?php
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hashing

    // Check if username exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        $error = "Username already taken.";
    } else {
        // Insert new admin
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        if ($stmt->execute([$username, $password])) {
            header("Location: login.php?registered=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>OREMO Admin Registration</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>
    <nav>
        <h1 style="color: white;">OREMO</h1>
        <a href="index.php" class="login-btn">Back to Student Site</a>
    </nav>

    <div class="container">
        <h2>Register Admin Account</h2>
        <?php if(isset($error)) echo "<p style='color:#ef4444; margin-bottom: 10px;'>$error</p>"; ?>
        
        <form method="POST" action="">
            <label>Username (e.g., SCITC_President)</label>
            <input type="text" name="username" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit">Create Account</button>
        </form>
        <p style="margin-top: 15px; text-align: center; color: #a0a0a0;">
            Already have an account? <a href="login.php" style="color: #facc15;">Login</a>
        </p>
    </div>
</body>
</html>