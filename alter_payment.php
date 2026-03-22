<?php
require_once __DIR__ . '/config/db.php';
$sql = "ALTER TABLE fares ADD COLUMN payment_status ENUM('pending', 'completed') DEFAULT 'pending'";
if($conn->query($sql) === TRUE) {
    echo "Column added successfully.\n";
} else {
    echo "Error or column already exists: " . $conn->error . "\n";
}
?>
