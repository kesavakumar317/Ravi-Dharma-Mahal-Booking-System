<?php
include "db.php";

/* Fetch bookings */
$events = [];
$q = mysqli_query($conn,"SELECT event_date,event_type,status FROM bookings WHERE is_visible_public=1");
while($r = mysqli_fetch_assoc($q)){
    // Color Logic
    $color = "#FFA502"; // Pending - Orange
    if($r['status']=="confirmed") $color = "#FF4757"; // Confirmed - Red (Booked)
    if($r['status']=="rejected") $color = "#a4b0be"; // Rejected - Gray

    $events[] = [
        "title" => $r['event_type']." (".$r['status'].")",
        "start" => $r['event_date'],
        "color" => $color
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Hall Availability | Ravi Dharma Mahal</title>

<!-- FullCalendar CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<!-- FONTS & ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- MAIN CSS -->
<link rel="stylesheet" href="style.css">

<style>
/* Specific overrides or additions for this page */
.avail-hero {
    background: linear-gradient(180deg, var(--purple), #6a1bb0);
    color: #fff;
    padding: 120px 8% 100px;
    text-align: center;
    position: relative;
    margin-bottom: 50px;
}

.avail-hero::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 80px;
    background: var(--bg);
    border-radius: 100% 100% 0 0;
}

.avail-hero h2 {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 10px;
    text-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.avail-hero p {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

.wrap{
    max-width:1100px;
    margin:auto;
    padding:0 22px 80px;
    position: relative;
    z-index: 10;
    margin-top: -60px;
}
.card{
    background:#fff;
    padding:18px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,.1);
    border:1px solid rgba(15,23,42,.06);
    transition: transform .18s ease, box-shadow .18s ease;
}

@media(max-width: 768px) {
    .avail-hero { padding: 80px 5% 60px; }
    .avail-hero h2 { font-size: 28px; }
    .avail-hero p { font-size: 15px; }
    .wrap { margin-top: -40px; padding: 0 15px 40px; }
    .card { padding: 12px; }
    
    /* FullCalendar adjustments */
    .fc .fc-toolbar {
        flex-direction: column;
        gap: 10px;
    }
    .fc .fc-toolbar-title { font-size: 1.2em !important; }
}

.legend{
    display:flex;
    gap:18px;
    margin-bottom:12px;
    flex-wrap:wrap;
}
.legend span{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:14px;
    color:#1f2933;
    font-weight:600;
}
.dot{
    width:16px;height:16px;border-radius:50%;
    display:inline-block; /* Ensure it renders */
}
.green{background:#2ED573 !important} 
.yellow{background:#FFA502 !important} 
.red{background:#FF4757 !important}
</style>
</head>
<body>

<?php include "header.php"; ?>

<section class="avail-hero">
  <h2 data-i18n="avail_title">Hall Availability Calendar</h2>
  <p data-i18n="avail_sub">Booked dates are visible to everyone</p>
</section>

<div class="wrap">
    <div class="card">

        <!-- LEGEND -->
        <div class="legend">
            <span><div class="dot green"></div> <span data-i18n="avail_available">Available</span></span>
            <span><div class="dot yellow"></div> <span data-i18n="avail_pending">Pending</span></span>
            <span><div class="dot red"></div> <span data-i18n="avail_confirmed">Confirmed</span></span>
        </div>

        <!-- CALENDAR -->
        <div id="calendar"></div>

        <a href="book.php" class="btn" data-i18n="avail_book_btn">Book Selected Date</a>
    </div>
</div>


<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/i18n.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },
        events: <?php echo json_encode($events); ?>,
        dateClick: function(info) {
            const selectedDate = new Date(info.dateStr);
            const today = new Date();
            today.setHours(0,0,0,0);
            
            // Check if date is in the past
            if (selectedDate < today) {
                Swal.fire({
                    icon: 'error',
                    title: 'Past Date Selected',
                    text: 'You cannot book a date in the past. Please choose a future date.',
                    confirmButtonColor: '#7b2cbf',
                    background: '#fff',
                    customClass: {
                        popup: 'animated-popup'
                    }
                });
            } else {
                window.location.href = "book.php?date=" + info.dateStr;
            }
        }
    });

    calendar.render();
});
</script>
</body>
</html>
