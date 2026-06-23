<?php
session_start();
include "db.php";

/* user must be logged in */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$result = mysqli_query($conn,"
    SELECT b.*, h.hall_name, h.image
    FROM bookings b
    JOIN halls h ON b.hall_id = h.hall_id
    WHERE b.user_id = $uid
    ORDER BY b.booking_id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Ravi Dharma Mahal</title>
    <!-- FONTS & ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- MAIN CSS -->
    <link rel="stylesheet" href="style.css">
    
    <style>
        .booking-hero {
            background: linear-gradient(180deg, var(--purple), #6a1bb0);
            color: #fff;
            padding: 120px 8% 100px;
            text-align: center;
            position: relative;
            margin-bottom: 50px;
        }

        .booking-hero::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 80px;
            background: var(--bg);
            border-radius: 100% 100% 0 0;
        }
        
        .booking-hero h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .booking-hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px 80px;
            position: relative;
            z-index: 10;
        }

        .booking-grid {
            display: grid;
            gap: 24px;
            margin-top: -40px; /* Overlap effect */
        }

        .booking-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            display: flex;
            transition: 0.3s;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .booking-img {
            width: 200px;
            background: #eee;
        }
        
        .booking-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .booking-info {
            flex: 1;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .booking-header h3 {
            margin: 0;
            font-size: 20px;
            color: var(--dark);
        }
        
        .booking-header span {
            font-size: 14px;
            color: #888;
        }

        .booking-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            color: #555;
        }

        .detail-item i {
            color: var(--purple);
            width: 20px;
            text-align: center;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            align-self: flex-start;
            display: inline-block;
        }

        .status-pending { background: #fff3cd !important; color: #856404 !important; }
        .status-confirmed { background: #d4edda !important; color: #155724 !important; }
        .status-rejected { background: #fee2e2 !important; color: #991b1b !important; border: 1px solid #fecaca; }
        .status- { background: #f3f4f6; color: #6b7280; } /* Fallback */
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .empty-state i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            font-size: 24px;
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .btn-browse {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 28px;
            background: var(--purple);
            color: white;
            border-radius: 99px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-browse:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(123, 44, 191, 0.3);
        }

        @media (max-width: 768px) {
            .booking-hero { padding: 80px 5% 60px; }
            .booking-hero h1 { font-size: 28px; }
            .booking-hero p { font-size: 15px; }
            .container { padding: 0 15px 40px; }
            
            .booking-card {
                flex-direction: column;
            }
            .booking-img {
                width: 100%;
                height: 180px;
            }
            .booking-info { padding: 20px; }
            .booking-header { flex-direction: column; gap: 10px; }
            .status-badge { align-self: flex-start; }
            .booking-details { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<?php include "header.php"; ?>

<section class="booking-hero">
    <h1 data-i18n="my_title">My Bookings</h1>
    <p>Track the status of your hall reservations</p>
</section>

<div class="container">

    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="empty-state">
            <i class="fa fa-calendar-times"></i>
            <h3 data-i18n="my_none">No bookings found</h3>
            <p>You haven't made any reservations yet.</p>
            <a href="index.php" class="btn-browse">Browse Halls</a>
        </div>
    <?php else: ?>
        <div class="booking-grid">
            <?php while($row=mysqli_fetch_assoc($result)): 
                // Determine image based on event type
                $evt = strtolower($row['event_type']);
                $img_src = 'assets/hall_interior.png'; // default fallback
                
                if(strpos($evt, 'marriage')!==false) $img_src='event_marriage.png';
                elseif(strpos($evt, 'birthday')!==false) $img_src='event_birthday.png';
                elseif(strpos($evt, 'ear')!==false || strpos($evt, 'kaathukutthu')!==false) $img_src='event_ear_boring.png';
                elseif(strpos($evt, 'vasantha')!==false || strpos($evt, 'puberty')!==false) $img_src='event_puberty.png';
                elseif(strpos($evt, 'reception')!==false) $img_src='event_reception.png';
                elseif(strpos($evt, 'corporate')!==false) $img_src='event_corporate.png';
            ?>
                <div class="booking-card">
                    <div class="booking-img">
                        <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['event_type']); ?>">
                    </div>
                    <div class="booking-info">
                        <div class="booking-header">
                            <div>
                                <h3><?php echo htmlspecialchars($row['hall_name']); ?></h3>
                                <span>Booking ID: #<?php echo $row['booking_id']; ?></span>
                            </div>
                            <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </div>
                        
                        <div class="booking-details">
                            <div class="detail-item">
                                <i class="fa fa-glass-cheers"></i>
                                <div>
                                    <small style="color:#888; display:block; font-size:12px;" data-i18n="my_event">Event</small>
                                    <?php echo htmlspecialchars($row['event_type']); ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fa fa-calendar-days"></i>
                                <div>
                                    <small style="color:#888; display:block; font-size:12px;" data-i18n="my_date">Date</small>
                                    <?php echo htmlspecialchars($row['event_date']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
