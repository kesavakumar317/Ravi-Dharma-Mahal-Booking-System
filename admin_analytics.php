<?php
session_start();
include "admin_navbar.php";
include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php");
    exit;
}

/* --- DATA QUERIES --- */

// 1. KPI Counts
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM bookings"))['t'];
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM bookings WHERE status='pending'"))['t'];
$confirmed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM bookings WHERE status='confirmed'"))['t'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM bookings WHERE status='rejected'"))['t'];

// 2. Revenue (Calcuated from confirmed bookings * hall price)
// Note: Assuming bookings table might not save price, so linking with hall table. 
// Ideally, bookings should save the price at time of booking, but we use current hall price for now.
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT IFNULL(SUM(h.price_per_day),0) as total 
    FROM bookings b 
    JOIN halls h ON b.hall_id = h.hall_id 
    WHERE b.status = 'confirmed'
"))['total'];

// 3. Monthly Trend (Last 12 Months or current year)
$monthly_query = mysqli_query($conn, "
    SELECT MONTH(event_date) as m, COUNT(*) as c 
    FROM bookings 
    WHERE event_date >= DATE_SUB(NOW(), INTERVAL 1 YEAR) 
    GROUP BY MONTH(event_date)
");
$months_data = array_fill(1, 12, 0);
while($row = mysqli_fetch_assoc($monthly_query)){
    $months_data[$row['m']] = $row['c'];
}

// 4. Top Performing Halls
$top_halls = mysqli_query($conn, "
    SELECT h.hall_name, h.image, COUNT(b.booking_id) as bookings_count, SUM(h.price_per_day) as earned
    FROM bookings b
    JOIN halls h ON b.hall_id = h.hall_id
    WHERE b.status='confirmed'
    GROUP BY h.hall_id
    ORDER BY bookings_count DESC
    LIMIT 4
");

// 5. Recent Bookings Feed
$recent_bookings = mysqli_query($conn, "
    SELECT b.*, h.hall_name 
    FROM bookings b
    JOIN halls h ON b.hall_id = h.hall_id
    ORDER BY b.booking_id DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Analytics | Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* PREMIUM DASHBOARD STYLES */
:root {
    --primary: #7b2cbf;
    --primary-dark: #3c096c;
    --secondary: #ff9e00;
    --bg-dark: #0f172a;
    --card-bg: #1e293b;
    --text-light: #f8fafc;
    --text-muted: #94a3b8;
}

body {
    background: var(--bg-dark);
    font-family: 'Segoe UI', system-ui, sans-serif;
    color: var(--text-light);
    margin: 0;
}

/* LAYOUT */
.dashboard-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    max-width: 1400px;
    margin: 0 auto;
    gap: 30px;
    padding: 30px;
}
@media(max-width:1000px){ .dashboard-grid{ grid-template-columns: 1fr; } }

/* KPI CARDS ROW */
.kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.kpi-card {
    background: var(--card-bg);
    padding: 24px;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden;
    transition: transform 0.2s;
}
.kpi-card:hover { transform: translateY(-5px); }

.kpi-card h3 { margin: 0; font-size: 36px; font-weight: 700; background: linear-gradient(to right, #fff, #cbd5e1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.kpi-card p { margin: 8px 0 0; color: var(--text-muted); font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.kpi-icon { position: absolute; right: 20px; top: 20px; font-size: 40px; opacity: 0.1; color: white; }

/* CHARTS SECTION */
.charts-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin-bottom: 30px;
}
@media(max-width:768px){ .charts-row{ grid-template-columns: 1fr; } }

.chart-card {
    background: var(--card-bg);
    padding: 24px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.05);
}
.chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.chart-header h4 { margin: 0; font-size: 18px; color: var(--text-light); }

/* TABLES SECTION */
.data-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
@media(max-width:768px){ .data-row{ grid-template-columns: 1fr; } }

.data-card {
    background: var(--card-bg);
    padding: 0;
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.05);
}
.data-head { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.2); }
.data-head h4 { margin: 0; font-size: 16px; color: var(--text-light); }

.list-item {
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    transition: background 0.2s;
}
.list-item:last-child { border-bottom: 0; }
.list-item:hover { background: rgba(255,255,255,0.02); }

.hall-thumb { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; background: #334155; }
.list-info { flex: 1; }
.list-title { display: block; font-weight: 600; font-size: 14px; margin-bottom: 4px; }
.list-sub { display: block; font-size: 12px; color: var(--text-muted); }
.list-action { font-size: 13px; font-weight: 700; color: var(--secondary); }

/* STATUS BADGES */
.badge { padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
.badge.confirmed { background: rgba(34, 197, 94, 0.2); color: #4ade80; }
.badge.pending { background: rgba(250, 204, 21, 0.2); color: #facc15; }
.badge.rejected { background: rgba(239, 68, 68, 0.2); color: #f87171; }

</style>
</head>

<body>

<div style="padding: 40px 20px; max-width: 1200px; margin: 0 auto;">

    <!-- HEADER DATA -->
    <div style="margin-bottom: 30px;">
        <h1 style="color: white; font-size: 28px; margin: 0 0 10px;">Analytics Dashboard</h1>
        <p style="color: var(--text-muted); margin: 0;">Real-time insights and performance metrics</p>
    </div>

    <!-- 1. KPI STATS -->
    <div class="kpi-row">
        <div class="kpi-card" style="border-top: 4px solid #7b2cbf;">
            <i class="fa fa-calendar-check kpi-icon"></i>
            <h3><?php echo $total; ?></h3>
            <p>Total Bookings</p>
        </div>
        <div class="kpi-card" style="border-top: 4px solid #ff9e00;">
            <i class="fa fa-receipt kpi-icon"></i>
            <h3>₹ <?php echo number_format($revenue); ?></h3>
            <p>Total Revenue</p>
        </div>
        <div class="kpi-card" style="border-top: 4px solid #22c55e;">
            <i class="fa fa-circle-check kpi-icon"></i>
            <h3><?php echo $confirmed; ?></h3>
            <p>Confirmed</p>
        </div>
        <div class="kpi-card" style="border-top: 4px solid #ef4444;">
            <i class="fa fa-clock kpi-icon"></i>
            <h3><?php echo $pending; ?></h3>
            <p>Pending Actions</p>
        </div>
    </div>

    <!-- 2. CHARTS -->
    <div class="charts-row">
        <!-- Main Trend Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h4>Booking Trends (2025-26)</h4>
            </div>
            <div style="height: 300px;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h4>Booking Status</h4>
            </div>
            <div style="height: 250px; display: flex; justify-content: center;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 3. TABLES GRID -->
    <div class="data-row">
        <!-- TOP HALLS -->
        <div class="data-card">
            <div class="data-head">
                <h4>🏆 Top Performing Halls</h4>
            </div>
            <div>
                <?php while($hall = mysqli_fetch_assoc($top_halls)){ ?>
                <div class="list-item">
                    <img src="uploads/<?php echo $hall['image'] ? $hall['image'] : 'default.jpg'; ?>" class="hall-thumb" alt="Hall">
                    <div class="list-info">
                        <span class="list-title"><?php echo htmlspecialchars($hall['hall_name']); ?></span>
                        <span class="list-sub"><?php echo $hall['bookings_count']; ?> Bookings this year</span>
                    </div>
                    <div class="list-action">₹ <?php echo number_format($hall['earned']); ?></div>
                </div>
                <?php } ?>
                <?php if(mysqli_num_rows($top_halls) == 0) echo '<div style="padding:20px;color:#64748b;text-align:center">No data yet</div>'; ?>
            </div>
        </div>

        <!-- RECENT BOOKINGS -->
        <div class="data-card">
            <div class="data-head">
                <h4>🕒 Recent Activity</h4>
            </div>
            <div>
                <?php while($bk = mysqli_fetch_assoc($recent_bookings)){ ?>
                <div class="list-item">
                    <div style="width: 44px; height: 44px; background: rgba(123, 44, 191, 0.2); border-radius: 8px; display: grid; place-items: center; color: #a855f7; font-weight: 700;">
                        <?php echo strtoupper(substr($bk['customer_name'],0,1)); ?>
                    </div>
                    <div class="list-info">
                        <span class="list-title"><?php echo htmlspecialchars($bk['customer_name']); ?></span>
                        <span class="list-sub"><?php echo htmlspecialchars($bk['hall_name']); ?> • <?php echo date('M d', strtotime($bk['event_date'])); ?></span>
                    </div>
                    <span class="badge <?php echo $bk['status']; ?>"><?php echo $bk['status']; ?></span>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

</div>

<!-- CHART JS CONFIG -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. TREND CHART (Area)
    const ctxTrend = document.getElementById('trendChart').getContext('2d');
    
    // Create gradient
    let gradient = ctxTrend.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(123, 44, 191, 0.5)'); // primary color low opacity
    gradient.addColorStop(1, 'rgba(123, 44, 191, 0)');

    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Bookings',
                data: <?php echo json_encode(array_values($months_data)); ?>,
                borderColor: '#c084fc',
                backgroundColor: gradient,
                borderWidth: 2,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#c084fc',
                pointRadius: 4,
                fill: true,
                tension: 0.4 // smooth curves
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#f8fafc',
                    bodyColor: '#cbd5e1',
                    padding: 10,
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: '#94a3b8' },
                    beginAtZero: true
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });

    // 2. STATUS CHART (Doughnut)
    const ctxStatus = document.getElementById('statusChart');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Confirmed', 'Pending', 'Rejected'],
            datasets: [{
                data: [<?php echo $confirmed; ?>, <?php echo $pending; ?>, <?php echo $rejected; ?>],
                backgroundColor: ['#4ade80', '#facc15', '#f87171'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#cbd5e1', font: { size: 12 } }
                }
            }
        }
    });
});
</script>

<?php include "footer.php"; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
