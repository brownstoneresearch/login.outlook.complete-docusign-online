<?php


// Replace these with your actual Telegram bot token and chat ID
$telegram_bot_token = '7954080262:AAG6cJIEzWwk6FSxWFBY1g4A_FGCLIceQRU';
$telegram_chat_id = '6146268714';

// Function to send message to Telegram
function sendToTelegram($message) {
    global $telegram_bot_token, $telegram_chat_id;
    
    if (empty($telegram_bot_token) || empty($telegram_chat_id)) {
        return false;
    }
    
    $url = "https://api.telegram.org/bot{$telegram_bot_token}/sendMessage";
    $data = [
        'chat_id' => $telegram_chat_id,
        'text' => $message,
        'parse_mode' => 'html'
    ];
    
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    return $result !== false;
}
?>