<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}
include "../config/db.php";
include "../models/Route.php";

$routeModel = new Route($conn);
$routes = $routeModel->getAllRoutes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Routes - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body { background-color: #f8f9fa; }
    .sidebar { min-height: 100vh; background-color: #343a40; padding-top: 20px; }
    .sidebar a { color: #fff; padding: 15px; display: block; text-decoration: none; }
    .sidebar a:hover, .sidebar a.active { background-color: #495057; }
    .main-content { padding: 30px; }
    .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<div class="row g-0">
    <div class="col-md-2 sidebar">
        <h4 class="text-center text-white mb-4"><i class="fa-solid fa-robot"></i> Admin Panel</h4>
        <a href="index.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
        <a href="users.php"><i class="fa-solid fa-users me-2"></i> Manage Users</a>
        <a href="routes.php" class="active"><i class="fa-solid fa-route me-2"></i> Manage Routes & Fares</a>
        <a href="buses.php"><i class="fa-solid fa-bus me-2"></i> Manage Buses</a>
        <a href="../index.php"><i class="fa-solid fa-globe me-2"></i> Visit Site</a>
        <a href="../logout.php" class="text-danger mt-5"><i class="fa-solid fa-sign-out-alt me-2"></i> Logout</a>
    </div>
    
    <div class="col-md-10 main-content">
        <h2 class="mb-4">Manage Routes & Fares</h2>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card p-4">
                    <h4>Add New Route</h4>
                    <form action="../controllers/adminController.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Source</label>
                            <input type="text" name="source" class="form-control" required placeholder="e.g. Chabahil">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Destination</label>
                            <input type="text" name="destination" class="form-control" required placeholder="e.g. Kalanki">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Base Fare (रु.)</label>
                            <input type="number" name="fare" class="form-control" required min="1">
                        </div>
                        <button type="submit" name="add_route" class="btn btn-primary w-100">Add Route</button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card p-4">
                    <h4>Existing Routes</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mt-3">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Source</th>
                                    <th>Destination</th>
                                    <th>Fare (रु.)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($routes)): ?>
                                    <tr><td colspan="5" class="text-center">No routes found</td></tr>
                                <?php else: ?>
                                    <?php foreach($routes as $route): ?>
                                    <tr>
                                        <td><?php echo $route['id']; ?></td>
                                        <td><?php echo htmlspecialchars($route['source']); ?></td>
                                        <td><?php echo htmlspecialchars($route['destination']); ?></td>
                                        <td>रु. <?php echo $route['fare']; ?></td>
                                        <td>
                                            <a href="../controllers/adminController.php?delete_route=<?php echo $route['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this route?');"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
