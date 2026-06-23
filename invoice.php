<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 1. Check if Admin is viewing via "bid"
if(isset($_GET['bid']) && isset($_SESSION['role']) && $_SESSION['role']=='admin'){
    $bid = intval($_GET['bid']);
    $query_where = "b.booking_id = $bid";
} else {
    // 2. Normal User viewing their own latest booking
    $uid = $_SESSION['user_id'];
    $query_where = "b.user_id = $uid ORDER BY booking_id DESC LIMIT 1";
}

// Get Booking Details
$q = "SELECT b.*, u.name as user_name, u.email, h.hall_name, h.price_per_day 
      FROM bookings b 
      JOIN users u ON b.user_id = u.user_id 
      JOIN halls h ON b.hall_id = h.hall_id 
      WHERE $query_where";
$res = mysqli_query($conn, $q);

if (mysqli_num_rows($res) == 0) {
    echo "No booking found.";
    exit;
}

$booking = mysqli_fetch_assoc($res);
$booking_id = $booking['booking_id'];

// Get Addons
$q_addons = "SELECT * FROM booking_addons WHERE booking_id = $booking_id";
$res_addons = mysqli_query($conn, $q_addons);
$addons = mysqli_fetch_assoc($res_addons);

// Calculate Costs
$hall_price = $booking['price_per_day'];
$total = $hall_price;
$items = [];

$items[] = ['name' => "Hall Booking - " . $booking['hall_name'], 'price' => $hall_price];

include "menu_data.php";

if ($addons) {
    if ($addons['speaker']) {
        $items[] = ['name' => "Sound System (Speaker)", 'price' => 5000];
        $total += 5000;
    }
    if ($addons['decoration']) {
        $items[] = ['name' => "Stage Decoration", 'price' => 10000];
        $total += 10000;
    }
    if ($addons['lighting']) {
        $items[] = ['name' => "DJ & Lighting", 'price' => 7000];
        $total += 7000;
    }
    
    // Catering logic: List each item separately with its price
    if ($addons['catering'] && preg_match('/Catering: (\d+) plates/', $addons['notes'] ?? '', $matches)) {
        $plates = (int)$matches[1];
        $menu_items = json_decode($addons['menu_selection'] ?? '[]', true);
        $cat_subtotal = 0;
        
        $items[] = ['name' => "<b>Catering Service ($plates Plates)</b>", 'price' => 0];
        
        if (is_array($menu_items)) {
            foreach ($menu_items as $selected_name) {
                foreach ($menu as $cat_name => $cat_items) {
                    foreach ($cat_items as $ci) {
                        if ($ci['name'] === $selected_name) {
                            $item_price = $ci['price'];
                            $item_total = $item_price * $plates;
                            $cat_subtotal += $item_total;
                            
                            $items[] = [
                                'name' => "<div style='margin-left:20px; color:#4b5563'> &bull; " . htmlspecialchars($selected_name) . " (@ ₹" . $item_price . "/plate)</div>",
                                'price' => $item_total
                            ];
                            break 2;
                        }
                    }
                }
            }
        }
        $total += $cat_subtotal;
    } elseif ($addons['catering']) {
         $items[] = ['name' => "Catering (Menu not selected)", 'price' => 0];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice - <?php echo $booking_id; ?></title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<style>
/* PREMIUM INVOICE DESIGN */
body {
    background: #f3f4f6;
    font-family: 'Segoe UI', system-ui, sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px 20px;
    min-height: 100vh;
}

#invoice {
    background: white;
    width: 210mm; /* A4 width */
    min-height: 297mm; /* A4 height */
    padding: 20mm;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    position: relative;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #7b2cbf;
    padding-bottom: 20px;
    margin-bottom: 30px;
}

.brand h1 {
    color: #7b2cbf;
    margin: 0;
    font-size: 28px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.brand p { margin: 5px 0 0; color: #6b7280; font-size: 14px; }

.invoice-details { text-align: right; }
.invoice-details h2 { margin: 0; color: #1f2933; font-size: 24px; }
.invoice-details p { margin: 5px 0 0; color: #6b7280; }

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 40px;
}

.info-box h3 {
    font-size: 14px;
    text-transform: uppercase;
    color: #9ca3af;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 8px;
    margin-bottom: 10px;
}
.info-box p { margin: 4px 0; color: #1f2933; font-weight: 600; font-size: 15px; }

table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
th { background: #f9fafb; padding: 12px; text-align: left; font-size: 14px; color: #6b7280; text-transform: uppercase; }
td { padding: 14px 12px; border-bottom: 1px solid #e5e7eb; color: #1f2933; font-size: 15px; }
td.price { text-align: right; font-weight: 700; color: #111827; }

.total-section {
    display: flex;
    justify-content: flex-end;
}
.total-box {
    width: 300px;
    background: #f9fafb;
    padding: 20px;
    border-radius: 8px;
}
.row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: #4b5563; }
.row.final { 
    margin-top: 15px; border-top: 2px solid #e5e7eb; padding-top: 15px;
    font-size: 20px; font-weight: 800; color: #7b2cbf; 
}

.footer {
    position: absolute;
    bottom: 20mm;
    left: 20mm;
    right: 20mm;
    text-align: center;
    color: #9ca3af;
    font-size: 13px;
    border-top: 1px solid #e5e7eb;
    padding-top: 20px;
}

.btn-container {
    margin-top: 30px;
    display: flex;
    gap: 20px;
}
.btn {
    padding: 12px 24px;
    border-radius: 50px;
    border: none;
    font-weight: 700;
    cursor: pointer;
    font-size: 16px;
    text-decoration: none;
    transition: transform 0.2s;
}
.btn-primary { background: #7b2cbf; color: white; box-shadow: 0 4px 15px rgba(123, 44, 191, 0.3); }
.btn-secondary { background: white; color: #4b5563; border: 1px solid #d1d5db; }
.btn:hover { transform: translateY(-2px); }

/* STATUS BADGE */
.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 99px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}
.badge.pending { background: #fef3c7; color: #d97706; }
.badge.confirmed { background: #dcfce7; color: #16a34a; }
.badge.rejected { background: #fee2e2; color: #dc2626; }
</style>
</head>
<body>

    <div id="invoice">
        <div class="header">
            <div class="brand">
                <h1>Ravi Dharma Mahal</h1>
                <p>Luxury Event Venue</p>
                <p>Utthapanaickanur Post, Usilampatti Taluk,<br>Madurai 625537, Usilampatti to Batlakuntu Road</p>
            </div>
            <div class="invoice-details">
                <h2>INVOICE</h2>
                <p>#INV-<?php echo str_pad($booking_id, 6, "0", STR_PAD_LEFT); ?></p>
                <p><?php echo date("d M, Y"); ?></p>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <h3>Bill To</h3>
                <p><?php echo htmlspecialchars($booking['customer_name']); ?></p>
                <p><?php echo htmlspecialchars($booking['phone']); ?></p>
                <p><?php echo htmlspecialchars($booking['village']); ?></p>
            </div>
            <div class="info-box">
                <h3>Event Details</h3>
                <p><?php echo htmlspecialchars($booking['event_type']); ?></p>
                <p><?php echo date("d F, Y", strtotime($booking['event_date'])); ?></p>
                <p style="margin-top:8px">
                    <span class="badge <?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span>
                </p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align:right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td class="price">₹ <?php echo number_format($item['price']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-box">
                <div class="row">
                    <span>Subtotal</span>
                    <span>₹ <?php echo number_format($total); ?></span>
                </div>
                
                <!-- ADVANCE -->
                <div class="row" style="color:#16a34a">
                    <span>Advance Paid</span>
                    <span>- ₹ <?php echo number_format($booking['advance_amount'] ?? 0); ?></span>
                </div>

                <div class="row final">
                    <span>Balance Due</span>
                    <span>₹ <?php echo number_format($total - ($booking['advance_amount'] ?? 0)); ?></span>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for choosing Ravi Dharma Mahal. This is a computer-generated invoice.</p>
            <p>For inquiries, contact: +91 73056 50469 | kesavanofficial3@gmail.com</p>
        </div>
    </div>

    <div class="btn-container">
        <button onclick="downloadPDF()" class="btn btn-primary"><i class="fa fa-download"></i> Download PDF</button>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>

<script>
function downloadPDF() {
    // Check if the button is already clicked to prevent multiple downloads
    const btn = document.querySelector('.btn-primary');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating...';
    
    // Slight delay to ensure UI updates
    setTimeout(() => {
        const element = document.getElementById('invoice');
        const opt = {
            margin:       0,
            filename:     'Invoice_GrandMahal_<?php echo $booking_id; ?>.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, useCORS: true },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };
        
        html2pdf().set(opt).from(element).save().then(() => {
            btn.innerHTML = originalText;
        });
    }, 100);
}
</script>

</body>
</html>
