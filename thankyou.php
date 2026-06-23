<?php
session_start();
include "db.php";

/* Update status to pending ONLY IF it's not already confirmed (paid) */
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    mysqli_query(
        $conn,
        "UPDATE bookings 
         SET status='pending' 
         WHERE user_id=$uid AND status != 'confirmed'
         ORDER BY booking_id DESC 
         LIMIT 1"
    );
}

// Create addons table if not exists (simple self-contained setup)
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

$saveMsg = "";
$latestBookingId = null;
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT booking_id FROM bookings WHERE user_id=$uid ORDER BY booking_id DESC LIMIT 1"));
    $latestBookingId = $row ? (int)$row['booking_id'] : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_addons']) && $latestBookingId) {
    $catering = isset($_POST['catering']) ? 1 : 0;
    $decoration = isset($_POST['decoration']) ? 1 : 0;
    $speaker = isset($_POST['speaker']) ? 1 : 0;
    $lighting = isset($_POST['lighting']) ? 1 : 0;
    $photography = isset($_POST['photography']) ? 1 : 0;
    $notes = mysqli_real_escape_string($conn, trim($_POST['notes'] ?? ""));

    mysqli_query($conn, "
        INSERT INTO booking_addons (booking_id, catering, decoration, speaker, lighting, photography, notes)
        VALUES ($latestBookingId, $catering, $decoration, $speaker, $lighting, $photography, " . ($notes !== "" ? "'$notes'" : "NULL") . ")
        ON DUPLICATE KEY UPDATE
            catering=VALUES(catering),
            decoration=VALUES(decoration),
            speaker=VALUES(speaker),
            lighting=VALUES(lighting),
            photography=VALUES(photography),
            notes=VALUES(notes)
    ");

    $saveMsg = "saved";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Successful | Ravi Dharma Mahal</title>

<style>
*{box-sizing:border-box;font-family:Segoe UI,system-ui}
body{
    margin:0;
    min-height:100vh;
    display:grid;
    place-items:center;
    background:linear-gradient(135deg,#7b2cbf,#5a189a);
    color:#1f2933;
    padding:24px 0;
}

/* CARD */
.card{
    background:white;
    width:min(520px,92%);
    padding:32px;
    border-radius:22px;
    box-shadow:0 25px 45px rgba(0,0,0,.25);
    text-align:center;
}

/* ICON */
.icon{
    width:90px;
    height:90px;
    border-radius:50%;
    background:#dcfce7;
    color:#16a34a;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
    margin:0 auto 16px;
}

/* TEXT */
h2{
    margin:10px 0;
    font-size:26px;
    color:#1f2933;
}
p{
    font-size:16px;
    color:#4b5563;
    line-height:1.6;
}

/* BUTTONS */
.actions{
    margin-top:24px;
    display:flex;
    gap:14px;
    justify-content:center;
    flex-wrap:wrap;
}
.btn{
    padding:14px 26px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
    font-size:15px;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
}
.primary{
    background:#7b2cbf;
    color:white;
}
.primary:hover{background:#5a189a}
.primary:hover{
    transform: translateY(-2px);
    box-shadow:0 14px 28px rgba(123,44,191,.25);
}
.secondary{
    background:#f1e8ff;
    color:#5a189a;
}
.secondary:hover{background:#e9d5ff}
.secondary:hover{
    transform: translateY(-2px);
    box-shadow:0 12px 22px rgba(90,24,154,.18);
}

/* NOTE */
.note{
    margin-top:18px;
    font-size:14px;
    color:#6b7280;
}

/* ADDONS */
.addons{
    margin-top:18px;
    text-align:left;
    border-top:1px solid #eee;
    padding-top:18px;
}
.addons h3{
    margin:0 0 8px;
    color:#1f2933;
    font-size:18px;
}
.addons p{
    margin:0 0 12px;
    font-size:14px;
}
.grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:10px;
}
.chk{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px;
    border:1px solid #eee;
    border-radius:14px;
    background:#fafafa;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
}
.chk:hover{
    background:#ffffff;
    transform: translateY(-2px);
    box-shadow:0 12px 22px rgba(0,0,0,.08);
}
.chk input{width:18px;height:18px}
textarea{
    width:100%;
    margin-top:12px;
    padding:12px;
    border:1px solid #e5e7eb;
    border-radius:14px;
    min-height:90px;
    resize:vertical;
}
textarea:focus{
    outline:none;
    border-color:#7b2cbf;
    box-shadow:0 0 0 4px rgba(123,44,191,.18);
}
.save-row{
    margin-top:12px;
    display:flex;
    justify-content:flex-end;
}
.btn2{
    padding:12px 18px;
    border-radius:14px;
    border:0;
    background:#0f172a;
    color:white;
    font-weight:800;
    cursor:pointer;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
}
.btn2:hover{background:#111c33}
.btn2:hover{
    transform: translateY(-2px);
    box-shadow:0 14px 28px rgba(0,0,0,.18);
}
.toast{
    margin-top:12px;
    padding:10px 12px;
    border-radius:14px;
    background:#dcfce7;
    color:#166534;
    font-size:14px;
    font-weight:700;
}
@media(max-width:520px){
    .grid{grid-template-columns:1fr}
}
</style>
</head>

<body>

<div class="card">

    <div class="icon">✓</div>

    <h2 data-i18n="ty_title">Booking Successful</h2>
    <p data-i18n="ty_sub">
        Your booking request has been submitted successfully.<br>
        Admin will review and confirm your booking shortly.
    </p>

    <div class="actions">
        <a href="invoice.php" class="btn primary" data-i18n="ty_invoice">Download Invoice</a>
        <a href="index.php" class="btn secondary" data-i18n="ty_home">Go to Home</a>
    </div>

    <div class="note">
        <span data-i18n="ty_note">You will receive confirmation once the booking is approved.</span>
    </div>

</div>

<script src="assets/js/i18n.js"></script>
</body>
</html>
