<?php
// ===== Database Connection =====
include("config/db.php");

// ===== Include Header =====
include("includes/header.php");
?>

<style>
/* ==========================================
   REUSABLE DESIGN SYSTEM (CSS VARIABLES)
   ========================================== */
:root {
    --primary-red: #c0392b;
    --secondary-red: #e74c3c;
    --dark-bg: #1a1a1a;
    --light-bg: #f4f6f9;
    --white: #ffffff;
    --shadow: 0 10px 30px rgba(0,0,0,0.1);
    --radius: 20px;
    --transition: all 0.4s ease;
}

/* --- Global Section Helpers --- */
.section-padding { padding: 100px 8%; }
.container { max-width: 1200px; margin: 0 auto; }
.text-red { color: var(--primary-red); }

/* ==========================================
   HERO SECTION
   ========================================== */
.hero {
    height: 85vh;
    background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), 
                url("assets/images/car.jpeg") center/cover no-repeat fixed;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: var(--white);
    padding: 0 20px;
}

.hero-content {
    max-width: 800px;
    animation: fadeDown 1.5s ease;
}

.hero h1 {
    font-size: clamp(32px, 6vw, 60px); /* Responsive text size */
    margin-bottom: 20px;
    font-weight: 700;
}

.hero p {
    font-size: clamp(16px, 3vw, 22px);
    margin-bottom: 35px;
    opacity: 0.9;
}

.btn-hero {
    padding: 15px 45px;
    background: var(--white);
    color: var(--primary-red);
    border: none;
    border-radius: 50px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    display: inline-block;
}

.btn-hero:hover {
    background: var(--primary-red);
    color: var(--white);
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(192, 57, 43, 0.3);
}

/* ==========================================
   ABOUT SECTION
   ========================================== */
.about {
    background: var(--white);
    display: flex;
    align-items: center;
    gap: 60px;
    flex-wrap: wrap;
}

.about-img {
    flex: 1;
    min-width: 320px;
}

.about-img img {
    width: 100%;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.about-text {
    flex: 1;
    min-width: 320px;
}

.about-text h2 {
    font-size: clamp(28px, 4vw, 36px);
    margin-bottom: 20px;
}

.about-text p {
    line-height: 1.8;
    color: #555;
    font-size: 16px;
}

/* ==========================================
   SERVICES SECTION (GRID)
   ========================================== */
.services-section {
    background: var(--light-bg);
    text-align: center;
}

.section-header { margin-bottom: 60px; }

.service-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.service-box {
    background: var(--white);
    border-radius: var(--radius);
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: var(--transition);
}

.service-box:hover {
    transform: translateY(-12px);
    box-shadow: var(--shadow);
}

.service-box img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
    margin-bottom: 20px;
}

.service-box h3 {
    margin-bottom: 15px;
    color: var(--primary-red);
}

/* ==========================================
   CHOOSE US SECTION
   ========================================== */
.choose {
    background: linear-gradient(135deg, #00090f, #1a1a1a);
    color: var(--white);
    text-align: center;
}

.choose-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.choose-box {
    padding: 40px;
    border-radius: var(--radius);
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: var(--transition);
}

.choose-box:hover {
    background: var(--primary-red);
    transform: translateY(-10px);
}

.choose-box h3 {
    font-size: 22px;
    margin-bottom: 15px;
}

/* ==========================================
   ANIMATIONS & MOBILE
   ========================================== */
@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-40px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
    .section-padding { padding: 60px 5%; }
    .about { text-align: center; gap: 30px; }
}
</style>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Drive Excellence with <span class="text-red">NCYMOTORS</span></h1>
        <p>Premium Automotive Care & Smart Workshop Management</p>
        <a href="login.php" class="btn-hero">Book Repair Service</a>
    </div>
</section>

<!-- ABOUT -->
<section class="section-padding about container">
    <div class="about-img">
        <img src="assets/images/mix.jpeg" alt="Workshop view">
    </div>
    <div class="about-text">
        <h2 class="text-red">Precision Engineering, Trusted Service</h2>
        <p>NCYMOTOR is an advanced online car repair management platform that allows customers to book repair services, receive mechanic diagnosis reports, and purchase genuine spare parts online. We bridge the gap between car owners and professional mechanics.</p>
    </div>
</section>

<!-- SERVICES -->
<section class="section-padding services-section">
    <div class="container">
        <div class="section-header">
            <h2 class="text-red" style="font-size: 36px;">Our Core Services</h2>
            <p>Specialized solutions for your vehicle's needs</p>
        </div>

        <div class="service-grid">
            <div class="service-box">
                <img src="assets/images/view.png" alt="Booking">
                <h3>Smart Booking</h3>
                <p>Schedule your maintenance from anywhere at any time with our automated system.</p>
            </div>
            <div class="service-box">
                <img src="assets/images/fat.jpeg" alt="Diagnosis">
                <h3>Digital Diagnosis</h3>
                <p>Receive transparent technical reports from our professional mechanics directly to your phone.</p>
            </div>
            <div class="service-box">
                <img src="assets/images/hit.jpeg" alt="Parts">
                <h3>Verified Parts</h3>
                <p>Access our inventory of high-quality, genuine spare parts with real-time stock updates.</p>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section-padding choose">
    <div class="container">
        <div class="section-header">
            <h2 style="font-size: 36px;">Why Choose NCYMOTOR?</h2>
        </div>

        <div class="choose-grid">
            <div class="choose-box">
                <h3>✔ Efficiency</h3>
                <p>We reduce waiting times through optimized workshop scheduling.</p>
            </div>
            <div class="choose-box">
                <h3>✔ Expert Team</h3>
                <p>Our mechanics are highly trained in modern automotive technology.</p>
            </div>
            <div class="choose-box">
                <h3>✔ Integrity</h3>
                <p>No hidden costs. Every part used is recorded and billed transparently.</p>
            </div>
        </div>
    </div>
</section>

<?php
// ===== Include Footer =====
include("includes/footer.php");
?>