<?php
/* TWILIO CONFIGURATION */
define('TWILIO_SID', 'AC4a0ab33590bf23cc6af98c10eb299584'); // Replace with your Account SID
define('TWILIO_TOKEN', 'a9cf50e0aebc1a4b9e8ce8720b45d02b'); // Replace with your Auth Token
define('TWILIO_FROM', '+12623004959'); // Replace with your Twilio Phone Number
define('ADMIN_PHONE', '+917305650469'); // Replace with Admin's Mobile Number check 

function sendSMS($to, $message) {
    // Basic formatting for phone number (assuming India +91 if missing, or user provides full)
    // Twilio requires E.164 format (e.g., +919999999999)
    
    // Remove any non-numeric characters (except +)
    $to = preg_replace('/[^0-9+]/', '', $to);

    // If it starts with +, assume it's valid (e.g. +91...)
    if(strpos($to, '+') === 0) {
        // ok
    } 
    // If it starts with 0, remove the leading 0 (e.g. 098...) -> 98...
    elseif(strpos($to, '0') === 0) {
        $to = substr($to, 1);
        // After removing 0, if it is 10 digits, add +91
        if(strlen($to) === 10) {
            $to = '+91' . $to;
        }
    }
    // If it is 10 digits, add +91
    elseif(strlen($to) === 10) {
        $to = '+91' . $to;
    }
    // If it is 12 digits starting with 91, add + (e.g. 9198...) -> +9198...
    elseif(strlen($to) === 12 && substr($to, 0, 2) === '91') {
        $to = '+' . $to;
    }
    // Default fallback
    else {
        if(strpos($to, '+') !== 0) $to = '+91' . $to;
    }

    $url = "https://api.twilio.com/2010-04-01/Accounts/" . TWILIO_SID . "/Messages.json";
    $data = array(
        'From' => TWILIO_FROM,
        'To' => $to,
        'Body' => $message
    );

    $post = http_build_query($data);
    $x = curl_init($url);
    curl_setopt($x, CURLOPT_POST, true);
    curl_setopt($x, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($x, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($x, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($x, CURLOPT_USERPWD, TWILIO_SID . ":" . TWILIO_TOKEN);
    curl_setopt($x, CURLOPT_POSTFIELDS, $post);
    $y = curl_exec($x);
    curl_close($x);
    
    // Log response for debugging
    file_put_contents('sms_log.txt', date('Y-m-d H:i:s') . " - Response: " . print_r($y, true) . "\n", FILE_APPEND);
    
    return $y;
}
?>
