<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

// Fetch simple stats
$busesCount = $conn->query("SELECT COUNT(*) as count FROM buses")->fetch_assoc()['count'];
$routesCount = $conn->query("SELECT COUNT(*) as count FROM routes")->fetch_assoc()['count'];
$usersCount = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Battho Khalasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body { background-color: #f8f9fa; }
    .sidebar { min-height: 100vh; background-color: #343a40; padding-top: 20px; }
    .sidebar a { color: #fff; padding: 15px; display: block; text-decoration: none; }
    .sidebar a:hover, .sidebar a.active { background-color: #495057; }
    .main-content { padding: 30px; }
    .stat-card { border-radius: 10px; color: white; padding: 20px; text-align: center; }
    .bg-buses { background: linear-gradient(45deg, #FF9800, #FF5722); }
    .bg-routes { background: linear-gradient(45deg, #2196F3, #03A9F4); }
    .bg-users { background: linear-gradient(45deg, #4CAF50, #8BC34A); }
</style>
</head>
<body>
<div class="row g-0">
    <div class="col-md-2 sidebar">
        <h4 class="text-center text-white mb-4"><i class="fa-solid fa-robot"></i> Admin Panel</h4>
        <a href="index.php" class="active"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
        <a href="users.php"><i class="fa-solid fa-users me-2"></i> Manage Users</a>
        <a href="routes.php"><i class="fa-solid fa-route me-2"></i> Manage Routes & Fares</a>
        <a href="buses.php"><i class="fa-solid fa-bus me-2"></i> Manage Buses</a>
        <a href="../index.php"><i class="fa-solid fa-globe me-2"></i> Visit Site</a>
        <a href="../logout.php" class="text-danger mt-5"><i class="fa-solid fa-sign-out-alt me-2"></i> Logout</a>
    </div>
    
    <div class="col-md-10 main-content">
        <h2 class="mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="stat-card bg-routes">
                    <h3><?php echo $routesCount; ?></h3>
                    <p class="mb-0"><i class="fa-solid fa-route"></i> Total Routes</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card bg-buses">
                    <h3><?php echo $busesCount; ?></h3>
                    <p class="mb-0"><i class="fa-solid fa-bus"></i> Total Buses</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card bg-users">
                    <h3><?php echo $usersCount; ?></h3>
                    <p class="mb-0"><i class="fa-solid fa-users"></i> Registered Users</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
