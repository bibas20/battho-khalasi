<?php
require_once __DIR__ . '/config/db.php';

// Add payment_status column if missing
$sql1 = "SHOW COLUMNS FROM fares LIKE 'payment_status'";
$res1 = $conn->query($sql1);
if($res1 && $res1->num_rows == 0) {
    $conn->query("ALTER TABLE fares ADD COLUMN payment_status ENUM('pending', 'completed') DEFAULT 'pending'");
    echo "payment_status column added successfully.\n";
} else {
    echo "payment_status column already exists.\n";
}

// Add transaction_ref column if missing
$sql2 = "SHOW COLUMNS FROM fares LIKE 'transaction_ref'";
$res2 = $conn->query($sql2);
if($res2 && $res2->num_rows == 0) {
    $conn->query("ALTER TABLE fares ADD COLUMN transaction_ref VARCHAR(100) NULL AFTER payment_status");
    echo "transaction_ref column added successfully.\n";
} else {
    echo "transaction_ref column already exists.\n";
}
?>

