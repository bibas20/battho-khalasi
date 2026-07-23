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

    // Ensure database connection is active
    if (!$conn->ping()) {
        $conn = getDbConnection();
    }

    // Insert into database
    $sql = "INSERT INTO fares(username, source, destination, fare, is_student) VALUES(?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    
    if(!$stmt){
        // Try reconnecting once if server went away
        $conn = getDbConnection();
        $stmt = $conn->prepare($sql);
        if(!$stmt){
            die("Error preparing statement: " . $conn->error);
        }
    }
    
    $stmt->bind_param("sssii", $username, $source, $destination, $fare, $isStudent);
    
    if($stmt->execute()){
        $fare_id = $conn->insert_id;
        header("Location: payment.php?id=" . $fare_id);
        exit();
    } else {
        die("<div style='font-family:sans-serif; padding:30px; text-align:center;'>
            <h2 style='color:#dc3545;'>Error Saving Fare</h2>
            <p>MySQL Error: " . htmlspecialchars($stmt->error) . "</p>
            <p><strong>Solution:</strong> Open <strong>XAMPP Control Panel</strong> and ensure <strong>MySQL</strong> is running (Green status).</p>
            <a href='fare.php' style='display:inline-block; margin-top:15px; padding:10px 20px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:5px;'>Try Again</a>
        </div>");
    }
    
    $stmt->close();
}

?>