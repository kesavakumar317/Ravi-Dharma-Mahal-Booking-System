<?php
session_start();
include "db.php";

/* user must be logged in */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];
$user_q = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $uid");
$user = mysqli_fetch_assoc($user_q);
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | Grand Mahal</title>
<!-- FONTS & ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- MAIN CSS -->
<link rel="stylesheet" href="style.css">

<style>
.profile-card {
    background: #fff;
    max-width: 600px;
    margin: 50px auto;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,.1);
    text-align: center;
}
.profile-icon {
    width: 100px;
    height: 100px;
    background: #f1e8ff;
    color: #7b2cbf;
    border-radius: 50%;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    box-shadow: 0 10px 20px rgba(123,44,191,.15);
}
.profile-card h2 {
    margin-bottom: 6px;
    color: #1f2933;
}
.profile-card .role {
    color: #5a189a;
    font-weight: 700;
    font-size: 14px;
    background: #f1e8ff;
    padding: 4px 12px;
    border-radius: 999px;
    display: inline-block;
    margin-bottom: 30px;
}
.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 14px 0;
    border-bottom: 1px solid #f1f5f9;
}
.detail-row:last-child { border-bottom: none; }
.label { font-weight: 600; color: #64748b; }
.value { font-weight: 700; color: #1f2933; }
.edit-btn {
    display: inline-block;
    background: #7b2cbf;
    color: white;
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 700;
    margin-top: 24px;
    transition: .3s;
}
.edit-btn:hover {
    background: #5a189a;
    transform: translateY(-2px);
}
</style>
</head>

<body>

<?php include "header.php"; ?>

<div class="profile-card">
    <div class="profile-icon">
        <i class="fa fa-user"></i>
    </div>
    
    <h2><?php echo htmlspecialchars($user['name']); ?></h2>
    <span class="role" data-i18n="profile_member">Member</span>

    <div class="detail-row">
        <span class="label" data-i18n="profile_email">Email</span>
        <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
    </div>

    <div class="detail-row">
        <span class="label" data-i18n="profile_phone">Phone</span>
        <span class="value"><?php echo htmlspecialchars($user['phone']); ?></span>
    </div>

    <div class="detail-row">
        <span class="label" data-i18n="nav_my_bookings">My Bookings</span>
        <a href="my_bookings.php" style="color:#7b2cbf;font-weight:700">View History</a>
    </div>

    <!-- Optional: Add Edit Profile functionality later -->
</div>

<?php include "footer.php"; ?>

<script src="assets/js/i18n.js"></script>
</body>
</html>
