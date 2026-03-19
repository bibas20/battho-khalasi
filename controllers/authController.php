<?php
session_start();

include "../config/db.php";
include "../models/User.php";

$userModel = new User($conn);

// REGISTER
if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($userModel->register($username, $email, $password)){

        header("Location: ../login.php");
        exit();

    } else {

        echo "Registration failed";

    }
}


// LOGIN PROCESS
if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // This calls the login method in models/User.php which verifies the hashed password
    $user = $userModel->login($username, $password);

    if($user){

        // If an admin tries to login, check if they actually have the admin role
        if(isset($_POST['is_admin_login']) && $user['role'] !== 'admin'){
            echo "<script>alert('Access Denied: You do not have admin privileges.'); window.location.href='../admin_login.php';</script>";
            exit();
        }

        // Login successful! Save user information into the current session
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on the user's role
        if($user['role'] === 'admin'){
            header("Location: ../admin/index.php"); // Send admin to the Dashboard
        } else {
            header("Location: ../index.php"); // Send normal passenger to the Home page
        }
        exit();

    } else {
        // Login failed.
        // We figure out which page they came from (Admin Login vs User Login) to send them back appropriately
        $redirectUrl = isset($_POST['is_admin_login']) ? '../admin_login.php' : '../login.php';
        
        // Show an error popup over the browser and go back
        echo "<script>alert('Invalid username or password!'); window.location.href='" . $redirectUrl . "';</script>";
        exit();
    }
}
?>