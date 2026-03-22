<?php
session_start();
require_once "config/db.php";
require_once "models/User.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$userModel = new User($conn);
$currentUser = $_SESSION['user'];
$userData = $userModel->getUserByUsername($currentUser);

if (!$userData) {
    session_destroy();
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile</title>
<link rel="stylesheet" href="assets/css/myprofile.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<header>
  <div class="header-container">
    <a href="index.php" class="logo">बाठो खलासी</a>
    <nav>
      <a href="index.php">Home</a>
      <a href="fare.php">Fare</a>
      <a href="route.php">Routes</a>
    </nav>
    <div class="user-menu">
      <a href="profile.php" class="btn btn-primary">Profile</a>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</header>

<!-- ================= PROFILE SECTION ================= -->
<main class="profile-wrapper">
  <div class="profile-card">

    <!-- Avatar -->
    <div class="profile-avatar">
      <img src="assets/images/male-avatar-profile-picture-vector-10211761.jpg" alt="Profile">
    </div>

    <!-- User Info -->
    <h2><?php echo htmlspecialchars($userData['username']); ?></h2>
    <p class="subtitle">Welcome back 👋</p>

    <!-- Info Grid -->
    <div class="profile-details">
      <div class="detail-box">
        <span>Username</span>
        <strong id="username-display" style="display: block; margin-top: 5px; font-size: 16px; color: #2d3748;"><?php echo htmlspecialchars($userData['username']); ?></strong>
      </div>

      <div class="detail-box">
        <span>Status</span>
        <strong style="display: block; margin-top: 5px;">Active User</strong>
      </div>
    </div>



  </div>
</main>

<!-- ================= FOOTER ================= -->
<footer>
  <p>&copy; 2026 बाठो खलासी</p>
</footer>

</body>
</html>z