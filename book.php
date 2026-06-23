<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

/* Auto-fill date from calendar */
$selected_date = "";
if(isset($_GET['date'])){
    $selected_date = $_GET['date'];
}

$msg = "";

// Ensure addons table exists (just in case)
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

if(isset($_POST['book'])){
    $uid   = $_SESSION['user_id'];
    $date  = trim($_POST['event_date']); // Trim date
    $evt   = $_POST['event_type'];
    $name  = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);
    $village = trim($_POST['village']);
    $email = trim($_POST['email']);
    
    // Update sticky variable so form shows the attempted date
    $selected_date = $date;

    // Ensure email column exists
    mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN IF NOT EXISTS email VARCHAR(255) AFTER phone");

    // Addons Data
    $cat = isset($_POST['cat_check']) ? 1 : 0;
    $dec = isset($_POST['dec_check']) ? 1 : 0;
    $spk = isset($_POST['spk_check']) ? 1 : 0;
    $dj  = isset($_POST['dj_check']) ? 1 : 0;
    
    $notes_arr = [];
    if($cat) $notes_arr[] = "Catering: " . $_POST['cat_qty'] . " plates";
    if($dec) $notes_arr[] = "Decor Style: " . $_POST['dec_style'];
    if($spk) $notes_arr[] = "Speaker: Yes";
    if($dj)  $notes_arr[] = "DJ/Lighting: Yes";
    $notes = implode(", ", $notes_arr);

    /* Date availability check */
    $check_query = "SELECT booking_id FROM bookings WHERE event_date='$date' AND status IN ('confirmed', 'pending') LIMIT 1";
    $chk = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($chk) > 0){
        $msg = "Date $date is Already Booked (Confirmed/Pending). Please choose another date.";
    } else {
        // Insert Booking
        if(mysqli_query($conn,
            "INSERT INTO bookings
            (user_id, hall_id, event_date, event_type, customer_name, phone, email, village)
            VALUES
            ($uid, 1, '$date', '$evt', '$name', '$phone', '$email', '$village')"
        )){
            $booking_id = mysqli_insert_id($conn);
            $_SESSION['last_booking_id'] = $booking_id;

            // Insert Addons
            $stmt = $conn->prepare("REPLACE INTO booking_addons (booking_id, catering, decoration, speaker, lighting, notes) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiiss", $booking_id, $cat, $dec, $spk, $dj, $notes);
            $stmt->execute();

            /* NOTIFICATIONS */
            require_once 'sms.php';
            require_once 'mailer.php';

            // 1. To User (SMS + Email)
            $msg_user  = "Ravi Dharma Mahal: Your booking request for $date is RECEIVED. Status: Pending. ID: #$booking_id. Pls wait for confirmation.";
            sendSMS($phone, $msg_user);
            
            $email_subject = "Booking Request Received - #$booking_id";
            $email_body = "<h3>Dear $name,</h3><p>Your booking request for a <b>$evt</b> on <b>$date</b> has been received.</p><p><b>Booking ID:</b> #$booking_id<br><b>Status:</b> Pending Confirmation</p><p>We will contact you shortly.</p><br><p>Regards,<br>Ravi Dharma Mahal</p>";
            sendBookingEmail($email, $email_subject, $email_body);

            // 2. To Admin (SMS + Email)
            $msg_admin = "New Booking Alert! Name: $name, Date: $date. ID: #$booking_id. Login to Admin Panel to confirm.";
            sendSMS(ADMIN_PHONE, $msg_admin);
            
            // Check if Catering was selected
            if($cat) {
                 echo "<script>window.location.href='select_menu.php?bid=$booking_id';</script>";
            } else {
                 echo "<script>window.location.href='checkout.php?bid=$booking_id';</script>";
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book Hall | Ravi Dharma Mahal</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* CUSTOM STYLES FOR BOOKING PAGE */
body{background:#f8fafc;padding-bottom:100px}

.header-bg { background: linear-gradient(135deg, #7b2cbf, #5a189a); color: white; padding: 20px; text-align: center; }

.main-container{
    max-width:1100px;
    margin:30px auto;
    padding:0 20px;
    display:grid;
    grid-template-columns: 350px 1fr;
    gap:30px;
    align-items:start;
}
@media(max-width:900px){ .main-container{grid-template-columns:1fr} }

/* LEFT: FORM */
.form-card{
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
    position:sticky;
    top:30px;
}
.form-card h3{margin-top:0; color:#5a189a; border-bottom:2px solid #f1e8ff; padding-bottom:10px; margin-bottom:20px}
input,select{width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;margin-top:5px;margin-bottom:15px}
label{font-weight:600;font-size:14px;color:#334155}

/* RIGHT: ADDONS */
.addon-section h3{margin-top:0; color:#1f2933; margin-bottom:20px; font-size:24px}
.addon-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
    gap: 20px; 
}
.addon-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: transform 0.2s;
    border: 2px solid transparent;
    display: flex;
    flex-direction: column;
}
.addon-card:hover { transform: translateY(-5px); }
.addon-card.selected { border-color: #7b2cbf; box-shadow: 0 10px 25px rgba(123, 44, 191, 0.15); }
.card-img { height: 140px; width: 100%; object-fit: cover; background: #e2e8f0; }
.card-body { padding: 15px; flex: 1; display: flex; flex-direction: column; }
.card-title { font-size: 16px; font-weight: 700; margin-bottom: 4px; color: #1f2933; }
.card-price { color: #5a189a; font-weight: 600; font-size: 13px; margin-bottom: 10px; }
.desc { font-size: 12px; color: #64748b; margin-bottom: 10px; line-height: 1.4; }

.controls { margin-top: auto; padding-top: 10px; border-top: 1px solid #f1f5f9; }
.select-btn {
    display: block; width: 100%; padding: 8px; background: #f1e8ff; color: #5a189a;
    text-align: center; border-radius: 6px; font-weight: 700; cursor: pointer;
    font-size: 13px; border: 1px solid #d8b4fe; transition: 0.2s;
}
input[type="checkbox"] { display: none; }
input[type="checkbox"]:checked + .select-btn { background: #7b2cbf; color: white; border-color: #7b2cbf; }
input[type="checkbox"]:checked + .select-btn:after { content: " ✔"; }

.inputs-hidden { display: none; margin-top: 10px; animation: slideDown 0.2s ease; }
.inputs-hidden.show { display: block; }
@keyframes slideDown { from{opacity:0;transform:translateY(-5px)} to{opacity:1;transform:translateY(0)} }
input[type="number"].qty-input, select.style-select { padding: 8px; font-size: 13px; margin-bottom:0 }

/* TALLY BAR */
.tally-bar {
    position: fixed; bottom: 0; left: 0; right: 0;
    background: white; padding: 15px 25px;
    box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
    display: flex; justify-content: space-between; align-items: center;
    z-index: 100;
}
.total-price { font-size: 22px; font-weight: 800; color: #1f2933; }
.total-label { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; }
.finish-btn {
    background: #7b2cbf; color: white; padding: 12px 36px;
    border-radius: 999px; font-weight: 700; border: none; font-size: 16px; cursor: pointer;
    box-shadow: 0 4px 15px rgba(123, 44, 191, 0.4);
    display: flex; align-items: center; gap: 8px;
    transition: all 0.3s ease;
}
.finish-btn:hover { background: #5a189a; transform: translateY(-2px); }

@media(max-width: 600px) {
    .tally-bar {
        flex-direction: column;
        gap: 15px;
        padding: 15px;
        text-align: center;
    }
    .finish-btn {
        width: 100%;
        justify-content: center;
    }
    .total-price { font-size: 18px; }
    .addon-grid { grid-template-columns: 1fr; }
    .topbar { padding: 12px 15px; }
    .brand { font-size: 14px; }
}

.alert{margin:10px 0;background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;font-weight:600;font-size:14px}
</style>
</head>

<body>

<!-- HEADER -->
<div class="topbar" style="background:linear-gradient(135deg,#7b2cbf,#5a189a);color:#fff;padding:16px 22px;display:flex;align-items:center;justify-content:space-between;">
  <div class="brand" data-i18n="brand" style="font-weight:900">RAVI DHARMA MAHAL</div>
  <a href="index.php" style="color:white;text-decoration:none;font-weight:700">Home</a>
</div>

<form method="POST">

<div class="main-container">

    <!-- LEFT: DETAILS -->
    <div class="form-card">
        <h3 data-i18n="book_details">Customer Details</h3>
        
        <?php if($msg) echo "<div class='alert'>$msg</div>"; ?>

        <label data-i18n="book_full_name">Full Name</label>
        <input type="text" name="customer_name" required>

        <label data-i18n="book_phone">Phone Number</label>
        <input type="text" name="phone" required>

        <label data-i18n="book_village">Village</label>
        <input type="text" name="village" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="example@gmail.com" required>

        <label data-i18n="book_event_date">Event Date</label>
        <input type="date" name="event_date" value="<?php echo htmlspecialchars($selected_date); ?>" required>

        <label data-i18n="book_event_type">Event Type</label>
        <select name="event_type">
            <option>Marriage</option>
            <option>Kaathukutthu</option>
            <option>Vasantha Vizha</option>
            <option>Birthday</option>
            <option>Reception</option>
            <option>Corporate</option>
            <option data-i18n="book_other">Other</option>
        </select>
    </div>

    <!-- RIGHT: ADDONS -->
    <div class="addon-section">
        <h3 data-i18n="addons_title">Add-on Services</h3>
        
        <div class="addon-grid">
            <!-- SPEAKER -->
            <div class="addon-card" id="card_spk">
                <img src="assets/speaker.png" class="card-img" alt="Speaker">
                <div class="card-body">
                    <div class="card-title">Sound System</div>
                    <div class="card-price">₹ 5,000</div>
                    <p class="desc">JBL Speakers, 2 Mics, Amplifier.</p>
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="spk_check" value="5000" onchange="toggleCard('spk')">
                            <div class="select-btn">Select</div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- DECORATION -->
            <div class="addon-card" id="card_dec">
                <img src="assets/decoration.png" class="card-img" alt="Decor">
                <div class="card-body">
                    <div class="card-title">Decoration</div>
                    <div class="card-price">₹ 10,000+</div>
                    <p class="desc">Stage flower & fabric decor.</p>
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="dec_check" value="10000" onchange="toggleCard('dec')">
                            <div class="select-btn">Select</div>
                        </label>
                        <div class="inputs-hidden" id="input_dec">
                            <select name="dec_style" class="style-select">
                                <option>Traditional Flower</option>
                                <option>Modern Theme</option>
                                <option>Simple</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DJ -->
            <div class="addon-card" id="card_dj">
                <img src="assets/dj.png" class="card-img" alt="DJ">
                <div class="card-body">
                    <div class="card-title">DJ & Lights</div>
                    <div class="card-price">₹ 7,000</div>
                    <p class="desc">DJ night with party lights.</p>
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="dj_check" value="7000" onchange="toggleCard('dj')">
                            <div class="select-btn">Select</div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- CATERING -->
            <div class="addon-card" id="card_cat">
                <img src="assets/par.jpg" class="card-img" alt="Catering" onerror="this.src='https://via.placeholder.com/300?text=Catering'">
                <div class="card-body">
                    <div class="card-title">Catering</div>
                    <div class="card-price">Custom Menu Pricing</div>
                    <p class="desc">Veg/Non-veg buffet service.</p>
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="cat_check" value="1" onchange="toggleCard('cat')">
                            <div class="select-btn">Select</div>
                        </label>
                        <div class="inputs-hidden" id="input_cat">
                            <input type="number" name="cat_qty" id="cat_qty_input" class="qty-input" placeholder="Plates (e.g. 500)" oninput="updateTally()">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- TALLY BAR -->
<div class="tally-bar">
    <div>
        <div class="total-label">Estimated Addon Cost (Excluding Catering)</div>
        <div class="total-price" id="totalDisplay">₹ 0</div>
    </div>
    <button type="submit" name="book" class="finish-btn" data-i18n="book_proceed">Proceed to Payment <i class="fa fa-arrow-right"></i></button>
</div>

</form>

<script src="assets/js/i18n.js"></script>
<script>
function toggleCard(id) {
    const checkbox = document.querySelector(`input[name="${id}_check"]`);
    const card = document.getElementById(`card_${id}`);
    const inputs = document.getElementById(`input_${id}`);
    
    const qtyInput = document.getElementById('cat_qty_input');
    
    if(checkbox.checked) {
        card.classList.add('selected');
        if(inputs) inputs.classList.add('show');
        if(id === 'cat') qtyInput.required = true;
    } else {
        card.classList.remove('selected');
        if(inputs) inputs.classList.remove('show');
        if(id === 'cat') {
            qtyInput.required = false;
            qtyInput.value = '';
        }
    }
    updateTally();
}

function updateTally() {
    let total = 0;
    
    // Speaker
    if(document.querySelector('input[name="spk_check"]').checked) total += 5000;
    
    // Decor
    if(document.querySelector('input[name="dec_check"]').checked) total += 10000;
    
    // DJ
    if(document.querySelector('input[name="dj_check"]').checked) total += 7000;
    
    // Catering calculation is now deferred to the next page where they select the menu
    if(document.querySelector('input[name="cat_check"]').checked) {
        // We just record the plate count here
    }
    
    document.getElementById('totalDisplay').innerText = "₹ " + total.toLocaleString();
}
</script>
</body>
</html>
