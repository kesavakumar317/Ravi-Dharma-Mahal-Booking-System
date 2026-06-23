<?php
include 'db.php';
$q = mysqli_query($conn, "DESCRIBE booking_addons");
while($r=mysqli_fetch_assoc($q)){ 
    echo $r['Field']. ' - ' . $r['Type'] . "\n"; 
}

echo "\n--- Content Dump ---\n";
$bid = 20; // Assuming the latest booking ID from previous turn was 20, but checking last one
$res = mysqli_query($conn, "SELECT * FROM booking_addons ORDER BY booking_id DESC LIMIT 1");
$row = mysqli_fetch_assoc($res);
print_r($row);
?>
