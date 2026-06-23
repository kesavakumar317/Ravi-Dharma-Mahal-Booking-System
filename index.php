<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ravi Dharma Mahal | Online Booking</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<!-- ================= HEADER ================= -->
<?php include 'header.php'; ?>
<!-- Removed from here to move below gallery -->

<!-- ================= HERO ================= -->
<section class="hero">
  <div class="badge">● Premium Function Hall</div>
  <h2 data-i18n="hero_title">Book Your Dream Function Hall</h2>
  <p data-i18n="hero_desc">
    Experience the grandeur of traditional celebrations at Ravi Dharma Mahal.
    Perfect for weddings and all special occasions.
  </p>

  <div class="hero-actions">
    <a href="availability.php" class="cta-primary">
      <i class="fa fa-calendar"></i>
      <span data-i18n="hero_cta">Check Availability</span>
    </a>
    <a href="hall.php" class="cta-secondary" data-i18n="hero_explore">
      Explore Hall
    </a>
  </div>
</section>

<!-- ================= GALLERY ================= -->
<section class="gallery">
  <h3 data-i18n="section_gallery">Our Mahal Gallery</h3>

  <div class="gallery-container">
    <button class="gallery-nav prev"><i class="fa fa-chevron-left"></i></button>
    
    <div class="gallery-track">
      <?php 
      // Fetch Dynamic Images
      $gallery_query = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
      $has_dynamic = (mysqli_num_rows($gallery_query) > 0);
      $is_first = true;
      
      while($g = mysqli_fetch_assoc($gallery_query)): 
      ?>
          <div class="gallery-item <?php echo $is_first ? 'active' : ''; ?>">
            <img src="uploads/<?php echo $g['image']; ?>" alt="Gallery Image">
            <div class="gallery-caption"><h4><?php echo htmlspecialchars($g['caption']); ?></h4></div>
          </div>
      <?php 
          $is_first = false;
      endwhile; 
      ?>

      <!-- Static Images (Appended) -->
      <div class="gallery-item <?php echo (!$has_dynamic) ? 'active' : ''; ?>">
        <img src="ravidharma.jpg.jpeg" alt="Mahal Front View">
        <div class="gallery-caption"><h4>Grand Entrance</h4></div>
      </div>
      <div class="gallery-item">
        <img src="assets/hall_interior.png" alt="Interior">
        <div class="gallery-caption"><h4>Spacious Hall</h4></div>
      </div>
      <div class="gallery-item">
        <img src="assets/stage_setup.png" alt="Stage Decoration">
        <div class="gallery-caption"><h4>Premium Stage</h4></div>
      </div>
      <div class="gallery-item">
        <img src="assets/dining.png" alt="Dining">
        <div class="gallery-caption"><h4>Hygienic Dining</h4></div>
      </div>
      <div class="gallery-item">
        <img src="assets/par.jpg" alt="Parking">
        <div class="gallery-caption"><h4>Ample Parking</h4></div>
      </div>
    </div>

    <button class="gallery-nav next"><i class="fa fa-chevron-right"></i></button>
  </div>
  
  <div class="gallery-dots"></div>
</section>

<?php include_once 'db.php'; ?>

<!-- ================= HALLS LIST ================= -->
<style>
.section-halls { padding: 80px 8%; background: #f8fafc; }
.halls-grid_idx { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px; }
.hall-card_idx { background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: all .4s ease; border: 1px solid rgba(0,0,0,0.03); display: flex; flex-direction: column; }
.hall-card_idx:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(123, 44, 191, 0.12); border-color: rgba(123, 44, 191, 0.2); }
.hall-card_idx img { width: 100%; height: 240px; object-fit: cover; transition: transform .6s ease; }
.hall-card_idx:hover img { transform: scale(1.05); }
.hall-info_idx { padding: 30px; text-align: left; flex-grow: 1; display: flex; flex-direction: column; }
.hall-info_idx h3 { margin: 0 0 10px; color: #1f2933; font-size: 24px; font-weight: 800; }
.hall-meta { display: flex; gap: 20px; color: #64748b; font-size: 15px; margin-bottom: 20px; }
.hall-meta span { display: flex; align-items: center; gap: 8px; }
.hall-meta i { color: #7b2cbf; font-size: 16px; }
.hall-desc-text { color:#64748b; font-size:15px; line-height:1.6; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; margin-bottom:25px; }
.btn-hall { margin-top: auto; display: block; width: 100%; padding: 15px; background: linear-gradient(135deg, var(--purple), var(--purple-dark)); color: white; text-align: center; text-decoration: none; border-radius: 14px; font-weight: 700; transition: all .3s ease; box-shadow: 0 4px 12px rgba(123, 44, 191, 0.2); }
.btn-hall:hover { background: var(--purple-dark); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(123, 44, 191, 0.3); }

@media(max-width: 768px) {
  .section-halls { padding: 60px 20px; }
  .halls-grid_idx { grid-template-columns: 1fr; gap: 25px; }
  .hall-card_idx img { height: 200px; }
  .hall-info_idx { padding: 25px; }
}
</style>

<section class="section-halls" id="halls">
  <div style="text-align:center; max-width:700px; margin:0 auto;">
    <span style="color:#7b2cbf; font-weight:700; letter-spacing:1px; text-transform:uppercase; font-size:14px;">Our Venues</span>
    <h2 style="font-size:28px; margin:10px 0; color:#1f2933;">Explore Our Premium Halls</h2>
    <p style="color:#64748b;">Choose the perfect venue for your special occasion.</p>
  </div>

  <div class="halls-grid_idx">
    <?php 
    $h_res = mysqli_query($conn, "SELECT * FROM halls ORDER BY hall_id DESC");
    while($h = mysqli_fetch_assoc($h_res)): 
    ?>
    <div class="hall-card_idx">
       <img src="<?php echo !empty($h['image']) ? 'uploads/'.$h['image'] : 'assets/hall_interior.png'; ?>" alt="Hall">
       <div class="hall-info_idx">
          <h3><?php echo htmlspecialchars($h['hall_name']); ?></h3>
          <div class="hall-meta">
             <span><i class="fa fa-users"></i> <?php echo $h['capacity']; ?> Pax</span>
             <span><i class="fa fa-tag"></i> ₹ <?php echo number_format($h['price_per_day']); ?> / Day</span>
          </div>
          <p class="hall-desc-text">
            <?php echo htmlspecialchars($h['description']); ?>
          </p>
          <a href="hall.php?id=<?php echo $h['hall_id']; ?>" class="btn-hall">View Details</a>
       </div>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<!-- ================= EVENTS ================= -->
<section class="section events-section">
  <h3 data-i18n="section_events">Events We Host</h3>
  <div class="events-grid">
    <div class="event-card">
      <div class="event-img">
        <img src="event_marriage.png" alt="Marriage">
      </div>
      <div class="event-content">
        <h4 data-i18n="e_marriage">Marriage</h4>
        <p data-i18n="e_marriage_sub">Grand wedding ceremonies</p>
      </div>
    </div>
    
    <div class="event-card">
        <div class="event-img">
            <img src="event_ear_boring.png" alt="Kaathukutthu">
        </div>
      <div class="event-content">
        <h4 data-i18n="e_kaathukutthu">Kaathukutthu</h4>
        <p data-i18n="e_kaathukutthu_sub">Traditional celebrations</p>
      </div>
    </div>

    <div class="event-card">
        <div class="event-img">
            <img src="event_puberty.png" alt="Vasantha Vizha">
        </div>
      <div class="event-content">
        <h4 data-i18n="e_vasantha">Vasantha Vizha</h4>
        <p data-i18n="e_vasantha_sub">Seasonal festivals</p>
      </div>
    </div>

    <div class="event-card">
        <div class="event-img">
            <img src="event_birthday.png" alt="Birthday">
        </div>
      <div class="event-content">
        <h4 data-i18n="e_birthday">Birthday</h4>
        <p data-i18n="e_birthday_sub">Joyful moments</p>
      </div>
    </div>

    <div class="event-card">
        <div class="event-img">
            <img src="event_reception.png" alt="Reception">
        </div>
      <div class="event-content">
        <h4 data-i18n="e_reception">Reception</h4>
        <p data-i18n="e_reception_sub">Elegant receptions</p>
      </div>
    </div>

    <div class="event-card">
        <div class="event-img">
            <img src="event_corporate.png" alt="Corporate">
        </div>
      <div class="event-content">
        <h4 data-i18n="e_corporate">Corporate</h4>
        <p data-i18n="e_corporate_sub">Professional events</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= WHY CHOOSE ================= -->
<section class="section why">
  <h3 data-i18n="section_why">Why Choose Our Mahal</h3>
  <div class="cards">
    <div class="feature-card">
        <div class="icon-box"><i class="fa fa-users"></i></div>
        <h4 data-i18n="why_capacity">Large Capacity</h4>
        <p data-i18n="why_capacity_sub">Up to 500 guests</p>
    </div>
    <div class="feature-card">
        <div class="icon-box"><i class="fa fa-car"></i></div>
        <h4 data-i18n="why_parking">Ample Parking</h4>
        <p data-i18n="why_parking_sub">Spacious parking</p>
    </div>
    <div class="feature-card">
        <div class="icon-box"><i class="fa fa-location-dot"></i></div>
        <h4 data-i18n="why_location">Prime Location</h4>
        <p data-i18n="why_location_sub">Easy Google Maps access</p>
    </div>
    <div class="feature-card">
        <div class="icon-box"><i class="fa fa-globe"></i></div>
        <h4 data-i18n="why_online">Online Booking</h4>
        <p data-i18n="why_online_sub">Instant availability</p>
    </div>
  </div>
</section>
<a href="availability.php" class="floating-book">
  <i class="fa fa-calendar-check"></i>
  Book Now
</a>


<script>
/* Intersection Observer for Animations */
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('show');
    }
  });
}, { threshold: 0.1 });

// Observe elements
document.querySelectorAll('.event-card, .feature-card, .gallery-item').forEach(el => observer.observe(el));
</script>

<?php include 'footer.php'; ?>
<script>
/* 3D Infinity Slider Logic */
const track = document.querySelector('.gallery-track');
const items = document.querySelectorAll('.gallery-item');
const nextBtn = document.querySelector('.gallery-nav.next');
const prevBtn = document.querySelector('.gallery-nav.prev');
const dotsContainer = document.querySelector('.gallery-dots');

let currentIndex = 0;
let itemWidth;
let trackWidth;
let gap = 20; // must match CSS gap
let centerOffset = 0;

// Create Dots
items.forEach((_, i) => {
    const dot = document.createElement('div');
    dot.classList.add('dot');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => gotoSlide(i));
    dotsContainer.appendChild(dot);
});
const dots = document.querySelectorAll('.dot');

function updateDimensions() {
    const container = document.querySelector('.gallery-container');
    const containerWidth = container.clientWidth;
    
    if (items.length > 0) {
        // Dynamically get gap from CSS
        const style = window.getComputedStyle(track);
        gap = parseFloat(style.gap) || 20;
        
        itemWidth = items[0].offsetWidth;
        centerOffset = (containerWidth / 2) - (itemWidth / 2);
        updateSlider();
    }
}

function updateSlider() {
    if (items.length === 0) return;
    
    // Determine translation to center the current item
    const itemPos = (itemWidth + gap) * currentIndex;
    const translate = -(itemPos - centerOffset);
    
    track.style.transform = `translateX(${translate}px)`;
    
    // Update active classes
    items.forEach((item, i) => {
        item.classList.toggle('active', i === currentIndex);
    });
    
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentIndex);
    });
}

function gotoSlide(index) {
    if (index < 0) index = items.length - 1;
    if (index >= items.length) index = 0;
    currentIndex = index;
    updateSlider();
    resetAutoSlide();
}

nextBtn.addEventListener('click', () => gotoSlide(currentIndex + 1));
prevBtn.addEventListener('click', () => gotoSlide(currentIndex - 1));

// Touch Support for Gallery
let touchStartX = 0;
let touchEndX = 0;

track.addEventListener('touchstart', e => {
    touchStartX = e.changedTouches[0].screenX;
}, {passive: true});

track.addEventListener('touchend', e => {
    touchEndX = e.changedTouches[0].screenX;
    handleGesture();
}, {passive: true});

function handleGesture() {
    if (touchEndX < touchStartX - 50) gotoSlide(currentIndex + 1);
    if (touchEndX > touchStartX + 50) gotoSlide(currentIndex - 1);
}

// Auto Slide
let autoTimer = setInterval(() => gotoSlide(currentIndex + 1), 4000);

function resetAutoSlide() {
    clearInterval(autoTimer);
    autoTimer = setInterval(() => gotoSlide(currentIndex + 1), 4000);
}

window.addEventListener('resize', () => {
    updateDimensions();
});

// Init
window.onload = () => {
    updateDimensions();
    // Re-check after a small delay to handle any late layout shifts
    setTimeout(updateDimensions, 500); 
};
</script>


<script src="assets/js/i18n.js"></script>
</body>
</html>
