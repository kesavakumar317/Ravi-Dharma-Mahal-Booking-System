<?php
// Ensure session is started only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- FONTS & ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- MAIN STYLES -->
<link rel="stylesheet" href="style.css">

<!-- ================= HEADER ================= -->
<header>
  <div class="brand">
    <h1 data-i18n="brand">RAVI DHARMA MAHAL</h1>
    <span data-i18n="brand_tag">Premium Function Hall</span>
  </div>

  <button class="mobile-menu-toggle" aria-label="Toggle Menu">
    <i class="fa fa-bars"></i>
  </button>

  <nav id="main-nav">
    <?php $cur = basename($_SERVER['PHP_SELF']); ?>
    <a href="index.php" class="<?php echo ($cur == 'index.php') ? 'active' : ''; ?>" data-i18n="nav_home">Home</a>
    <a href="hall.php" class="<?php echo ($cur == 'hall.php') ? 'active' : ''; ?>" data-i18n="nav_hall">Hall</a>
    <a href="availability.php" class="<?php echo ($cur == 'availability.php') ? 'active' : ''; ?>" data-i18n="nav_availability">Availability</a>

    <?php if(isset($_SESSION['user_id'])): ?>
      <a href="my_bookings.php" class="<?php echo ($cur == 'my_bookings.php') ? 'active' : ''; ?>" data-i18n="nav_my_bookings">My Bookings</a>
      <a href="profile.php" class="user-pill" style="color:white;text-decoration:none;">
        <i class="fa fa-user"></i>
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
      </a>
      <a href="logout.php" class="logout" data-i18n="nav_logout">Logout</a>
    <?php else: ?>
      <a href="login.php" class="login-btn" data-i18n="nav_login">Login</a>
    <?php endif; ?>
    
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
  document.getElementById('main-nav').classList.toggle('open');
  this.querySelector('i').classList.toggle('fa-bars');
  this.querySelector('i').classList.toggle('fa-times');
});
</script>
