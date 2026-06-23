<?php
session_start();
include "db.php";

$uid = $_SESSION['user_id'] ?? null;
if(!$uid){
    header("Location: login.php");
    exit;
}

$booking = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT * FROM bookings WHERE user_id=".$uid." ORDER BY booking_id DESC LIMIT 1"
));

// Calculate Total
$hall_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price_per_day FROM halls WHERE hall_id=" . ($booking['hall_id'] ?? 1)));
$hall_price = $hall_row['price_per_day'] ?? 150000;
$addon_price = 0;
$bid = $booking['booking_id'];

include "menu_data.php";

$addons = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM booking_addons WHERE booking_id=$bid"));
if($addons){
    if($addons['speaker']) $addon_price += 5000;
    if($addons['decoration']) $addon_price += 10000;
    if($addons['lighting']) $addon_price += 7000;
    
    // Catering calculation: (Sum of selected menu item prices) * Plates
    if ($addons['catering'] && preg_match('/Catering: (\d+) plates/', $addons['notes'], $m)) {
        $plates = intval($m[1]);
        $menu_items = json_decode($addons['menu_selection'], true);
        $total_per_plate = 0;
        
        if (is_array($menu_items)) {
            // Find price for each selected item in the central menu_data.php
            foreach ($menu_items as $selected_name) {
                foreach ($menu as $category => $items) {
                    foreach ($items as $item) {
                        if ($item['name'] === $selected_name) {
                            $total_per_plate += $item['price'];
                            break 2;
                        }
                    }
                }
            }
        }
        $addon_price += ($total_per_plate * $plates);
    }
}

$grand_total = $hall_price + $addon_price;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment | Ravi Dharma Mahal</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{box-sizing:border-box;font-family:Segoe UI,system-ui}
body{
    margin:0;
    background:#f8fafc;
    color:#1f2933;
}

/* HEADER */
.topbar{
    background:linear-gradient(135deg,#7b2cbf,#5a189a);
    color:#fff;
    padding:16px 22px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    position:sticky;
    top:0;
    z-index:20;
}
.brand{font-weight:900;letter-spacing:.6px}
.nav{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.nav a{color:#fff;text-decoration:none;font-weight:700;opacity:.95}
.nav a:hover{opacity:1;text-decoration:underline}
.lang{
    display:flex;
    background:rgba(255,255,255,.14);
    border:1px solid rgba(255,255,255,.22);
    border-radius:999px;
    padding:4px;
}
.lang button{
    border:0;background:transparent;color:#fff;
    padding:8px 10px;border-radius:999px;
    font-weight:900;cursor:pointer;font-size:12px;
}
.lang button[aria-pressed="true"]{background:rgba(255,255,255,.22)}
.page-title{
    text-align:center;
    padding:18px 18px 0;
}
.page-title h1{margin:0;font-size:26px}

/* CONTAINER */
.container{
    max-width:900px;
    margin:auto;
    padding:30px 20px;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,.1);
    padding:28px;
    border:1px solid rgba(15,23,42,.06);
    transition: transform .18s ease, box-shadow .18s ease;
}
.card:hover{
    transform: translateY(-3px);
    box-shadow:0 22px 45px rgba(0,0,0,.12);
}

/* SUMMARY */
.summary{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:24px;
}
.box{
    background:#f1e8ff;
    padding:18px;
    border-radius:14px;
    text-align:center;
}
.box h4{
    margin:0 0 6px;
    color:#5a189a;
}
.box span{
    font-size:18px;
    font-weight:600;
}

/* PAY BUTTON */
.pay{
    margin-top:30px;
    text-align:center;
}
.btn{
    display:inline-block;
    padding:16px 36px;
    background:#7b2cbf;
    color:white;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
    font-size:18px;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
}
.btn:hover{
    background:#5a189a;
}
.btn:hover{
    transform: translateY(-2px);
    box-shadow:0 14px 28px rgba(123,44,191,.25);
}

/* NOTE */
.note{
    margin-top:20px;
    text-align:center;
    color:#6b7280;
    font-size:14px;
}

/* DUMMY PAYMENT OVERLAY */
.payment-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(12, 10, 20, 0.9);
    color: #fff;
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}
.spinner {
    width: 70px;
    height: 70px;
    border: 6px solid rgba(255, 255, 255, 0.1);
    border-top: 6px solid #7b2cbf;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 25px;
    box-shadow: 0 0 20px rgba(123, 44, 191, 0.3);
}
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
.overlay-content { text-align: center; }
.overlay-content h2 { font-size: 28px; margin-bottom: 10px; font-weight: 800; color: #fff; }
.overlay-content p { color: #cbd5f5; font-size: 16px; opacity: 0.8; }

/* PAYMENT OPTIONS */
.pay-options {
    display: flex;
    gap: 16px;
    margin-bottom: 24px;
}
.pay-opt {
    flex: 1;
    background: #fff;
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    cursor: pointer;
    transition: 0.2s;
    text-align: left;
    position: relative;
}
.pay-opt:hover { border-color: #7b2cbf; background: #fdfaff; }
.pay-opt.active { 
    border-color: #7b2cbf; 
    background: #f5edff; 
    box-shadow: 0 4px 15px rgba(123, 44, 191, 0.1); 
}
.pay-opt.active::after {
    content: "\f058";
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    position: absolute;
    top: 12px;
    right: 12px;
    color: #7b2cbf;
    font-size: 20px;
}
.opt-title { font-weight: 800; font-size: 16px; color: #1f2933; margin-bottom: 4px; }
.opt-amount { font-weight: 700; font-size: 20px; color: #7b2cbf; }
.opt-desc { font-size: 12px; color: #64748b; margin-top: 4px; }
</style>
</head>

<body>

<div class="topbar">
  <div class="brand" data-i18n="brand">RAVI DHARMA MAHAL</div>
  <div style="display:flex;align-items:center;gap:12px">
    <div class="nav">
      <a href="index.php" data-i18n="nav_home">Home</a>
      <a href="hall.php" data-i18n="nav_hall">Hall</a>
      <a href="availability.php" data-i18n="nav_availability">Availability</a>
      <a href="my_bookings.php" data-i18n="nav_my_bookings">My Bookings</a>
    </div>
    <div class="lang" aria-label="Language">
      <button type="button" data-lang-btn data-lang="en" aria-pressed="true">EN</button>
      <button type="button" data-lang-btn data-lang="ta" aria-pressed="false">TA</button>
    </div>
  </div>
</div>

<div class="page-title">
  <h1 data-i18n="pay_title">Payment Summary</h1>
</div>

<div class="container">
    <div class="card">

        <div class="summary">
            <div class="box">
                <h4 data-i18n="pay_event_type">Event Type</h4>
                <span><?php echo $booking['event_type']; ?></span>
            </div>

            <div class="box">
                <h4 data-i18n="pay_event_date">Event Date</h4>
                <span><?php echo $booking['event_date']; ?></span>
            </div>
        </div>

        <h3 style="margin-bottom:15px; font-size:18px">Choose Payment Plan</h3>
        <div class="pay-options">
            <div class="pay-opt" onclick="setPaymentType('advance')" id="opt-advance">
                <div class="opt-title">Pay Advance</div>
                <div class="opt-amount">₹ <?php echo number_format($grand_total / 2); ?></div>
                <div class="opt-desc">Secure your slot today. Pay balance later.</div>
            </div>
            <div class="pay-opt active" onclick="setPaymentType('full')" id="opt-full">
                <div class="opt-title">Full Payment</div>
                <div class="opt-amount">₹ <?php echo number_format($grand_total); ?></div>
                <div class="opt-desc">Pay everything now for a hassle-free event.</div>
            </div>
        </div>

        <!-- RAZORPAY INTEGRATION -->
        <div class="pay">
            <button id="rzp-button1" class="btn">Confirm & Pay Securely</button>
        </div>

        <div class="note">
            <span data-i18n="pay_note">* Secure payment trial. No real money will be debited.</span>
        </div>

    </div>
</div>

<!-- Dummy Overlay -->
<div id="payment-overlay" class="payment-overlay">
    <div class="overlay-content">
        <div class="spinner"></div>
        <h2 id="status-text">Processing Payment...</h2>
        <p>Connecting to secure payment gateway</p>
    </div>
</div>

<!-- Razorpay Script (Disabled for Dummy Mode) -->
<!-- <script src="https://checkout.razorpay.com/v1/checkout.js"></script> -->
<script>
let selectedAmount = <?php echo $grand_total; ?>;

function setPaymentType(type) {
    const full = <?php echo $grand_total; ?>;
    const adv = full / 2;
    
    document.querySelectorAll('.pay-opt').forEach(el => el.classList.remove('active'));
    
    if(type === 'advance') {
        selectedAmount = adv;
        document.getElementById('opt-advance').classList.add('active');
    } else {
        selectedAmount = full;
        document.getElementById('opt-full').classList.add('active');
    }
}

document.getElementById('rzp-button1').onclick = function(e){
    e.preventDefault();
    
    // Show Overlay
    const overlay = document.getElementById('payment-overlay');
    const statusText = document.getElementById('status-text');
    overlay.style.display = 'flex';
    
    // Step 1: Initializing
    setTimeout(() => {
        statusText.innerText = "Verifying Transaction...";
    }, 800);

    // Step 2: Processing
    setTimeout(() => {
        statusText.innerText = "Authorizing Payment...";
    }, 1600);

    // Step 3: Success & Redirect
    setTimeout(() => {
        statusText.innerText = "Payment Successful!";
        statusText.style.color = "#4ade80"; // Bright Green
        
        // Post to verify_payment.php
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'verify_payment.php';
        
        var inputPid = document.createElement('input');
        inputPid.type = 'hidden';
        inputPid.name = 'razorpay_payment_id';
        inputPid.value = 'pay_dummy_' + Math.random().toString(36).substr(2, 9);
        form.appendChild(inputPid);
        
        var inputBid = document.createElement('input');
        inputBid.type = 'hidden';
        inputBid.name = 'booking_id';
        inputBid.value = '<?php echo $bid; ?>';
        form.appendChild(inputBid);

        var inputAmt = document.createElement('input');
        inputAmt.type = 'hidden';
        inputAmt.name = 'amount';
        inputAmt.value = selectedAmount;
        form.appendChild(inputAmt);

        document.body.appendChild(form);
        form.submit();
    }, 3000); // 3 seconds total for convincing effect
}
</script>

<script src="assets/js/i18n.js"></script>
</body>
</html>
