<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes (Assuming they are in the root based on file list)
// If they are namespaced as PHPMailer\PHPMailer, we need to require the files.
// Based on file sizes, these look like the src files moved to root.
require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

function sendBookingEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 0;                                       // Disable verbose debug output
        $mail->Debugoutput = function($str, $level) {
            file_put_contents('mail_error_log.txt', date('Y-m-d H:i:s'). " - $str\n", FILE_APPEND);
        };
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';                     // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = 'kesavanofficial3@gmail.com';            // SMTP username
        $mail->Password   = '';                  // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;       // Enable TLS encryption
        $mail->Port       = 587;                                    // TCP port to connect to

        // Recipients
        $mail->setFrom('kesavanofficial3@gmail.com', 'Ravi Dharma Mahal');
        $mail->addAddress($to);                                     // Add a recipient

        // Content
        $mail->isHTML(true);                                        // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error or handle it
        file_put_contents('mail_error_log.txt', date('Y-m-d H:i:s') . " - Error: " . $mail->ErrorInfo . "\n", FILE_APPEND);
        return false;
    }
}
?>
