<?php
session_start();

include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php");
    exit;
}

/* Approve / Reject */
require_once 'sms.php';
require_once 'mailer.php'; 

if(isset($_GET['approve'])){
    $bid = intval($_GET['approve']);
    $b_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT phone, email, event_date, customer_name FROM bookings WHERE booking_id=$bid"));
    
    mysqli_query($conn,"UPDATE bookings SET status='confirmed' WHERE booking_id=$bid");
    
    if($b_row){
        // SMS
        if(!empty($b_row['phone'])) {
            sendSMS($b_row['phone'], "Booking Confirmed! Your event on " . $b_row['event_date'] . " at Ravi Dharma Mahal is CONFIRMED. Thank you!");
        }
        // Email
        if(!empty($b_row['email'])) {
            $subject = "Booking Confirmed! - Ravi Dharma Mahal";
            $body = "<h3>Booking Confirmed</h3><p>Dear " . $b_row['customer_name'] . ",</p><p>We are happy to inform you that your booking for <b>" . $b_row['event_date'] . "</b> has been <b>CONFIRMED</b>.</p><p>Thank you for choosing us.</p>";
            sendBookingEmail($b_row['email'], $subject, $body);
        }
    }
    
    header("Location: admin_bookings.php");
    exit;
}
if(isset($_GET['reject'])){
    $bid = intval($_GET['reject']);
    $b_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT phone, email, event_date, customer_name FROM bookings WHERE booking_id=$bid"));
    
    mysqli_query($conn,"UPDATE bookings SET status='rejected' WHERE booking_id=$bid");
    
    if($b_row){
        // SMS
        if(!empty($b_row['phone'])) {
            sendSMS($b_row['phone'], "Booking Update: Sorry, your booking request for " . $b_row['event_date'] . " at Ravi Dharma Mahal was DECLINED.");
        }
        // Email
        if(!empty($b_row['email'])) {
            $subject = "Booking Update - Ravi Dharma Mahal";
            $body = "<h3>Booking Status Update</h3><p>Dear " . $b_row['customer_name'] . ",</p><p>We regret to inform you that your booking request for <b>" . $b_row['event_date'] . "</b> has been <b>DECLINED</b> due to unavailability or other reasons.</p><p>Please contact us for more details.</p>";
            sendBookingEmail($b_row['email'], $subject, $body);
        }
    }
    
    header("Location: admin_bookings.php");
    exit;
}

/* Fetch bookings */
$result = mysqli_query($conn,"
SELECT *
FROM bookings
ORDER BY booking_id DESC
");

// Create addons table if not exists (keeps admin page stable)
mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS booking_addons (
        booking_id INT NOT NULL PRIMARY KEY,
        catering TINYINT(1) NOT NULL DEFAULT 0,
        decoration TINYINT(1) NOT NULL DEFAULT 0,
        speaker TINYINT(1) NOT NULL DEFAULT 0,
        lighting TINYINT(1) NOT NULL DEFAULT 0,
        photography TINYINT(1) NOT NULL DEFAULT 0,
        notes VARCHAR(500) NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )
");
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Bookings | Admin</title>
</head>

<body>

<?php include "admin_navbar.php"; ?>

<style>
/* Responsive Table to Cards */
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr { 
        display: block; 
    }
    thead tr { 
        position: absolute;
        top: -9999px;
        left: -9999px;
    }
    tr { 
        border: 1px solid #f1f5f9;
        margin-bottom: 20px;
        border-radius: 16px;
        padding: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }
    td { 
        border: none;
        position: relative;
        padding-left: 50% !important;
        text-align: left !important;
    }
    td:before { 
        position: absolute;
        top: 16px;
        left: 16px;
        width: 45%; 
        padding-right: 10px; 
        white-space: nowrap;
        font-weight: 700;
        color: #7b2cbf;
        font-size: 12px;
        text-transform: uppercase;
    }
    td:nth-of-type(1):before { content: "Customer"; }
    td:nth-of-type(2):before { content: "Addons"; }
    td:nth-of-type(3):before { content: "Event"; }
    td:nth-of-type(4):before { content: "Status"; }
    td:nth-of-type(5):before { content: "Action"; }
    
    td:nth-of-type(2) .addons-box { max-width: 100% !important; }
}
</style>

<div style="max-width:1200px;margin:30px auto;padding:20px;">
    <h2 style="margin-bottom:20px;color:#1f2933" data-i18n="admin_bookings_title">Manage Bookings</h2>

    <div style="background:white;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,.08); padding: 10px;">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
        <tr style="background:#f1e8ff;text-align:left;">
            <th style="padding:16px;">Customer</th>
            <th style="padding:16px;">Details</th>
            <th style="padding:16px;">Event</th>
            <th style="padding:16px;">Status</th>
            <th style="padding:16px;text-align:right">Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row=mysqli_fetch_assoc($result)){ ?>
        <tr style="border-bottom:1px solid #f1f5f9;">
            <td style="padding:16px;">
                <div style="font-weight:700;color:#1f2933"><?php echo htmlspecialchars($row['customer_name']); ?></div>
                <div style="font-size:13px;color:#64748b"><?php echo htmlspecialchars($row['phone']); ?></div>
                <div style="font-size:12px;color:#94a3b8"><?php echo htmlspecialchars($row['village'] ?? ''); ?></div>
            </td>
            <td style="padding:16px;">
                 <div class="addons-box" style="font-size:13px;color:#475569;max-width:200px">
                <?php
                    $bid = (int)$row['booking_id'];
                    $a = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM booking_addons WHERE booking_id=$bid"));
                    if($a){
                        $s=[];
                        if($a['catering']) $s[]="Catering";
                        if($a['decoration']) $s[]="Decor";
                        if($a['speaker'] || $a['photography']) $s[]="Media";
                        echo implode(", ", $s);
                        if(!empty($a['notes'])) echo "<div style='margin-top:4px;font-size:11px;color:#334155;background:#f1f5f9;padding:4px;border-radius:4px'>" . htmlspecialchars($a['notes']) . "</div>";
                    } else { echo "No Addons"; }
                    if(!empty($row['advance_amount']) && $row['advance_amount'] > 0) {
                        echo "<div style='margin-top:6px;font-size:12px;color:#047857;background:#d1fae5;padding:4px 8px;border-radius:6px;display:inline-block;font-weight:700'><i class='fa fa-check-circle'></i> PAID: ₹" . number_format($row['advance_amount']) . "</div>";
                    }
                ?>
                </div>
            </td>
            <td style="padding:16px;">
                <div style="font-weight:600;color:#5a189a"><?php echo htmlspecialchars($row['event_type']); ?></div>
                <div style="font-size:13px;color:#64748b"><?php echo htmlspecialchars($row['event_date']); ?></div>
            </td>
            <td style="padding:16px;">
                <?php 
                    $st = !empty($row['status']) ? strtolower($row['status']) : 'pending';
                    $bg = '';
                    if($st=='confirmed') $bg = 'background:#dcfce7;color:#166534';
                    else if($st=='rejected') $bg = 'background:#fee2e2;color:#991b1b';
                    else $bg = 'background:#fef3c7;color:#92400e;border:1px solid #fcd34d'; 
                ?>
                <span style="padding:6px 14px;border-radius:999px;font-size:12px;font-weight:700;text-transform:uppercase;display:inline-block;<?php echo $bg; ?>">
                    <?php echo ucfirst($st); ?>
                </span>
            </td>
            <td style="padding:16px;text-align:right">
                <?php 
                $status_check = !empty($row['status']) ? strtolower($row['status']) : 'pending';
                if($status_check == 'pending'){ 
                ?>
                    <a href="?approve=<?php echo $row['booking_id']; ?>" style="display:inline-block;border:none;background:#22c55e;color:white;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:12px;font-weight:700;margin-right:6px;transition:.2s;">Confirm</a>
                    <a href="?reject=<?php echo $row['booking_id']; ?>" style="display:inline-block;border:none;background:#ef4444;color:white;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:12px;font-weight:700;transition:.2s;">Reject</a>
                <?php } else { ?>
                    <a href="invoice.php?bid=<?php echo $row['booking_id']; ?>" target="_blank" style="color:#7b2cbf;font-size:12px;font-weight:700;text-decoration:none">View Invoice</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
