<?php
// ===== Database Connection =====
include("config/db.php");

// ===== Include Header =====
include("includes/header.php");
?>

<style>
/* CSS UNIQUE TO THE HOME PAGE ONLY */
.hero{height:90vh;background:url("assets/images/car.jpeg") center/cover no-repeat;display:flex;align-items:center;justify-content:center;text-align:center;color:white;position:relative;}
.hero::before{content:"";position:absolute;width:100%;height:100%;background:rgba(0,0,0,0.65);}
.hero-content{position:relative;max-width:700px;animation:fadeDown 1.5s ease;}
.hero h1{font-size:50px;margin-bottom:20px;}
.hero p{font-size:20px;margin-bottom:30px;}
.hero button{padding:15px 40px;background:#fff;color:#c0392b;border:none;border-radius:40px;font-size:16px;font-weight:600;cursor:pointer;transition:0.4s;}
.hero button:hover{background:#c0392b;color:white;transform:scale(1.05);}
.about{padding:100px 80px;display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:60px;background:white;}
.about img{width:400px;max-width:100%;border-radius:20px;box-shadow:0 15px 40px rgba(0,0,0,0.15);}
.about-text{max-width:600px;}
.about-text h2{font-size:34px;color:#c0392b;margin-bottom:20px;}
.about-text p{line-height:1.7;}
.services{padding:100px 60px;text-align:center;background:#f9f9f9;}
.services h2{font-size:36px;color:#c0392b;margin-bottom:60px;}
.service-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:40px;}
.service-box{background:white;border-radius:20px;padding:25px;box-shadow:0 10px 30px rgba(0,0,0,0.08);transition:0.4s;}
.service-box:hover{transform:translateY(-12px);box-shadow:0 20px 45px rgba(0,0,0,0.15);}
.service-box img{width:100%;height:200px;object-fit:cover;border-radius:15px;margin-bottom:15px;}
.choose{background:linear-gradient(135deg,#00090f,#1a1a1a);color:white;padding:100px 60px;text-align:center;}
.choose h2{font-size:36px;margin-bottom:60px;}
.choose-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:40px;}
.choose-box{padding:30px;border-radius:20px;background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);transition:0.4s;}
.choose-box:hover{transform:translateY(-10px);background:#c0392b;}
@keyframes fadeDown{from{opacity:0; transform:translateY(-40px);}to{opacity:1; transform:translateY(0);}}
</style>

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to NCYMOTOR</h1>
        <p>Professional Car Repair Management System</p>
        <!-- Notice I linked the button to login instead of just doing nothing -->
        <button onclick="window.location.href='login.php'">Book Repair Service</button>
    </div>
</section>

<section class="about">
    <img src="assets/images/mix.jpeg">
    <div class="about-text">
        <h2>About NCYMOTOR</h2>
        <p>NCYMOTOR is an advanced online car repair management platform that allows customers to book repair services, receive mechanic diagnosis reports, and purchase genuine spare parts online.</p>
    </div>
</section>

<section class="services">
    <h2>Our Services</h2>
    <div class="service-container">
        <div class="service-box">
            <img src="assets/images/view.png">
            <h3>Online Booking</h3>
            <p>Book repair services anytime, anywhere.</p>
        </div>
        <div class="service-box">
            <img src="assets/images/fat.jpeg">
            <h3>Diagnosis</h3>
            <p>Professional car problem detection.</p>
        </div>
        <div class="service-box">
            <img src="assets/images/hit.jpeg">
            <h3>Spare Parts</h3>
            <p>Quality spare parts sales.</p>
        </div>
    </div>
</section>

<section class="choose">
    <h2>Why Choose NCYMOTOR?</h2>
    <div class="choose-container">
        <div class="choose-box">
            <h3>✔ Fast Service</h3>
            <p>Quick repair booking and processing.</p>
        </div>
        <div class="choose-box">
            <h3>✔ Expert Mechanics</h3>
            <p>Highly trained professionals.</p>
        </div>
        <div class="choose-box">
            <h3>✔ Quality Parts</h3>
            <p>Only genuine spare parts.</p>
        </div>
    </div>
</section>

<?php
// ===== Include Footer =====
include("includes/footer.php");
?>