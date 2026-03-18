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


// LOGIN
if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = $userModel->login($username, $password);

    if($user){

        // ✅ set session properly
        $_SESSION['user'] = $user['username'];

        header("Location: ../profile.php");
        exit();

    } else {

        echo "Invalid credentials";

    }
}
?>