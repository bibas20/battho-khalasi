<?php
session_start();

if(isset($_SESSION['user'])){
    if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="assets/css/3.css">
</head>
<body>
<div class="login-form">
<h2>Login</h2>
<form method="POST" action="controllers/authController.php">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register here</a></p>
<p style="margin-top:15px; font-size: 0.9em;"><a href="admin_login.php" style="color: #888;">Admin Login</a></p>
</div>
</body>
</html>