<?php
session_start();
include "db.php";
$hid = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($hid > 0){
    $hall_query = mysqli_query($conn, "SELECT * FROM halls WHERE hall_id=$hid");
} else {
    $hall_query = mysqli_query($conn, "SELECT * FROM halls ORDER BY hall_id ASC LIMIT 1");
}

$hall = mysqli_fetch_assoc($hall_query);

// Fallback if ID invalid
if(!$hall){
    $hall = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM halls LIMIT 1"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($hall['hall_name']); ?> | Ravi Dharma Mahal</title>
    <!-- FONTS & ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        .hall-hero {
            position: relative;
            height: 60vh;
            background: url('<?php echo !empty($hall['image']) ? "uploads/".$hall['image'] : "assets/hall_interior.png"; ?>') no-repeat center center/cover;
            display: flex;
            align-items: flex-end;
            padding-bottom: 50px;
        }

        .hall-hero::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 80px;
            background: var(--bg);
            border-radius: 100% 100% 0 0;
        }
        
        .hall-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.8) 100%);
        }
        
        .hall-hero-content {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: 0 auto;
            width: 90%;
            color: #fff;
        }
        
        .hall-hero h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        
        .hall-location {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .hall-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: -50px auto 50px;
            width: 90%;
            position: relative;
            z-index: 10;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(123, 44, 191, 0.15);
        }
        
        .info-card i {
            font-size: 32px;
            margin-bottom: 15px;
            background: linear-gradient(135deg, var(--purple), var(--purple-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .info-card h4 {
            font-size: 16px;
            color: var(--muted);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .info-card strong {
            font-size: 24px;
            color: var(--dark);
            display: block;
        }
        
        .hall-desc-section {
            max-width: 1200px;
            margin: 0 auto 80px;
            width: 90%;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 50px;
            align-items: start;
        }
        
        .hall-desc h3 {
            font-size: 32px;
            margin-bottom: 20px;
            color: var(--dark);
        }
        
        .hall-desc p {
            font-size: 17px;
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
        }
        
        .hall-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .hall-gallery-grid img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 16px;
            transition: 0.3s;
            cursor: pointer;
        }
        
        .hall-gallery-grid img:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .book-cta-box {
            background: linear-gradient(135deg, #1f2933, #111);
            color: #fff;
            padding: 40px;
            border-radius: 24px;
            position: sticky;
            top: 100px;
        }
        
        .book-cta-box h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: var(--yellow);
        }
        
        .feature-list li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            color: #ddd;
        }
        
        .feature-list i {
            color: #4ade80;
        }
        
        @media(max-width: 992px) {
            .hall-hero { height: 40vh; }
            .hall-hero h1 { font-size: 36px; }
            .hall-desc-section { grid-template-columns: 1fr; gap: 40px; }
            .book-cta-box { position: static; padding: 30px; }
        }

        @media(max-width: 768px) {
            .hall-hero { padding-bottom: 30px; }
            .hall-hero h1 { font-size: 28px; }
            .hall-location { font-size: 15px; }
            .hall-info-grid { 
                grid-template-columns: repeat(2, 1fr); 
                gap: 15px; 
                margin-top: -30px; 
            }
            .info-card { padding: 20px 10px; }
            .info-card strong { font-size: 18px; }
            .info-card i { font-size: 24px; }
            .hall-desc h3 { font-size: 24px; }
            .hall-desc p { font-size: 15px; }
            .hall-gallery-grid { grid-template-columns: 1fr; }
            .hall-gallery-grid img { height: 180px; }
        }

        @media(max-width: 480px) {
            .hall-info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<?php include "header.php"; ?>

<!-- HERO -->
<section class="hall-hero">
    <div class="hall-hero-content">
        <h1><?php echo htmlspecialchars($hall['hall_name']); ?></h1>
        <div class="hall-location">
            <i class="fa fa-map-marker-alt" style="margin-right:8px; color:#ffb703;"></i>
            <?php echo htmlspecialchars($hall['location'] ?? 'Prime Location, Madurai'); ?>
        </div>
    </div>
</section>

<!-- INFO GRID -->
<div class="hall-info-grid">
    <div class="info-card">
        <i class="fa fa-users"></i>
        <h4 data-i18n="hall_capacity">Capacity</h4>
        <strong><?php echo htmlspecialchars($hall['capacity']); ?> <small style="font-size:14px;color:#888" data-i18n="hall_guests">Guests</small></strong>
    </div>
    
    <div class="info-card">
        <i class="fa fa-tag"></i>
        <h4 data-i18n="hall_price">Price / Day</h4>
        <strong>₹ <?php echo number_format($hall['price_per_day']); ?></strong>
    </div>
    
    <div class="info-card">
        <i class="fa fa-snowflake"></i>
        <h4>AC / Non-AC</h4>
        <strong style="color:#22c55e">Fully AC</strong>
    </div>

    <div class="info-card">
        <i class="fa fa-square-parking"></i>
        <h4 data-i18n="why_parking">Parking</h4>
        <strong>Available</strong>
    </div>
</div>

<!-- MAIN CONTENT -->
<section class="hall-desc-section">
    <div class="hall-desc">
        <h3>About the Venue</h3>
        <p><?php echo nl2br(htmlspecialchars($hall['description'])); ?></p>
        
        <h3 style="margin-top:40px;">Gallery</h3>
        <div class="hall-gallery-grid">
            <!-- Static gallery for now until we have multi-image upload in DB -->
            <!-- If admin uploaded image exists, show it, else fallback -->
            <img src="<?php echo !empty($hall['image']) ? "uploads/".$hall['image'] : "assets/hall_interior.png"; ?>" alt="Hall Main">
            <img src="assets/dining.png" alt="Dining Hall">
            <img src="assets/stage_setup.png" alt="Stage Decoration">
            <img src="assets/par.jpg" alt="Parking">
        </div>
    </div>
    
    <!-- SIDEBAR CTA -->
    <div class="book-sidebar">
        <div class="book-cta-box">
            <h3 data-i18n="book_title">Ready to Book?</h3>
            <p style="margin-bottom:20px; opacity:0.8;">Secure your date today with easy online booking.</p>
            
            <ul class="feature-list" style="list-style:none; padding:0; margin-bottom:30px;">
                <li><i class="fa fa-check-circle"></i> Instant Confirmation</li>
                <li><i class="fa fa-check-circle"></i> Transparent Pricing</li>
                <li><i class="fa fa-check-circle"></i> Dedicated Support</li>
            </ul>
            
            <a href="availability.php" class="cta-primary" style="width:100%; display:block; text-align:center;">
                <span data-i18n="hero_cta">Check Availability</span> <i class="fa fa-arrow-right"></i>
            </a>
            
            <div style="margin-top:20px; text-align:center; font-size:14px; opacity:0.6;">
                <i class="fa fa-phone"></i> +91 98765 43210
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
