<?php
include("config/db.php");
include("includes/header.php");
?>

<style>
/* ===== UNIQUE CSS FOR SERVICES PAGE ONLY ===== */
.hero-services {
    background: linear-gradient(rgba(0,74,173,0.7), rgba(192,0,0,0.7)), url('assets/images/mix.jpeg') center/cover no-repeat;
    color: white;
    text-align: center;
    padding: 120px 20px;
}
.hero-services h2 { font-size: 48px; margin-bottom: 20px; color: white; }
.hero-services p { font-size: 20px; margin-bottom: 30px; }
.hero-services a { background: #c00; color: white; padding: 15px 30px; font-size: 18px; border-radius: 5px; transition: background 0.3s; }
.hero-services a:hover { background: #a00000; }

.services-list { padding: 60px 20px; max-width: 1200px; margin: auto; }
.service-item { display: flex; background-color: #b0d1e7; align-items: center; margin-bottom: 60px; flex-wrap: wrap; border-radius: 15px; }
.service-item:nth-child(even) { flex-direction: row-reverse; }
.service-item img { width: 500px; max-width: 100%; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
.service-content { flex: 1; padding: 40px; }
.service-content h3 { font-size: 28px; margin-bottom: 15px; color: #004aad; }
.service-content p { font-size: 18px; line-height: 1.6; color: #333; }

.how-it-works { background: #19191a; color: white; padding: 60px 20px; text-align: center; }
.how-it-works h2 { color: #c0392b; margin-bottom: 30px; }
.how-it-works ol { max-width: 700px; margin: auto; text-align: left; font-size: 18px; line-height: 1.8; }
.how-it-works li { margin-bottom: 15px; }

.inventory-banner { padding: 60px 20px; max-width: 800px; margin: auto; text-align: center; font-size: 18px; color: #333; }
.inventory-banner h2 { color: #c0392b; margin-bottom: 20px; }

.contact-cta { padding: 60px 20px; text-align: center; background: #1a1919; color: white; }
.contact-cta h2 { color: #c0392b; margin-bottom: 20px;}
.contact-cta a.whatsapp-btn { display: inline-block; margin-top: 20px; padding: 15px 35px; background: #25D366; color: white; font-weight: bold; border-radius: 5px; font-size: 20px; transition: background 0.3s; }
.contact-cta a.whatsapp-btn:hover { background: #128C7E; }

@media(max-width:768px) {
    .service-item { flex-direction: column !important; }
    .service-item img { margin-bottom: 20px; width: 100%; }
    .service-content { padding: 20px; }
}
</style>

<section class="hero-services">
    <h2>Top Quality Car Services</h2>
    <p>Your car deserves the best care. Book with trusted mechanics today!</p>
    <!-- Dynamic link: If logged in, go to dashboard booking, else login -->
    <a href="<?php echo isset($_SESSION['user_id']) ? 'user/book_repair.php' : 'login.php'; ?>">Book a Service</a>
</section>

<section class="services-list">
    <div class="service-item">
        <img src="assets/images/fat.jpeg" alt="Engine Repair">
        <div class="service-content">
            <h3><b><i>Engine Repair</i></b></h3>
            <p>Full engine diagnostics and repairs by certified mechanics. Ensure your engine runs smoothly and efficiently.</p>
        </div>
    </div>

    <div class="service-item">
        <img src="assets/images/hit.jpeg" alt="Tire Replacement">
        <div class="service-content">
            <h3><b><i>Tire Replacement</i></b></h3>
            <p>High-quality tire installation and balancing services. Stay safe on the road with perfectly fitted tires.</p>
        </div>
    </div>

    <div class="service-item">
        <img src="assets/images/sit.jpeg" alt="Oil & Fluids">
        <div class="service-content">
            <h3><b><i>Oil & Fluids</i></b></h3>
            <p>Regular oil changes and fluid top-ups for smooth vehicle performance and longevity.</p>
        </div>
    </div>

    <div class="service-item">
        <img src="assets/images/mix.jpeg" alt="Full Inspection">
        <div class="service-content">
            <h3><b><i>Full Inspection</i></b></h3>
            <p>Comprehensive vehicle check to ensure safety, reliability, and peace of mind for every journey.</p>
        </div>
    </div>
</section>

<section class="how-it-works">
    <h2><b><i>How Our Website Works</i></b></h2>
    <ol>
        <li>Register or login as a user.</li>
        <li>Select your car and service type from your dashboard.</li>
        <li>Admin assigns a professional mechanic to your case.</li>
        <li>Receive confirmation and track your repair status online!</li>
    </ol>
</section>

<section class="inventory-banner">
    <h2><b><i>Inventory System</i></b></h2>
    <p>We keep spare parts, tires, and fluids in stock to serve you faster. No long waits for repairs! You can view our available stock directly from the Inventory page.</p>
</section>

<section class="contact-cta">
    <h2><b><i>Have Questions?</i></b></h2>
    <p>Send us a message on WhatsApp and our support team will assist you immediately!</p>
    <a href="https://wa.me/237652352417" target="_blank" class="whatsapp-btn">Message on WhatsApp</a>
</section>

<?php include("includes/footer.php"); ?>