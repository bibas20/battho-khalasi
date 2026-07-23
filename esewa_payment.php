<?php
session_start();
if(!isset($_SESSION['user']) || !isset($_POST['fare_id'])){
    header("Location: index.php");
    exit();
}

require_once 'config/db.php';
require_once 'config/esewa.php';

$fare_id = intval($_POST['fare_id']);

// Fetch fare details from DB
$stmt = $conn->prepare("SELECT * FROM fares WHERE id = ? AND username = ?");
$stmt->bind_param("is", $fare_id, $_SESSION['user']);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("Invalid fare payment request.");
}

$fareData = $result->fetch_assoc();

$amount = intval($fareData['fare']);
$tax_amount = 0;
$product_service_charge = 0;
$product_delivery_charge = 0;
$total_amount = $amount + $tax_amount + $product_service_charge + $product_delivery_charge;

// Unique transaction UUID format: FARE-fare_id-timestamp (e.g., FARE-12-1721752345)
$transaction_uuid = "FARE-" . $fare_id . "-" . time();
$signed_field_names = "total_amount,transaction_uuid,product_code";

$signatureData = [
    'total_amount'     => (string)$total_amount,
    'transaction_uuid' => (string)$transaction_uuid,
    'product_code'     => (string)ESEWA_PRODUCT_CODE
];

// Generate Base64 HMAC-SHA256 signature
$signature = generateEsewaSignature($signed_field_names, $signatureData, ESEWA_SECRET_KEY);

// Build return URLs dynamically using forward slashes for Windows compatibility
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'];
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = $protocol . $domainName . rtrim($scriptDir, '/');

$success_url = $baseUrl . "/esewa_success.php";
$failure_url = $baseUrl . "/esewa_failure.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connecting to eSewa...</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
        .redirect-card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }
        .esewa-logo {
            font-size: 24px;
            font-weight: bold;
            color: #60bb46;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="redirect-card">
        <div class="esewa-logo">eSewa Payment Gateway</div>
        <div class="spinner-border text-success mb-3" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h5>Connecting to eSewa...</h5>
        <p class="text-muted small">Please do not refresh or close this page.</p>

        <!-- eSewa ePay v2 HTML Auto-submit Form -->
        <form id="esewaForm" action="<?php echo ESEWA_PAYMENT_URL; ?>" method="POST">
            <input type="hidden" name="amount" value="<?php echo $amount; ?>" required>
            <input type="hidden" name="tax_amount" value="<?php echo $tax_amount; ?>" required>
            <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>" required>
            <input type="hidden" name="transaction_uuid" value="<?php echo $transaction_uuid; ?>" required>
            <input type="hidden" name="product_code" value="<?php echo ESEWA_PRODUCT_CODE; ?>" required>
            <input type="hidden" name="product_service_charge" value="<?php echo $product_service_charge; ?>" required>
            <input type="hidden" name="product_delivery_charge" value="<?php echo $product_delivery_charge; ?>" required>
            <input type="hidden" name="success_url" value="<?php echo $success_url; ?>" required>
            <input type="hidden" name="failure_url" value="<?php echo $failure_url; ?>" required>
            <input type="hidden" name="signed_field_names" value="<?php echo $signed_field_names; ?>" required>
            <input type="hidden" name="signature" value="<?php echo $signature; ?>" required>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("esewaForm").submit();
        });
    </script>
</body>
</html>
