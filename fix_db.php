<?php
include 'db.php';
$query = "ALTER TABLE bookings MODIFY COLUMN status ENUM('pending','confirmed','cancelled','rejected') DEFAULT 'pending'";
if(mysqli_query($conn, $query)) {
    echo "Successfully updated status column enum.";
} else {
    echo "Error updating status column: " . mysqli_error($conn);
}
?>
