<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php");
    exit;
}
?>
<!-- SHARED STYLES -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="style.css">
<style>
/* Admin specific overrides if necessary */
body{background:#f8fafc}
.admin-badge{
    background:#ffd6d6;
    color:#991b1b;
    padding:4px 10px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.5px;
}
</style>

<header>
  <div class="brand">
    <h1 data-i18n="admin_brand">ADMIN PANEL</h1>
    <span class="admin-badge">Administrator</span>
  </div>

  <button class="mobile-menu-toggle" aria-label="Toggle Menu">
    <i class="fa fa-bars"></i>
  </button>

  <nav id="admin-nav">
    <?php $cur=basename($_SERVER['PHP_SELF']); ?>
    <a href="admin_index.php" class="<?php echo ($cur=='admin_index.php')?'active':''; ?>" data-i18n="admin_dashboard"><i class="fa fa-gauge"></i> Dashboard</a>
    <a href="admin_halls.php" class="<?php echo ($cur=='admin_halls.php'||$cur=='admin_edit_hall.php')?'active':''; ?>" data-i18n="admin_manage_halls"><i class="fa fa-building"></i> Manage Halls</a>
    <a href="admin_bookings.php" class="<?php echo ($cur=='admin_bookings.php')?'active':''; ?>" data-i18n="admin_bookings"><i class="fa fa-calendar-check"></i> Bookings</a>
    <a href="admin_analytics.php" class="<?php echo ($cur=='admin_analytics.php')?'active':''; ?>" data-i18n="admin_analytics"><i class="fa fa-chart-line"></i> Analytics</a>
    <a href="admin_gallery.php" class="<?php echo ($cur=='admin_gallery.php')?'active':''; ?>" data-i18n="admin_gallery"><i class="fa fa-images"></i> Gallery</a>
    
    <a href="logout.php" class="user-pill" style="background:rgba(255,100,100,0.2); color:#ff6b6b; justify-content:center;">
        <i class="fa fa-right-from-bracket"></i> <span data-i18n="admin_logout">Logout</span>
    </a>

    <div class="lang-toggle mobile-only">
      <button data-lang-btn data-lang="en" aria-pressed="true">EN</button>
      <button data-lang-btn data-lang="ta">தமிழ்</button>
    </div>
  </nav>

  <div class="lang-toggle desktop-only">
    <button data-lang-btn data-lang="en" aria-pressed="true">EN</button>
    <button data-lang-btn data-lang="ta">தமிழ்</button>
  </div>
</header>

<script>
document.querySelector('.mobile-menu-toggle').addEventListener('click', function() {
  document.getElementById('admin-nav').classList.toggle('open');
  this.querySelector('i').classList.toggle('fa-bars');
  this.querySelector('i').classList.toggle('fa-times');
});
</script>
