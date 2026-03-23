<?php
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Services - Car Repair</title>
<style>
    /* ===== General ===== */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #bfdbee;
        color: #333;
    }

    a {text-decoration: none;}
    h2 {color: #c00;} /* Main red color for headings */

    /* ===== Header ===== */
    header {
        background: #cf2929; /* Blue header */
        color: white;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    header h1 {margin: 0; font-size: 24px;}
    nav a {
        color: white;
        margin-left: 20px;
        font-weight: bold;
        padding: 5px 10px;
        border-radius: 5px;
        transition: background 0.3s;
    }
    nav a:hover, nav a.active {
        background: #c00; /* Red hover */
    }

    /* ===== Hero ===== */
    .hero {
        background: linear-gradient(rgba(0,74,173,0.7), rgba(192,0,0,0.7)), url('assets/images/mix.jpeg') center/cover no-repeat;
        color: white;
        text-align: center;
        padding: 120px 20px;
    }
    .hero h2 {font-size: 48px; margin-bottom: 20px;}
    .hero p {font-size: 20px; margin-bottom: 30px;}
    .hero a {
        background: #c00;
        color: white;
        padding: 15px 30px;
        font-size: 18px;
        border-radius: 5px;
        transition: background 0.3s;
    }
    .hero a:hover {background: #a00000;}

    /* ===== Services Section ===== */
    .services {padding: 60px 20px; max-width: 1200px; margin: auto;}
    .service {
        
        display: flex;
        background-color: #b0d1e7;
        align-items: center;
        margin-bottom: 60px;
        flex-wrap: wrap;
    }
    .service:nth-child(even) {flex-direction: row-reverse;}
    .service img {
        width: 500px;
        max-width: 100%;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .service-content {
        flex: 1;
        padding: 20px;
    }
    .service-content h3 {font-size: 28px; margin-bottom: 15px; color: #004aad;} /* Blue for service title */
    .service-content p {font-size: 18px; line-height: 1.6;}

    /* ===== How it Works ===== */
    .how-it-works {
        background: #19191a;
        color: white;
        padding: 60px 20px;
        text-align: center;
    }
    .how-it-works ol {
        max-width: 700px;
        margin: auto;
        text-align: left;
        font-size: 18px;
    }
    .how-it-works li {margin-bottom: 15px;}

    /* ===== Inventory ===== */
    .inventory {
        padding: 60px 20px;
        max-width: 800px;
        margin: auto;
        text-align: center;
        font-size: 18px;
        color: #b9cab7;
    
    }

    /* ===== WhatsApp Button ===== */
    .contact-cta {
        padding: 60px 20px;
        text-align: center;
        background: #1a1919;
        color: white;
    }
    .contact-cta a.whatsapp-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 15px 35px;
        background: #128C7E;
        color: white;
        font-weight: bold;
        border-radius: 5px;
        font-size: 20px;
        transition: background 0.3s;
    }
    .contact-cta a.whatsapp-btn:hover {background: #075E54;}

    /* ===== Footer ===== */
    footer {
        text-align: center;
        padding: 20px;
        background: #c41c1c;
        color: white;
    }

    /* ===== Responsive ===== */
    @media(max-width:768px) {
        .service {flex-direction: column !important;}
        .service img {margin-bottom: 20px;}
    }
</style>
</head>
<body>

<header>
    <h1>NCYMOTORS</h1>
    <nav>
        <a href="index.php ">Home</a>
        <a href="sevices.php" class="active">Services</a>
        <a href="booking.php">Book Now</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <h2>Top Quality Car Services</h2>
    <p>Your car deserves the best care. Book with trusted mechanics today!</p>
    <a href="booking.html">Book a Service</a>
</section>

<!-- Services Section -->
<section class="services">
    <div class="service">
        <img src="assets/images/fat.jpeg" alt="Engine Repair">
        <div class="service-content">
            <h3><b><i>Engine Repair</i></b></h3>
            <p>Full engine diagnostics and repairs by certified mechanics. Ensure your engine runs smoothly and efficiently.</p>
        </div>
    </div>

    <div class="service">
        <img src="assets/images/hit.jpeg" alt="Tire Replacement">
        <div class="service-content">
            <h3><b><i>Tire Replacement</i></b></h3>
            <p>High-quality tire installation and balancing services. Stay safe on the road with perfectly fitted tires.</p>
        </div>
    </div>

    <div class="service">
        <img src="assets/images/sit.jpeg" alt="Oil & Fluids">
        <div class="service-content">
            <h3><b><i>Oil & Fluids</i></b></h3>
            <p>Regular oil changes and fluid top-ups for smooth vehicle performance and longevity.</p>
        </div>
    </div>

    <div class="service">
        <img src="assets/images/mix.jpeg" alt="Full Inspection">
        <div class="service-content">
            <h3><b><i>Full Inspection</i></b></h3>
            <p>Comprehensive vehicle check to ensure safety, reliability, and peace of mind for every journey.</p>
        </div>
    </div>
</section>

<!-- How it Works -->
<section class="how-it-works">
    <h2><b><i>How Our Website Works</i></b></h2>
    <ol>
        <li>Register or login as a user.</li>
        <li>Select your car and service type.</li>
        <li>Choose a mechanic and booking time.</li>
        <li>Receive confirmation via WhatsApp and email.</li>
    </ol>
</section>

<!-- Inventory Section -->
<section class="inventory">
    <h2><b><i>Inventory</i></b></h2>
    <p>We keep spare parts, tires, and fluids in stock to serve you faster. No long waits for repairs!</p>
</section>

<!-- WhatsApp Button -->
<section class="contact-cta">
    <h2><b><i>Have Questions?</i></b></h2>
    <p>Send us a message on WhatsApp and our support team will assist you immediately!</p>
    <a href="https://wa.me/237652352417" target="_blank" class="whatsapp-btn">Message on WhatsApp</a>
</section>

<footer>
    <p>© 2026 NCYMOTORS</p>
</footer>

</body>
</html>