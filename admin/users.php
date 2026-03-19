<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}
include "../config/db.php";
include "../models/User.php";

$userModel = new User($conn);
$users = $userModel->getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - Admin</title>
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
        <a href="users.php" class="active"><i class="fa-solid fa-users me-2"></i> Manage Users</a>
        <a href="routes.php"><i class="fa-solid fa-route me-2"></i> Manage Routes & Fares</a>
        <a href="buses.php"><i class="fa-solid fa-bus me-2"></i> Manage Buses</a>
        <a href="../index.php"><i class="fa-solid fa-globe me-2"></i> Visit Site</a>
        <a href="../logout.php" class="text-danger mt-5"><i class="fa-solid fa-sign-out-alt me-2"></i> Logout</a>
    </div>
    
    <div class="col-md-10 main-content">
        <h2 class="mb-4">Manage Registered Users</h2>
        
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-striped table-hover mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($users)): ?>
                            <tr><td colspan="6" class="text-center">No users found</td></tr>
                        <?php else: ?>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <form action="../controllers/adminController.php" method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="role" class="form-select form-select-sm me-2" style="width: 100px;">
                                            <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                                            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                        <button type="submit" name="update_user_role" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <?php if($user['username'] !== $_SESSION['user']): // Prevent deleting oneself ?>
                                        <a href="../controllers/adminController.php?delete_user=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('WARNING: Are you sure you want to permanently delete user <?php echo htmlspecialchars($user['username']); ?>?');"><i class="fa-solid fa-trash"></i> Delete</a>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Current User</span>
                                    <?php endif; ?>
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
</body>
</html>
