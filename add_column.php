<?php
include "db.php";
$q = "ALTER TABLE booking_addons ADD COLUMN menu_selection TEXT NULL";
if(mysqli_query($conn, $q)) {
    echo "Column 'menu_selection' added successfully.";
} else {
    echo "Error or Column might already exist: " . mysqli_error($conn);
}
?>
