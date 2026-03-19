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
<title>Admin Login</title>
<link rel="stylesheet" href="assets/css/3.css">
<style>
    /* Add a distinct warning color for admin login to differentiate visually */
    .login-form h2 { color: #d9534f; border-bottom: 2px solid #d9534f; padding-bottom: 10px; margin-bottom: 20px;}
    .login-form button { background-color: #d9534f; }
    .login-form button:hover { background-color: #c9302c; }
</style>
</head>
<body>
<div class="login-form">
<h2>Admin Login</h2>
<form method="POST" action="controllers/authController.php">
<input type="hidden" name="is_admin_login" value="1">
<input type="text" name="username" placeholder="Admin Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login as Admin</button>
</form>
<p>Are you a passenger? <a href="login.php" style="color:#d9534f;">User Login here</a></p>
</div>
</body>
</html>
