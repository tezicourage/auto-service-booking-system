<?php
// ===== Database Connection =====
$host = "localhost";
$user = "root";
$password = "";
$database = "garage";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Connection successful
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NCYMOTOR Car Repair Management System</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
/* ===== GLOBAL ===== */
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins', sans-serif;background:#f4f6f9;color:#333;overflow-x:hidden;}
html{scroll-behavior:smooth;}
/* ===== HEADER ===== */
header{background:linear-gradient(90deg,#c0392b,#e74c3c);padding:18px 60px;display:flex;justify-content:space-between;align-items:center;color:white;position:sticky;top:0;z-index:1000;}
header h2{font-weight:700;letter-spacing:1px;}
nav a{color:white;text-decoration:none;margin-left:30px;font-weight:500;position:relative;}
nav a::after{content:"";position:absolute;width:0%;height:2px;background:white;left:0;bottom:-6px;transition:0.3s;}
nav a:hover::after{width:100%;}
/* ===== HERO ===== */
.hero{height:90vh;background:url("assets/images/car.jpeg") center/cover no-repeat;display:flex;align-items:center;justify-content:center;text-align:center;color:white;position:relative;}
.hero::before{content:"";position:absolute;width:100%;height:100%;background:rgba(0,0,0,0.65);}
.hero-content{position:relative;max-width:700px;animation:fadeDown 1.5s ease;}
.hero h1{font-size:50px;margin-bottom:20px;}
.hero p{font-size:20px;margin-bottom:30px;}
.hero button{padding:15px 40px;background:#fff;color:#c0392b;border:none;border-radius:40px;font-size:16px;font-weight:600;cursor:pointer;transition:0.4s;}
.hero button:hover{background:#c0392b;color:white;transform:scale(1.05);}
/* ===== ABOUT ===== */
.about{padding:100px 80px;display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:60px;background:white;}
.about img{width:400px;max-width:100%;border-radius:20px;box-shadow:0 15px 40px rgba(0,0,0,0.15);animation:slideLeft 1.2s ease;}
.about-text{max-width:600px;animation:slideRight 1.2s ease;}
.about-text h2{font-size:34px;color:#c0392b;margin-bottom:20px;}
.about-text p{line-height:1.7;}
/* ===== SERVICES ===== */
.services{padding:100px 60px;text-align:center;background:#f9f9f9;}
.services h2{font-size:36px;color:#c0392b;margin-bottom:60px;}
.service-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:40px;}
.service-box{background:white;border-radius:20px;padding:25px;box-shadow:0 10px 30px rgba(0,0,0,0.08);transition:0.4s;}
.service-box:hover{transform:translateY(-12px);box-shadow:0 20px 45px rgba(0,0,0,0.15);}
.service-box img{width:100%;height:200px;object-fit:cover;border-radius:15px;margin-bottom:15px;}
/* ===== WHY CHOOSE ===== */
.choose{background:linear-gradient(135deg,#00090f,#1a1a1a);color:white;padding:100px 60px;text-align:center;}
.choose h2{font-size:36px;margin-bottom:60px;}
.choose-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:40px;}
.choose-box{padding:30px;border-radius:20px;background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);transition:0.4s;}
.choose-box:hover{transform:translateY(-10px);background:#c0392b;}
/* ===== FOOTER ===== */
footer{background:#c0392b;color:white;text-align:center;padding:30px;}
/* ===== ANIMATIONS ===== */
@keyframes fadeDown{from{opacity:0; transform:translateY(-40px);}to{opacity:1; transform:translateY(0);}}
@keyframes slideLeft{from{opacity:0; transform:translateX(-60px);}to{opacity:1; transform:translateX(0);}}
@keyframes slideRight{from{opacity:0; transform:translateX(60px);}to{opacity:1; transform:translateX(0);}}
/* ===== RESPONSIVE ===== */
@media(max-width:992px){header{padding:15px 30px;}.about{padding:80px 40px;}}
@media(max-width:768px){header{flex-direction:column;}nav{margin-top:10px;}nav a{margin:10px;}.hero h1{font-size:32px;}.about{flex-direction:column;text-align:center;}.services{padding:70px 30px;}.choose{padding:70px 30px;}}
</style>
</head>

<body>

<header>
<h2>NCYMOTOR</h2>
<nav>
<a href="index.php">Home</a>
<a href="about.php">About</a>
<a href="services.php">Services</a>
<a href="contact.php">Contact</a>
<a href="login.php">Login</a>
<a href="inventory.php">Inventory</a>
</nav>
</header>

<section class="hero">
<div class="hero-content">
<h1>Welcome to NCYMOTOR</h1>
<p>Professional Car Repair Management System</p>
<button>Book Repair Service</button>
</div>
</section>

<section class="about">
<img src="assets/images/mix.jpeg">
<div class="about-text">
<h2>About NCYMOTOR</h2>
<p>
NCYMOTOR is an advanced online car repair management platform that allows customers to book repair services,
receive mechanic diagnosis reports, and purchase genuine spare parts online.
</p>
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

<footer>
© 2026 NCYMOTOR Management System
</footer>

</body>
</html>