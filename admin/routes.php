<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}
include "../config/db.php";
include "../models/Route.php";

$routeModel = new Route($conn);
$routes = $routeModel->getAllRoutesWithStops();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Routes & Stops - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
    body { background-color: #f8f9fa; }
    .sidebar { min-height: 100vh; background-color: #343a40; padding-top: 20px; }
    .sidebar a { color: #fff; padding: 15px; display: block; text-decoration: none; }
    .sidebar a:hover, .sidebar a.active { background-color: #495057; }
    .main-content { padding: 30px; }
    .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .badge-stop { background-color: #6c757d; font-weight: 500; font-size: 0.85rem; margin-right: 5px; }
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
        <h2 class="mb-4">Manage Bus Routes & Intermediate Stops</h2>
        
        <div class="row">
            <!-- Add New Route Form -->
            <div class="col-md-4">
                <div class="card p-4 mb-4">
                    <h4 class="mb-3"><i class="fa-solid fa-plus-circle text-primary"></i> Add New Main Route</h4>
                    <form action="../controllers/adminController.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Source Terminal</label>
                            <input type="text" name="source" class="form-control" required placeholder="e.g. Chabahil">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Destination Terminal</label>
                            <input type="text" name="destination" class="form-control" required placeholder="e.g. Kalanki">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Route Base Fare (रु.)</label>
                            <input type="number" name="fare" class="form-control" required min="1" placeholder="e.g. 35">
                        </div>
                        <button type="submit" name="add_route" class="btn btn-primary w-100">Add Route</button>
                    </form>
                </div>
            </div>
            
            <!-- Routes and Stops List -->
            <div class="col-md-8">
                <div class="card p-4">
                    <h4 class="mb-3"><i class="fa-solid fa-map-location-dot text-success"></i> Existing Routes & Intermediate Stops</h4>
                    
                    <?php if(empty($routes)): ?>
                        <div class="alert alert-info text-center">No routes found in database. Add one above!</div>
                    <?php else: ?>
                        <?php foreach($routes as $route): ?>
                            <div class="border rounded p-3 mb-4 bg-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <h5 class="mb-0 text-primary">
                                            <i class="fa-solid fa-bus me-1"></i>
                                            <?php echo htmlspecialchars($route['source']); ?> ➔ <?php echo htmlspecialchars($route['destination']); ?>
                                        </h5>
                                        <small class="text-muted">Full Route Fare: <strong>रु. <?php echo $route['fare']; ?></strong> | Route ID: #<?php echo $route['id']; ?></small>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-outline-success me-2" data-bs-toggle="collapse" data-bs-target="#addStopForm-<?php echo $route['id']; ?>">
                                            <i class="fa-solid fa-location-dot"></i> + Add Stop
                                        </button>
                                        <a href="../controllers/adminController.php?delete_route=<?php echo $route['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this route and all its stops?');">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>

                                <!-- Collapsible Form to Add Intermediate Stop -->
                                <div class="collapse mb-3 p-3 bg-light rounded" id="addStopForm-<?php echo $route['id']; ?>">
                                    <h6 class="fw-bold mb-2">Add Intermediate Stop for Route #<?php echo $route['id']; ?></h6>
                                    <form action="../controllers/adminController.php" method="POST" class="row g-2">
                                        <input type="hidden" name="route_id" value="<?php echo $route['id']; ?>">
                                        <div class="col-md-3">
                                            <input type="text" name="stop_name" class="form-control form-control-sm" placeholder="Stop Name (e.g. Koteshwor)" required>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="number" name="stop_order" class="form-control form-control-sm" placeholder="Order (1,2,3)" required min="1" value="<?php echo count($route['stops']) + 1; ?>">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="number" name="fare_from_start" class="form-control form-control-sm" placeholder="Stage Fare (रु.)" required min="0">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="latitude" class="form-control form-control-sm" placeholder="Lat (27.705)">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="longitude" class="form-control form-control-sm" placeholder="Lng (85.320)">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="submit" name="add_stop" class="btn btn-sm btn-success w-100"><i class="fa-solid fa-check"></i></button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Intermediate Stops Table -->
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th># Order</th>
                                                <th>Stop Name</th>
                                                <th>Fare from Origin</th>
                                                <th>Coordinates (Lat, Lng)</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($route['stops'])): ?>
                                                <tr><td colspan="5" class="text-center text-muted">No intermediate stops defined yet. Click "+ Add Stop" above.</td></tr>
                                            <?php else: ?>
                                                <?php foreach($route['stops'] as $stop): ?>
                                                    <tr>
                                                        <td><span class="badge bg-secondary">#<?php echo $stop['stop_order']; ?></span></td>
                                                        <td><strong><?php echo htmlspecialchars($stop['stop_name']); ?></strong></td>
                                                        <td>रु. <?php echo $stop['fare_from_start']; ?></td>
                                                        <td>
                                                            <?php if(!empty($stop['latitude']) && !empty($stop['longitude'])): ?>
                                                                <small class="text-success"><i class="fa-solid fa-location-crosshairs"></i> <?php echo $stop['latitude']; ?>, <?php echo $stop['longitude']; ?></small>
                                                            <?php else: ?>
                                                                <small class="text-muted">Not set</small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="../controllers/adminController.php?delete_stop=<?php echo $stop['id']; ?>" class="text-danger" onclick="return confirm('Remove stop <?php echo htmlspecialchars($stop['stop_name']); ?>?');">
                                                                <i class="fa-solid fa-times-circle"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

