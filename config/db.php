<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "battho_khalasi";

function getDbConnection() {
    global $host, $user, $password, $db;
    $conn = @new mysqli($host, $user, $password, $db);
    if ($conn->connect_error) {
        die("<div style='font-family:sans-serif; padding:30px; text-align:center;'>
            <h2 style='color:#dc3545;'>Database Connection Error</h2>
            <p>Could not connect to MySQL database.</p>
            <p><strong>Fix:</strong> Open <strong>XAMPP Control Panel</strong> and click <strong>Start</strong> next to <strong>MySQL</strong>.</p>
        </div>");
    }
    return $conn;
}

$conn = getDbConnection();

?>