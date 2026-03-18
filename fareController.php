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
        // Show success page with thank you message
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Payment Successful</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    margin: 0;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                }
                .success-card {
                    background: white;
                    border-radius: 12px;
                    padding: 60px 40px;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
                    text-align: center;
                    max-width: 500px;
                    animation: slideIn 0.6s ease-out;
                }
                @keyframes slideIn {
                    from {
                        opacity: 0;
                        transform: translateY(-30px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                .checkmark {
                    width: 80px;
                    height: 80px;
                    background: #4CAF50;
                    border-radius: 50%;
                    margin: 0 auto 30px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 50px;
                    color: white;
                    animation: scaleIn 0.6s ease-out 0.2s both;
                }
                @keyframes scaleIn {
                    from {
                        transform: scale(0);
                    }
                    to {
                        transform: scale(1);
                    }
                }
                .success-card h2 {
                    color: #333;
                    font-size: 28px;
                    margin-bottom: 10px;
                    font-weight: 600;
                }
                .success-card p {
                    color: #666;
                    margin-bottom: 30px;
                    font-size: 16px;
                }
                .details-box {
                    background: #f8f9fa;
                    border-left: 4px solid #667eea;
                    padding: 20px;
                    margin: 30px 0;
                    text-align: left;
                    border-radius: 4px;
                }
                .detail-item {
                    display: flex;
                    justify-content: space-between;
                    padding: 10px 0;
                    border-bottom: 1px solid #e0e0e0;
                }
                .detail-item:last-child {
                    border-bottom: none;
                }
                .detail-label {
                    color: #666;
                    font-weight: 500;
                }
                .detail-value {
                    color: #333;
                    font-weight: 600;
                }
                .countdown {
                    color: #667eea;
                    font-weight: bold;
                    margin-top: 20px;
                }
            </style>
        </head>
        <body>
            <div class="success-card">
                <div class="checkmark">✓</div>
                <h2>Thank You!</h2>
                <p>Thank you for travelling with us</p>
                
                <div class="details-box">
                    <div class="detail-item">
                        <span class="detail-label">From:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($source); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">To:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($destination); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Fare:</span>
                        <span class="detail-value">रु. <?php echo htmlspecialchars($fare); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Student:</span>
                        <span class="detail-value"><?php echo $isStudent ? 'Yes' : 'No'; ?></span>
                    </div>
                </div>
                
                <div class="countdown">
                    Redirecting to home in <span id="countdown">5</span> seconds...
                </div>
            </div>
            
            <script>
                let count = 5;
                const countdownElement = document.getElementById('countdown');
                
                const timer = setInterval(function() {
                    count--;
                    countdownElement.textContent = count;
                    if(count === 0) {
                        clearInterval(timer);
                        window.location.href = 'index.php';
                    }
                }, 1000);
            </script>
        </body>
        </html>
        <?php
        exit();
    } else {
        die("Error saving fare: " . $stmt->error);
    }
    
    $stmt->close();
}

?>