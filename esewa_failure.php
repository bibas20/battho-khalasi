<?php
session_start();

$fare_id = isset($_GET['fare_id']) ? intval($_GET['fare_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled / Failed</title>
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
        .error-card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 450px;
            width: 90%;
        }
        .error-icon {
            width: 70px;
            height: 70px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin: 0 auto 20px;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">✕</div>
        <h4 class="text-danger">Payment Cancelled or Failed</h4>
        <p class="text-muted mt-2">Your eSewa transaction could not be completed. No amount was deducted.</p>

        <?php if ($fare_id > 0): ?>
            <a href="payment.php?id=<?php echo $fare_id; ?>" class="btn btn-primary w-100 py-2 mt-3">Retry Payment</a>
        <?php else: ?>
            <a href="index.php" class="btn btn-primary w-100 py-2 mt-3">Return to Home</a>
        <?php endif; ?>
        <a href="index.php" class="btn btn-link text-decoration-none w-100 mt-2 text-secondary">Cancel and Return Home</a>
    </div>
</body>
</html>
