<?php
// Verify reCAPTCHA v2 token
session_start();

// Replace with your actual reCAPTCHA secret key
$recaptcha_secret = '6Lea4ygsAAAAAA-kb_XJ3f-X6eXNuuNo1Linbid_';

// Check if token is provided
if (!isset($_POST['g-recaptcha-response']) || empty($_POST['g-recaptcha-response'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No reCAPTCHA token provided']);
    exit;
}

$token = $_POST['g-recaptcha-response'];

// Verify the token with Google
$verify_url = 'https://www.google.com/recaptcha/api/siteverify';
$data = [
    'secret' => $recaptcha_secret,
    'response' => $token,
    'remoteip' => $_SERVER['REMOTE_ADDR']
];

$options = [
    'http' => [
        'header' => "Content-type: application/x-www-form-urlencoded\r\n",
        'method' => 'POST',
        'content' => http_build_query($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($verify_url, false, $context);

if ($result === FALSE) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to verify reCAPTCHA']);
    exit;
}

$response = json_decode($result, true);

if ($response['success']) {
    // Store verification in session
    $_SESSION['recaptcha_verified'] = true;
    $_SESSION['recaptcha_timestamp'] = time();
    
    echo json_encode([
        'success' => true,
        'challenge_ts' => $response['challenge_ts'],
        'hostname' => $response['hostname']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'reCAPTCHA verification failed',
        'error_codes' => $response['error-codes'] ?? []
    ]);
}
?>