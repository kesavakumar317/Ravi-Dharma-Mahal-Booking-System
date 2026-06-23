<?php
include "db.php";

echo "<h2>Bookings Dump</h2>";
$res = mysqli_query($conn, "SELECT booking_id, event_date, status, customer_name FROM bookings ORDER BY booking_id DESC LIMIT 10");
echo "<table border=1><tr><th>ID</th><th>Date</th><th>Status</th><th>Name</th></tr>";
while($row = mysqli_fetch_assoc($res)){
    echo "<tr>";
    echo "<td>{$row['booking_id']}</td>";
    echo "<td>{$row['event_date']}</td>";
    echo "<td>[{$row['status']}]</td>"; // Brackets to check for whitespace
    echo "<td>{$row['customer_name']}</td>";
    echo "</tr>";
}
echo "</table>";

if(isset($_GET['check_date'])){
    $d = $_GET['check_date'];
    echo "<h3>Check Date: $d</h3>";
    $q = "SELECT 1 FROM bookings WHERE event_date='$d' AND status IN ('confirmed', 'pending')";
    $chk = mysqli_query($conn, $q);
    echo "Query: $q <br>";
    echo "Rows: " . mysqli_num_rows($chk) . "<br>";
    if(mysqli_num_rows($chk) > 0) echo "<b>BLOCKED</b>"; else echo "<b>FREE</b>";
}
?>
<form>
    Check Date: <input type="date" name="check_date">
    <input type="submit">
</form>
