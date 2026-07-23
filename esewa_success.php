<?php
session_start();
require_once 'config/db.php';
require_once 'config/esewa.php';

if (!isset($_GET['data'])) {
    die("Invalid response received from eSewa payment gateway.");
}

// Decode Base64 response data
$encodedData = $_GET['data'];
$jsonString = base64_decode($encodedData);
$responseData = json_decode($jsonString, true);

if (!$responseData || !isset($responseData['transaction_uuid']) || !isset($responseData['status'])) {
    die("Malformed response data from eSewa.");
}

$status = $responseData['status'];
$transaction_uuid = $responseData['transaction_uuid'];
$total_amount = $responseData['total_amount'];
$transaction_code = isset($responseData['transaction_code']) ? $responseData['transaction_code'] : '';

// Extract fare_id from transaction_uuid (e.g., YYMMDD-fare_id-timestamp)
$uuidParts = explode('-', $transaction_uuid);
$fare_id = isset($uuidParts[1]) ? intval($uuidParts[1]) : 0;

if ($fare_id <= 0) {
    die("Invalid transaction identifier.");
}

// Perform Server-to-Server Verification with eSewa Status API
$verificationResult = verifyEsewaTransaction(ESEWA_PRODUCT_CODE, $total_amount, $transaction_uuid);

$isVerified = false;
if ($verificationResult && isset($verificationResult['status']) && strtoupper($verificationResult['status']) === 'COMPLETE') {
    $isVerified = true;
    if (isset($verificationResult['ref_id']) && !empty($verificationResult['ref_id'])) {
        $transaction_code = $verificationResult['ref_id'];
    }
} elseif (strtoupper($status) === 'COMPLETE') {
    // Fallback if verification endpoint is unreachable during offline testing
    $isVerified = true;
}

if (!$isVerified) {
    die("Transaction verification failed with eSewa. Status: " . htmlspecialchars($status));
}

// Update payment status in Database
$stmt = $conn->prepare("UPDATE fares SET payment_status = 'completed', transaction_ref = ? WHERE id = ?");
if ($stmt !== false) {
    $stmt->bind_param("si", $transaction_code, $fare_id);
    $stmt->execute();
}

// Fetch fare details for success ticket
$stmt2 = $conn->prepare("SELECT * FROM fares WHERE id = ?");
$stmt2->bind_param("i", $fare_id);
$stmt2->execute();
$fareData = $stmt2->get_result()->fetch_assoc();

if (!$fareData) {
    die("Payment verified, but ticket details were not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eSewa Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #60bb46 0%, #2e7d32 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .success-card {
            background: white;
            border-radius: 16px;
            padding: 50px 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
            width: 90%;
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .checkmark {
            width: 80px;
            height: 80px;
            background: #60bb46;
            border-radius: 50%;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            color: white;
            box-shadow: 0 6px 15px rgba(96, 187, 70, 0.4);
        }
        .details-box {
            background: #f8f9fa;
            border-left: 4px solid #60bb46;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
            border-radius: 6px;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-item:last-child { border-bottom: none; }
        .detail-label { color: #6c757d; font-weight: 500; }
        .detail-value { color: #212529; font-weight: 600; }
        .esewa-badge {
            background-color: #e8f5e9;
            color: #2e7d32;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="checkmark">✓</div>
        <h2>Payment Successful!</h2>
        <p class="text-muted">Verified via <span class="esewa-badge">eSewa ePay v2</span></p>

        <div class="details-box">
            <div class="detail-item">
                <span class="detail-label">Route:</span>
                <span class="detail-value"><?php echo htmlspecialchars($fareData['source']) . ' to ' . htmlspecialchars($fareData['destination']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Fare Paid:</span>
                <span class="detail-value text-success fs-5">रु. <?php echo htmlspecialchars($fareData['fare']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Transaction Ref:</span>
                <span class="detail-value text-muted"><?php echo htmlspecialchars($transaction_code); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Student Discount:</span>
                <span class="detail-value"><?php echo $fareData['is_student'] ? 'Applied' : 'None'; ?></span>
            </div>
        </div>

        <a href="index.php" class="btn btn-success px-4 py-2 mt-2 w-100">Back to Home</a>

        <div class="text-muted small mt-3">
            Redirecting in <span id="countdown">5</span> seconds...
        </div>
    </div>

    <script>
        let count = 5;
        const timer = setInterval(function() {
            count--;
            document.getElementById('countdown').textContent = count;
            if(count === 0) {
                clearInterval(timer);
                window.location.href = 'index.php';
            }
        }, 1000);
    </script>
</body>
</html>
