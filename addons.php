<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get Booking ID (from session or latest)
$bid = 0;
if (isset($_SESSION['last_booking_id'])) {
    $bid = $_SESSION['last_booking_id'];
} else {
    // Fallback to latest
    $uid = $_SESSION['user_id'];
    $q = mysqli_query($conn, "SELECT booking_id FROM bookings WHERE user_id=$uid ORDER BY booking_id DESC LIMIT 1");
    if ($r = mysqli_fetch_assoc($q)) {
        $bid = $r['booking_id'];
    }
}

if (!$bid) {
    header("Location: book.php");
    exit;
}

// Ensure table exists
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

if (isset($_POST['finish'])) {
    $cat = isset($_POST['cat_check']) ? 1 : 0;
    $dec = isset($_POST['dec_check']) ? 1 : 0;
    $spk = isset($_POST['spk_check']) ? 1 : 0;
    $dj  = isset($_POST['dj_check']) ? 1 : 0; // Using lighting column for DJ
    
    $notes_arr = [];
    if($cat) $notes_arr[] = "Catering: " . $_POST['cat_qty'] . " plates";
    if($dec) $notes_arr[] = "Decor Style: " . $_POST['dec_style'];
    if($spk) $notes_arr[] = "Speaker: Yes";
    if($dj)  $notes_arr[] = "DJ/Lighting: Yes";
    
    $notes = implode(", ", $notes_arr);
    
    $stmt = $conn->prepare("REPLACE INTO booking_addons (booking_id, catering, decoration, speaker, lighting, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiss", $bid, $cat, $dec, $spk, $dj, $notes);
    $stmt->execute();
    
    header("Location: checkout.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Add-ons | Grand Mahal</title>
    <link rel="stylesheet" href="style.css"> 
    <!-- Reusing style.css but adding specific overrides -->
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', system-ui; padding-bottom: 80px; }
        .header-bg { background: linear-gradient(135deg, #7b2cbf, #5a189a); color: white; padding: 20px; text-align: center; }
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        
        .addon-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 20px; 
            margin-top: -40px; 
        }
        
        .addon-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: transform 0.2s;
            border: 2px solid transparent;
            display: flex;
            flex-direction: column;
        }
        .addon-card:hover { transform: translateY(-5px); }
        .addon-card.selected { border-color: #7b2cbf; box-shadow: 0 15px 30px rgba(123, 44, 191, 0.2); }
        
        .card-img { height: 180px; width: 100%; object-fit: cover; background: #e2e8f0; }
        
        .card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
        .card-title { font-size: 18px; font-weight: 700; margin-bottom: 5px; color: #1f2933; }
        .card-price { color: #5a189a; font-weight: 600; font-size: 14px; margin-bottom: 15px; }
        
        .controls { margin-top: auto; padding-top: 15px; border-top: 1px solid #f1f5f9; }
        
        /* Custom Checkbox */
        .select-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background: #f1e8ff;
            color: #5a189a;
            text-align: center;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid #d8b4fe;
            transition: 0.2s;
        }
        input[type="checkbox"] { display: none; }
        input[type="checkbox"]:checked + .select-btn {
            background: #7b2cbf; color: white; border-color: #7b2cbf;
        }
        input[type="checkbox"]:checked + .select-btn:after { content: " (Selected)"; }
        
        .inputs-hidden { display: none; margin-top: 15px; animation: slideDown 0.3s ease; }
        .inputs-hidden.show { display: block; }
        
        @keyframes slideDown { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }
        
        input[type="number"], select {
            width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 5px;
        }

        /* Sticky Footer for Tally */
        .tally-bar {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: white; padding: 15px 25px;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
            display: flex; justify-content: space-between; align-items: center;
            z-index: 100;
        }
        .total-price { font-size: 20px; font-weight: 800; color: #1f2933; }
        .total-label { font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; }
        .finish-btn {
            background: #7b2cbf; color: white; padding: 12px 30px;
            border-radius: 99px; font-weight: 700; border: none; font-size: 16px; cursor: pointer;
            box-shadow: 0 4px 15px rgba(123, 44, 191, 0.4);
        }
        .finish-btn:hover { background: #5a189a; transform: translateY(-2px); }
    </style>
</head>
<body>

<form method="POST" id="addonForm">

    <div class="header-bg">
        <h1 data-i18n="addons_title">Select Additional Services</h1>
        <p data-i18n="addons_sub">Customize your event with our premium services</p>
    </div>

    <div class="container">
        <div class="addon-grid">
            
            <!-- SPEAKER -->
            <div class="addon-card" id="card_spk">
                <img src="assets/speaker.png" class="card-img" alt="Speaker">
                <div class="card-body">
                    <div class="card-title">Premium Sound System</div>
                    <div class="card-price">₹ 5,000 / day</div>
                    <p style="font-size:13px;color:#666">JBL Speakers with 2 Microphones and Amplifier setup.</p>
                    
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="spk_check" value="5000" onchange="toggleCard('spk')">
                            <div class="select-btn">Select Speaker</div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- DECORATION -->
            <div class="addon-card" id="card_dec">
                <img src="assets/decoration.png" class="card-img" alt="Decoration">
                <div class="card-body">
                    <div class="card-title">Stage Decoration</div>
                    <div class="card-price">Starts from ₹ 10,000</div>
                    <p style="font-size:13px;color:#666">Beautiful floral and fabric decoration for the main stage.</p>
                    
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="dec_check" value="10000" onchange="toggleCard('dec')">
                            <div class="select-btn">Add Decoration</div>
                        </label>
                        <div class="inputs-hidden" id="input_dec">
                            <label style="font-size:12px;font-weight:700">Select Style</label>
                            <select name="dec_style">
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
                    <div class="card-title">DJ & Party Lights</div>
                    <div class="card-price">₹ 7,000 / session</div>
                    <p style="font-size:13px;color:#666">Professional DJ with lighting setup for evening party.</p>
                    
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="dj_check" value="7000" onchange="toggleCard('dj')">
                            <div class="select-btn">Add DJ</div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- CATERING -->
            <div class="addon-card" id="card_cat">
                <img src="assets/par.jpg" class="card-img" alt="Catering" onerror="this.src='https://via.placeholder.com/300?text=Catering'">
                <div class="card-body">
                    <div class="card-title">Buffer Catering</div>
                    <div class="card-price">₹ 250 / plate</div>
                    <p style="font-size:13px;color:#666">Delicious veg/non-veg buffet. Min 100 plates.</p>
                    
                    <div class="controls">
                        <label>
                            <input type="checkbox" name="cat_check" value="0" onchange="toggleCard('cat')">
                            <div class="select-btn">Add Catering</div>
                        </label>
                        <div class="inputs-hidden" id="input_cat">
                            <label style="font-size:12px;font-weight:700">Number of Plates</label>
                            <input type="number" name="cat_qty" placeholder="Ex: 500" oninput="updateTally()">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- TALLY BAR -->
    <div class="tally-bar">
        <div>
            <div class="total-label">Estimated Total Add-on Cost</div>
            <div class="total-price" id="totalDisplay">₹ 0</div>
        </div>
        <button type="submit" name="finish" class="finish-btn">Confirm & Proceed <i class="fa fa-arrow-right"></i></button>
    </div>

</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
<script>
function toggleCard(id) {
    const checkbox = document.querySelector(`input[name="${id}_check"]`);
    const card = document.getElementById(`card_${id}`);
    const inputs = document.getElementById(`input_${id}`);
    
    if(checkbox.checked) {
        card.classList.add('selected');
        if(inputs) inputs.classList.add('show');
    } else {
        card.classList.remove('selected');
        if(inputs) inputs.classList.remove('show');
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
    
    // Catering
    if(document.querySelector('input[name="cat_check"]').checked) {
        const plates = document.querySelector('input[name="cat_qty"]').value || 0;
        total += (plates * 250);
    }
    
    document.getElementById('totalDisplay').innerText = "₹ " + total.toLocaleString();
}
</script>

</body>
</html>
