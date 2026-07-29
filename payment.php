<?php
session_start();
if(!isset($_SESSION['user']) || !isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

require_once 'config/db.php';
$fare_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM fares WHERE id = ? AND username = ?");
$stmt->bind_param("is", $fare_id, $_SESSION['user']);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("Invalid payment request.");
}
$fareData = $result->fetch_assoc();

// QR Code data
$qrData = $fareData['username'] . "|" . $fareData['source'] . "|" . $fareData['destination'] . "|" . $fareData['fare'];
$qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrData);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .payment-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
        }
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .summary-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            border-left: 4px solid #0d6efd;
        }
        #qr-details {
            display: none;
            text-align: center;
        }
        #qr-details img {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="payment-card">
        <div class="payment-header">
            <h3>Complete Payment</h3>
            <p class="text-muted">Battho Pay Secure Checkout</p>
        </div>
        
        <div class="summary-box">
            <div class="d-flex justify-content-between mb-2">
                <span>Route:</span>
                <strong><?php echo htmlspecialchars($fareData['source']) . ' to ' . htmlspecialchars($fareData['destination']); ?></strong>
            </div>
            <div class="d-flex justify-content-between">
                <span>Total Amount:</span>
                <strong class="text-success fs-5">रु. <?php echo htmlspecialchars($fareData['fare']); ?></strong>
            </div>
        </div>

        <form id="payment-form" action="esewa_payment.php" method="POST">
            <input type="hidden" name="fare_id" value="<?php echo $fare_id; ?>">
            
            <div class="mb-3">
                <label class="form-label">Select Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="esewa" selected>eSewa</option>
                    <option value="card">Credit / Debit Card</option>
                    <!-- <option value="qr">QR Scan (Manual)</option> -->
                </select>
            </div>
            
            <!-- <div id="esewa-details" class="text-center my-3 p-3 bg-light rounded border border-success">
                <div class="mb-2">
                    <span class="badge bg-success fs-6 px-3 py-2">eSewa ePay Gateway</span>
                </div>
                <p class="text-muted small mb-0">You will be redirected securely to eSewa to complete your payment using API v2.</p>
            </div> -->

            <div id="card-details">
                <div class="mb-3">
                    <label class="form-label">Card Number</label>
                    <input type="text" class="form-control" id="card_number" name="card_number" placeholder="1234 5678 9101 1121" pattern="^[\d\s]{19}$" title="Enter a valid 16-digit card number" maxlength="19">
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label class="form-label">Expiry (MM/YY)</label>
                        <input type="text" class="form-control" name="expiry" placeholder="MM/YY" pattern="^(0[1-9]|1[0-2])\/\d{2}$" title="Format: MM/YY (e.g., 12/26)" maxlength="5">
                    </div>
                    <div class="col-6">
                        <label class="form-label">CVV</label>
                        <input type="password" class="form-control" name="cvv" placeholder="123" pattern="^\d{3,4}$" title="Enter a valid 3 or 4 digit CVV" maxlength="4">
                    </div>
                </div>
            </div>

            <div id="qr-details">
                <p class="text-muted">Scan the QR code below using your wallet app to pay.</p>
                <img src="<?php echo $qrCodeUrl; ?>" alt="Payment QR Code">
                <div class="form-check text-start mt-2">
                    <input class="form-check-input" type="checkbox" id="qr_confirm">
                    <label class="form-check-label" for="qr_confirm">
                        I confirm that I have scanned and paid the amount.
                    </label>
                </div>
            </div>

            <button type="submit" id="pay-btn" name="pay_now" class="btn btn-success w-100 py-2 mt-3">Proceed to eSewa Portal</button>
            <a href="index.php" class="btn btn-link w-100 text-decoration-none mt-2 text-danger">Cancel Payment</a>
        </form>
    </div>

    <script>
        const paymentForm = document.getElementById('payment-form');
        const paymentSelect = document.querySelector('select[name="payment_method"]');
        const esewaDetails = document.getElementById('esewa-details');
        const cardDetails = document.getElementById('card-details');
        const qrDetails = document.getElementById('qr-details');
        const payBtn = document.getElementById('pay-btn');
        const qrConfirm = document.getElementById('qr_confirm');

        function togglePaymentMethod() {
            const method = paymentSelect.value;
            
            // Hide all detail blocks first
            esewaDetails.style.display = 'none';
            cardDetails.style.display = 'none';
            qrDetails.style.display = 'none';

            // Disable required on conditional fields
            cardDetails.querySelectorAll('input').forEach(i => i.required = false);
            qrConfirm.required = false;

            if (method === 'esewa') {
                paymentForm.action = 'esewa_payment.php';
                esewaDetails.style.display = 'block';
                payBtn.innerText = "Proceed to eSewa Portal";
                payBtn.className = "btn btn-success w-100 py-2 mt-3";
                payBtn.disabled = false;
            } else if (method === 'card') {
                paymentForm.action = 'process_payment.php';
                cardDetails.style.display = 'block';
                cardDetails.querySelectorAll('input').forEach(i => i.required = true);
                payBtn.innerText = "Pay रु. <?php echo htmlspecialchars($fareData['fare']); ?>";
                payBtn.className = "btn btn-primary w-100 py-2 mt-3";
                payBtn.disabled = false;
            } else if (method === 'qr') {
                paymentForm.action = 'process_payment.php';
                qrDetails.style.display = 'block';
                qrConfirm.required = true;
                payBtn.innerText = "Confirm QR Payment";
                payBtn.className = "btn btn-primary w-100 py-2 mt-3";
            }
        }

        paymentSelect.addEventListener('change', togglePaymentMethod);
        
        // Auto-format card number to have spaces every 4 digits
        document.getElementById('card_number').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 16) value = value.slice(0, 16);
            value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            e.target.value = value;
        });
        
        // Initialize state
        togglePaymentMethod();
    </script>
</body>
</html>
