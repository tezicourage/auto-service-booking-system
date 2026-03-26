<?php
include("config/db.php");
include("includes/header.php");
?>

<style>
/* ==========================================
   REUSABLE DESIGN SYSTEM (CSS VARIABLES)
   ========================================== */
:root {
    --primary-red: #c0392b;
    --secondary-red: #e74c3c;
    --primary-blue: #004aad;
    --bg-light: #f4f6f9;
    --white: #ffffff;
    --text-dark: #333;
    --text-muted: #666;
    --radius: 15px;
    --shadow: 0 10px 30px rgba(0,0,0,0.08);
    --transition: all 0.3s ease;
}

body {
    background-color: var(--bg-light);
    color: var(--text-dark);
}

.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
.section-padding { padding: 80px 0; }

/* ==========================================
   HERO SECTION
   ========================================== */
.hero-services {
    background: linear-gradient(rgba(0, 74, 173, 0.7), rgba(192, 57, 43, 0.7)), 
                url('assets/images/mix.jpeg') center/cover no-repeat fixed;
    color: var(--white);
    text-align: center;
    padding: 120px 20px;
}

.hero-services h2 { 
    font-size: clamp(32px, 5vw, 48px); 
    margin-bottom: 20px; 
    font-weight: 700;
}

.hero-services p { 
    font-size: 18px; 
    margin-bottom: 35px; 
    opacity: 0.9;
}

.btn-book {
    background: var(--white);
    color: var(--primary-red);
    padding: 15px 35px;
    font-size: 16px;
    font-weight: 700;
    border-radius: 50px;
    text-decoration: none;
    transition: var(--transition);
    display: inline-block;
}

.btn-book:hover {
    background: var(--primary-red);
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

/* ==========================================
   SERVICES LIST (ALTERNATING ROWS)
   ========================================== */
.service-row {
    display: flex;
    align-items: center;
    gap: 60px;
    margin-bottom: 80px;
    flex-wrap: wrap;
}

.service-row:nth-child(even) { flex-direction: row-reverse; }

.service-img {
    flex: 1;
    min-width: 300px;
}

.service-img img {
    width: 100%;
    height: 350px;
    object-fit: cover;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.service-text {
    flex: 1;
    min-width: 300px;
}

.service-text h3 {
    font-size: 28px;
    color: var(--primary-blue);
    margin-bottom: 15px;
}

.service-text p {
    line-height: 1.8;
    color: var(--text-muted);
}

/* ==========================================
   PROCESS SECTION (HOW IT WORKS)
   ========================================== */
.how-it-works {
    background: var(--dark-bg);
    background-color: #1a1a1a;
    color: var(--white);
    text-align: center;
}

.process-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-top: 50px;
}

.process-card {
    background: rgba(255, 255, 255, 0.05);
    padding: 40px 25px;
    border-radius: var(--radius);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: var(--transition);
}

.process-card:hover {
    background: var(--primary-red);
    transform: translateY(-10px);
}

.process-number {
    font-size: 40px;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.2);
    margin-bottom: 10px;
}

/* ==========================================
   INVENTORY & WHATSAPP
   ========================================== */
.inventory-banner {
    text-align: center;
    background: var(--white);
    border-top: 5px solid var(--primary-blue);
}

.whatsapp-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #25D366;
    color: white;
    padding: 15px 35px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 18px;
    margin-top: 20px;
}

.whatsapp-btn:hover { background: #128C7E; transform: scale(1.05); }

/* ==========================================
   RESPONSIVENESS
   ========================================== */
@media (max-width: 768px) {
    .service-row { gap: 30px; text-align: center; }
    .hero-services { padding: 80px 20px; }
    .service-img img { height: 250px; }
}
</style>

<!-- HERO -->
<section class="hero-services">
    <div class="container">
        <h2>Premium Automotive Solutions</h2>
        <p>From precision diagnostics to genuine spare parts, we keep you moving safely.</p>
        <a href="<?php echo isset($_SESSION['user_id']) ? 'user/book_repair.php' : 'login.php'; ?>" class="btn-book">
            Book a Professional Service
        </a>
    </div>
</section>

<!-- SERVICES LIST -->
<section class="section-padding container">
    <div class="service-row">
        <div class="service-img">
            <img src="assets/images/fat.jpeg" alt="Engine Repair">
        </div>
        <div class="service-text">
            <h3>Engine Diagnostics & Repair</h3>
            <p>Our certified mechanics use the latest OBD-II scanning technology to pinpoint hidden engine issues. Whether it is a timing belt replacement or a full engine overhaul, we ensure your vehicle returns to peak performance.</p>
        </div>
    </div>

    <div class="service-row">
        <div class="service-img">
            <img src="assets/images/hit.jpeg" alt="Tire Service">
        </div>
        <div class="service-text">
            <h3>Wheel & Tire Management</h3>
            <p>Stay safe on the road with our high-quality tire services. We offer computer-aided wheel balancing, precision alignment, and a wide selection of durable tires for Cameroonian roads.</p>
        </div>
    </div>

    <div class="service-row">
        <div class="service-img">
            <img src="assets/images/sit.jpeg" alt="Oil Fluids">
        </div>
        <div class="service-text">
            <h3>Fluid & Lubricant Maintenance</h3>
            <p>Routine oil changes are the lifeblood of your car. We provide premium synthetic and semi-synthetic oils, along with brake fluid flushes and coolant top-ups to prevent engine overheating.</p>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section-padding how-it-works">
    <div class="container">
        <h2 style="font-size: 32px;">The NCYMOTORS Process</h2>
        <p style="opacity: 0.8;">How we handle your vehicle from booking to pickup</p>

        <div class="process-grid">
            <div class="process-card">
                <div class="process-number">01</div>
                <h4>Digital Booking</h4>
                <p style="font-size: 14px; opacity: 0.7;">Register and book your service slot through our secure online portal.</p>
            </div>
            <div class="process-card">
                <div class="process-number">02</div>
                <h4>Expert Diagnosis</h4>
                <p style="font-size: 14px; opacity: 0.7;">A mechanic is assigned to inspect your car and log a digital report.</p>
            </div>
            <div class="process-card">
                <div class="process-number">03</div>
                <h4>Quality Repair</h4>
                <p style="font-size: 14px; opacity: 0.7;">We use genuine parts from our inventory to fix the identified issues.</p>
            </div>
            <div class="process-card">
                <div class="process-number">04</div>
                <h4>Ready for Road</h4>
                <p style="font-size: 14px; opacity: 0.7;">Get notified via the app once your car is ready for pickup.</p>
            </div>
        </div>
    </div>
</section>

<!-- INVENTORY BANNER -->
<section class="section-padding inventory-banner">
    <div class="container">
        <h2 style="color: var(--primary-red); margin-bottom: 20px;">Real-Time Inventory System</h2>
        <p style="max-width: 700px; margin: 0 auto; line-height: 1.8; color: var(--text-muted);">
            We maintain a large stock of genuine spare parts, high-performance tires, and essential fluids. 
            Because our inventory is linked to our workshop, we can guarantee faster repair times without the long wait for parts.
        </p>
        <a href="inventory.php" style="color: var(--primary-blue); font-weight: 700; text-decoration: underline; display: block; margin-top: 20px;">
            Browse Available Spare Parts →
        </a>
    </div>
</section>

<!-- WHATSAPP CTA -->
<section class="section-padding" style="text-align: center; background: #fff;">
    <div class="container">
        <h2>Still Have Questions?</h2>
        <p style="color: var(--text-muted);">Our technical support team is available for live consultations.</p>
        <a href="https://wa.me/237652352417" target="_blank" class="whatsapp-btn">
            Chat with an Expert on WhatsApp
        </a>
    </div>
</section>

<?php include("includes/footer.php"); ?>