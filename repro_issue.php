<?php
include "db.php";

// 1. Clean up potential test data
mysqli_query($conn, "DELETE FROM bookings WHERE customer_name='TestPENDING'");

// 2. Insert a purely PENDING booking
$test_date = '2026-12-31';
$res = mysqli_query($conn, "INSERT INTO bookings (event_date, status, customer_name, user_id, hall_id) VALUES ('$test_date', 'pending', 'TestPENDING', 1, 1)");
if(!$res) die("Insert failed: " . mysqli_error($conn));

// 3. Check exact value in DB
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE customer_name='TestPENDING'"));
echo "Inserted ID: " . $row['booking_id'] . "\n";
echo "Date: [" . $row['event_date'] . "]\n";
echo "Status: [" . $row['status'] . "]\n";

// 4. Run the check query
$check_sql = "SELECT * FROM bookings WHERE event_date='$test_date' AND status IN ('confirmed', 'pending')";
$chk = mysqli_query($conn, $check_sql);
echo "Check Query: $check_sql\n";
echo "Rows Found: " . mysqli_num_rows($chk) . "\n";

if(mysqli_num_rows($chk) > 0) { 
    echo "SUCCESS: Booking was correctly identified as blocked.\n"; 
} else {
    echo "FAILURE: Booking was NOT identified as blocked.\n";
}

// 5. Clean up
mysqli_query($conn, "DELETE FROM bookings WHERE customer_name='TestPENDING'");
?>
