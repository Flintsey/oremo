<?php
session_start();
require 'config/db.php'; // Connect to database

// If already logged in, go straight to dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: admin/dashboard.php");
    exit();
}

// Handle the login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // Verify password hash
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>OREMO Admin Login</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>
    <!-- Navigation Bar -->
    <nav>
        <h1 style="color: white;">OREMO</h1>
        <a href="index.php" class="login-btn">Back to Student Site</a>
    </nav>

    <div class="container">
        <h2>Admin Login</h2>
        
        <!-- Error Message -->
        <?php if(isset($error)) echo "<p style='color:#ef4444; margin-bottom: 10px;'>$error</p>"; ?>
        
        <!-- The ONE Login Form -->
        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" placeholder="e.g., SCITC_President" required>
            
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>
                
            <button type="submit">Login</button>
        </form>
        
        <p style="margin-top: 15px; text-align: center; color: #a0a0a0;">
            Need an account? <a href="register.php" style="color: #facc15;">Register as SC</a>
        </p>
    </div>
</body>
</html>