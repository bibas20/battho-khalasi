<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";
include "../models/Route.php";
include "../models/Bus.php";
include "../models/User.php";

$routeModel = new Route($conn);
$busModel = new Bus($conn);
$userModel = new User($conn);

// -------- USERS --------
if(isset($_POST['update_user_role'])){
    $id = intval($_POST['user_id']);
    $role = trim($_POST['role']);
    if(in_array($role, ['admin', 'user'])) {
        $userModel->updateUserRole($id, $role);
    }
    header("Location: ../admin/users.php");
    exit();
}

if(isset($_GET['delete_user'])){
    $id = intval($_GET['delete_user']);
    $userModel->deleteUser($id);
    header("Location: ../admin/users.php");
    exit();
}

// -------- ROUTES --------
if(isset($_POST['add_route'])){
    $source = trim($_POST['source']);
    $destination = trim($_POST['destination']);
    $fare = intval($_POST['fare']);

    if(!empty($source) && !empty($destination) && $fare > 0){
        $routeModel->addRoute($source, $destination, $fare);
    }
    header("Location: ../admin/routes.php");
    exit();
}

if(isset($_GET['delete_route'])){
    $id = intval($_GET['delete_route']);
    $routeModel->deleteRoute($id);
    header("Location: ../admin/routes.php");
    exit();
}

// -------- ROUTE STOPS --------
if(isset($_POST['add_stop'])){
    $route_id = intval($_POST['route_id']);
    $stop_name = trim($_POST['stop_name']);
    $stop_order = intval($_POST['stop_order']);
    $lat = !empty($_POST['latitude']) ? floatval($_POST['latitude']) : null;
    $lng = !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;
    $fare_from_start = intval($_POST['fare_from_start']);

    if($route_id > 0 && !empty($stop_name) && $stop_order > 0){
        $routeModel->addStop($route_id, $stop_name, $stop_order, $lat, $lng, $fare_from_start);
    }
    header("Location: ../admin/routes.php");
    exit();
}

if(isset($_GET['delete_stop'])){
    $id = intval($_GET['delete_stop']);
    $routeModel->deleteStop($id);
    header("Location: ../admin/routes.php");
    exit();
}


// -------- BUSES --------
if(isset($_POST['add_bus'])){
    $bus_number = trim($_POST['bus_number']);
    $capacity = intval($_POST['capacity']);
    $route_id = isset($_POST['route_id']) ? intval($_POST['route_id']) : null;

    if(!empty($bus_number) && $capacity > 0){
        $busModel->addBus($bus_number, $capacity, $route_id);
    }
    header("Location: ../admin/buses.php");
    exit();
}

if(isset($_GET['delete_bus'])){
    $id = intval($_GET['delete_bus']);
    $busModel->deleteBus($id);
    header("Location: ../admin/buses.php");
    exit();
}

?>
