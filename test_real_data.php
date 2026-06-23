<?php
include "db.php";

$date_to_test = '2026-03-07'; // From the debug output earlier

$q = "SELECT * FROM bookings WHERE event_date='$date_to_test' AND status IN ('confirmed', 'pending')";
$chk = mysqli_query($conn, $q);

echo "Testing Date: $date_to_test\n";
echo "Rows Found: " . mysqli_num_rows($chk) . "\n";
while($row = mysqli_fetch_assoc($chk)) {
    echo "Found Booking: ID=" . $row['booking_id'] . " Status=" . $row['status'] . "\n";
}

if(mysqli_num_rows($chk) == 0) {
    echo "ISSUE REPRODUCED: Date is confirmed but query returned 0 rows.\n";
} else {
    echo "Cannot Reproduced: Query correctly found the booking.\n";
}
?>
