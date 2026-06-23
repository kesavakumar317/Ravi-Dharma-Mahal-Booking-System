<?php
include 'db.php';
$result = mysqli_query($conn, "DESCRIBE bookings");
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
