<?php
session_start();
include "admin_navbar.php";
include "db.php";

/* simple admin check */
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php");
    exit;
}

$totalBookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM bookings"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM bookings WHERE status='pending'"))['total'];
$confirmed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM bookings WHERE status='confirmed'"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard</title>

<style>
*{box-sizing:border-box;font-family:Segoe UI}
body{margin:0;background:#f8fafc}
.wrap{padding:24px;max-width:1100px;margin:auto}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px}
.card{
    background:#fff;padding:30px;border-radius:24px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
    text-align:center;
    transition: all .3s ease;
    border: 1px solid rgba(0,0,0,0.03);
}
.card:hover{
    transform: translateY(-5px);
    box-shadow:0 20px 45px rgba(123,44,191,.1);
    border-color: rgba(123,44,191,0.2);
}
.card h2{margin:0;color:#7b2cbf;font-size:42px;font-weight:800;}
.card p{margin:10px 0 0; color:#64748b; font-weight:600; font-size:15px; text-transform:uppercase; letter-spacing:1px;}

a.btn{
    display:inline-block;margin-top:30px;padding:16px 32px;
    background:linear-gradient(135deg, var(--purple), var(--purple-dark));
    color:#fff;text-decoration:none;
    border-radius:14px;font-weight:700;
    transition: all .3s ease;
}
a.btn:hover{
    transform: translateY(-3px);
    box-shadow:0 14px 28px rgba(123,44,191,.25);
}

@media(max-width: 768px) {
    .wrap { padding: 20px; }
    .grid { grid-template-columns: 1fr; }
    .card h2 { font-size: 32px; }
    a.btn { width: 100%; text-align: center; }
}
</style>
</head>

<body>

<div class="wrap">
    <div class="grid">
        <div class="card">
            <h2><?php echo $totalBookings; ?></h2>
            <p data-i18n="admin_total_bookings">Total Bookings</p>
        </div>
        <div class="card">
            <h2><?php echo $pending; ?></h2>
            <p data-i18n="admin_pending_requests">Pending Requests</p>
        </div>
        <div class="card">
            <h2><?php echo $confirmed; ?></h2>
            <p data-i18n="admin_confirmed_bookings">Confirmed Bookings</p>
        </div>
    </div>

    <a class="btn" href="admin_bookings.php" data-i18n="admin_manage_bookings">Manage Bookings</a>
</div>

<?php include "footer.php"; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
