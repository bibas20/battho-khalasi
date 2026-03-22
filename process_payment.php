<?php
session_start();
if(!isset($_SESSION['user']) || !isset($_POST['pay_now'])){
    header("Location: index.php");
    exit();
}

require_once 'config/db.php';

$fare_id = intval($_POST['fare_id']);
$payment_method = $_POST['payment_method'];

// Optional: check if the database has payment_status column. If not, ignore DB update error.
$stmt = $conn->prepare("UPDATE fares SET payment_status = 'completed' WHERE id = ? AND username = ?");
if($stmt !== false) {
    $stmt->bind_param("is", $fare_id, $_SESSION['user']);
    $stmt->execute();
}

// Fetch details for success ticket
$stmt2 = $conn->prepare("SELECT * FROM fares WHERE id = ?");
$stmt2->bind_param("i", $fare_id);
$stmt2->execute();
$fareData = $stmt2->get_result()->fetch_assoc();

if(!$fareData) {
    die("Payment processed but ticket not found!");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - <?php echo ucfirst($payment_method); ?></title>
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
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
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
            from { transform: scale(0); }
            to { transform: scale(1); }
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
        .detail-item:last-child { border-bottom: none; }
        .detail-label { color: #666; font-weight: 500; }
        .detail-value { color: #333; font-weight: 600; }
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
        <h2>Payment Successful!</h2>
        <p>Thank you for travelling with us. Paid via <?php echo ucfirst(htmlspecialchars($payment_method)); ?></p>
        
        <div class="details-box">
            <div class="detail-item">
                <span class="detail-label">From:</span>
                <span class="detail-value"><?php echo htmlspecialchars($fareData['source']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">To:</span>
                <span class="detail-value"><?php echo htmlspecialchars($fareData['destination']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Fare Paid:</span>
                <span class="detail-value text-success fs-5">रु. <?php echo htmlspecialchars($fareData['fare']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Student Discount:</span>
                <span class="detail-value"><?php echo $fareData['is_student'] ? 'Applied' : 'None'; ?></span>
            </div>
        </div>
        
        <a href="index.php" class="btn btn-primary px-4 py-2 mt-2">Go Home</a>
        
        <div class="countdown mt-3">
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
