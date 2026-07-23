<?php
// eSewa ePay v2 Configuration & Utilities

// Set to false for Live Production, true for Sandbox/Testing
$is_production = false;

if ($is_production) {
    define('ESEWA_PRODUCT_CODE', 'YOUR_LIVE_PRODUCT_CODE'); // Set your live Merchant Product Code here
    define('ESEWA_SECRET_KEY', 'YOUR_LIVE_SECRET_KEY');     // Set your live Secret Key here
    define('ESEWA_PAYMENT_URL', 'https://epay.esewa.com.np/api/epay/main/v2/form');
    define('ESEWA_STATUS_URL', 'https://epay.esewa.com.np/api/epay/transaction/status/');
} else {
    // Sandbox / UAT Test Credentials
    define('ESEWA_PRODUCT_CODE', 'EPAYTEST');
    define('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q');
    define('ESEWA_PAYMENT_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');
    define('ESEWA_STATUS_URL', 'https://rc-epay.esewa.com.np/api/epay/transaction/status/');
}

$esewa_config = [
    'product_code' => ESEWA_PRODUCT_CODE,
    'secret_key'   => ESEWA_SECRET_KEY,
    'payment_url'  => ESEWA_PAYMENT_URL,
    'status_url'   => ESEWA_STATUS_URL
];

/**
 * Generate HMAC-SHA256 signature for eSewa ePay v2
 */
function generateEsewaSignature($signed_field_names, $data, $secret_key) {
    $fields = explode(',', $signed_field_names);
    $parts = [];
    foreach ($fields as $field) {
        $field = trim($field);
        if (isset($data[$field])) {
            $parts[] = $field . "=" . trim($data[$field]);
        }
    }
    $data_to_sign = implode(',', $parts);
    $hash = hash_hmac('sha256', $data_to_sign, trim($secret_key), true);
    return base64_encode($hash);
}

/**
 * Server-to-Server Verification of transaction status via eSewa Status Check API
 */
function verifyEsewaTransaction($product_code, $total_amount, $transaction_uuid) {
    $url = ESEWA_STATUS_URL . "?product_code=" . urlencode($product_code) . "&total_amount=" . urlencode($total_amount) . "&transaction_uuid=" . urlencode($transaction_uuid);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code === 200 && $response) {
        $decoded = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }
    }
    return false;
}
?>
