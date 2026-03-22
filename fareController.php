<?php

session_start();

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "config/db.php";

// Handle form submission
if(isset($_POST['save_fare'])){

    $username = $_POST['username'];
    $source = $_POST['source'];
    $destination = $_POST['destination'];
    $fare = $_POST['fare'];
    $isStudent = isset($_POST['student']) ? 1 : 0;

    // Validation
    if(empty($source) || empty($destination) || empty($fare)){
        die("Error: Please fill all required fields");
    }

    if($source === $destination){
        die("Error: Pickup and destination cannot be the same");
    }

    // Insert into database
    $sql = "INSERT INTO fares(username, source, destination, fare, is_student) VALUES(?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    
    if(!$stmt){
        die("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param("sssii", $username, $source, $destination, $fare, $isStudent);
    
    if($stmt->execute()){
        $fare_id = $conn->insert_id;
        header("Location: payment.php?id=" . $fare_id);
        exit();
    } else {
        die("Error saving fare: " . $stmt->error);
    }
    
    $stmt->close();
}

?>