<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$booking_id = isset($_GET['bid']) ? intval($_GET['bid']) : 0;
if(!$booking_id && isset($_SESSION['last_booking_id'])) $booking_id = $_SESSION['last_booking_id'];

if(isset($_POST['save_menu'])){
    $items = json_encode($_POST['items']);
    // Save to database (Simple text column for now to allow flexibility)
    // First ensure column exists
    mysqli_query($conn, "ALTER TABLE booking_addons ADD COLUMN IF NOT EXISTS menu_selection TEXT");
    
    $stmt = $conn->prepare("UPDATE booking_addons SET menu_selection=? WHERE booking_id=?");
    $stmt->bind_param("si", $items, $booking_id);
    $stmt->execute();
    
    header("Location: checkout.php?bid=$booking_id");
    exit;
}

// Fetch plate count from DB (stored in booking_addons table notes by book.php)
$addon_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT notes FROM booking_addons WHERE booking_id=$booking_id"));
$plates = 0;
if($addon_row && preg_match('/Catering: (\d+) plates/', $addon_row['notes'], $m)){
    $plates = intval($m[1]);
}

include "menu_data.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Menu | Ravi Dharma Mahal</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body { background: #f8fafc; padding-bottom: 100px; }
.menu-hero {
    background: linear-gradient(135deg, #ff9e00, #ff6b6b);
    color: white; padding: 40px 20px; text-align: center;
    border-radius: 0 0 30px 30px; margin-bottom: 30px;
}
.cat-title {
    font-size: 24px; font-weight: 800; color: #1f2933; margin: 30px 20px 15px;
    display: flex; align-items: center; gap: 10px;
}
.cat-title::after { content: ""; flex: 1; height: 1px; background: #e2e8f0; }

.menu-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 15px; padding: 0 20px;
}

.food-card {
    background: white; border-radius: 16px; overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.2s;
    border: 2px solid transparent; cursor: pointer; position: relative;
}
.food-card:hover { transform: translateY(-3px); }
.food-card.selected { border-color: #ff9e00; background: #fffbf2; }
.food-card.selected::after {
    content: "\f00c"; font-family: "Font Awesome 6 Free"; font-weight: 900;
    position: absolute; top: 10px; right: 10px; background: #ff9e00; color: white;
    width: 24px; height: 24px; border-radius: 50%; display: grid; place-items: center; font-size: 12px;
}

.food-img { width: 100%; height: 120px; object-fit: cover; background: #eee; }
.food-info { padding: 12px; }
.food-name { font-weight: 700; font-size: 14px; margin-bottom: 4px; color: #334155; }
.food-price { font-size: 13px; color: #ff9e00; font-weight: 600; }

.plates-badge {
    background: #fff;
    color: #1f2933;
    padding: 8px 18px;
    border-radius: 99px;
    font-weight: 800;
    font-size: 14px;
    display: inline-block;
    margin-top: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.bottom-bar {
    position: fixed; bottom: 0; left: 0; right: 0; background: white;
    padding: 15px 20px; box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
    display: flex; justify-content: space-between; align-items: center;
}
.count-badge { background: #1f2933; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
.save-btn {
    background: #1f2933; color: white; border: none; padding: 12px 30px;
    border-radius: 50px; font-weight: 700; cursor: pointer; font-size: 16px;
}
</style>
</head>
<body>

<div class="menu-hero">
    <h1>Create Your Menu</h1>
    <p>Select items for your catering service</p>
    <?php if($plates > 0): ?>
        <div class="plates-badge"><i class="fa fa-users"></i> <?php echo $plates; ?> Plates Confirmed</div>
    <?php endif; ?>
</div>

<form method="POST">

<?php foreach($menu as $category => $items): ?>
    <div class="cat-title"><i class="fa fa-utensils"></i> <?php echo $category; ?></div>
    <div class="menu-grid">
        <?php foreach($items as $i => $item): ?>
        <label class="food-card">
            <input type="checkbox" name="items[]" value="<?php echo $item['name']; ?>" data-price="<?php echo $item['price']; ?>" style="display:none" onchange="this.parentElement.classList.toggle('selected'); updateCount()">
            <!-- Loading from Local Assets -->
            <img src="assets/menu/<?php echo $item['file']; ?>" class="food-img" alt="<?php echo $item['name']; ?>" loading="lazy" onerror="this.src='https://via.placeholder.com/300x200?text=Food'">
            <div class="food-info">
                <div class="food-name"><?php echo $item['name']; ?></div>
                <div class="food-price">₹ <?php echo $item['price']; ?></div>
            </div>
        </label>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<div class="bottom-bar">
    <div>
        <div class="count-badge" id="selCount">0 items selected</div>
        <div style="font-size:18px; font-weight:900; margin-top:4px; color:#1f2933" id="totalDisplay">₹ 0 total</div>
    </div>
    <button type="submit" name="save_menu" class="save-btn">Confirm Menu <i class="fa fa-arrow-right"></i></button>
</div>

</form>

<script>
const plates = <?php echo $plates; ?>;

function updateCount(){
    let totalPerPlate = 0;
    const selected = document.querySelectorAll('input[type="checkbox"]:checked');
    
    selected.forEach(cb => {
        totalPerPlate += parseInt(cb.getAttribute('data-price'));
    });
    
    const totalGrand = totalPerPlate * plates;
    
    document.getElementById('selCount').innerText = selected.length + " items selected (₹" + totalPerPlate + "/plate)";
    document.getElementById('totalDisplay').innerText = "₹ " + totalGrand.toLocaleString() + " total";
}
</script>
</body>
</html>
