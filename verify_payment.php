<?php
include "db.php";
session_start();

if(!isset($_POST['razorpay_payment_id']) || !isset($_POST['booking_id'])){
    // Fallback if accessed directly (should not happen in normal flow)
    echo "Invalid Request";
    exit;
}

$payment_id = $_POST['razorpay_payment_id'];
$booking_id = intval($_POST['booking_id']);
$amount = floatval($_POST['amount']); // Amount paid in INR

// Update Database
// Mark as paid (update advance_amount) but keep status as 'pending' for admin review
$query = "UPDATE bookings SET status='pending', advance_amount=? WHERE booking_id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("di", $amount, $booking_id);

if($stmt->execute()){
    // Fetch user details for notification
    $res = mysqli_query($conn, "SELECT u.name, u.phone, u.email, b.event_date FROM bookings b JOIN users u ON b.user_id=u.user_id WHERE b.booking_id=$booking_id");
    $user = mysqli_fetch_assoc($res);
    
    // SEND NOTIFICATIONS
    include "sms.php";
    include "mailer.php";
    
    // 1. SMS to Customer
    $msg_cust = "Payment Received! Your booking request for " . $user['event_date'] . " is under review. Ref: " . $payment_id . " - Ravi Dharma Mahal";
    sendSMS($user['phone'], $msg_cust);
    
    // 2. Email to Customer
    $subject = "Payment Received & Booking Update - #$booking_id";
    $body = "<h3>Payment Received!</h3><p>Dear {$user['name']},<br>Thank you for your payment of Rs. $amount.</p><p><b>Event Date:</b> {$user['event_date']}<br><b>Payment ID:</b> $payment_id</p><p>Your booking request is now <b>UNDER REVIEW</b>. We will confirm it shortly.</p>";
    sendBookingEmail($user['email'], $subject, $body);

    // Redirect
    $_SESSION['last_booking_id'] = $booking_id;
    header("Location: thankyou.php?bid=$booking_id&pid=$payment_id");
} else {
    echo "Error updating database: " . $conn->error;
}
?>
