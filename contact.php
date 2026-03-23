
<?php
include("config/db.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Car Repair</title>

<style>

/* ===== General ===== */
body{
margin:0;
font-family:Arial, Helvetica, sans-serif;
background:#f4f6f9;
color:#333;
}

h2{
color:#c00000;
}

a{
text-decoration:none;
}

/* ===== Header ===== */
header{
background:#004aad;
color:white;
padding:15px 30px;
display:flex;
justify-content:space-between;
align-items:center;
position:sticky;
top:0;
z-index:1000;
}

nav a{
color:white;
margin-left:20px;
font-weight:bold;
padding:6px 10px;
border-radius:5px;
transition:0.3s;
}

nav a:hover{
background:#c00000;
}

/* ===== Hero Section ===== */
.contact-hero{
background:linear-gradient(rgba(0,74,173,0.7),rgba(192,0,0,0.7)), url('assets/images/images/mix.jpeg');
background-size:cover;
background-position:center;
color:white;
text-align:center;
padding:120px 20px;
}

.contact-hero h1{
font-size:45px;
margin-bottom:10px;
}

.contact-hero p{
font-size:18px;
}

/* ===== Contact Section ===== */

.contact-container{
max-width:1100px;
margin:auto;
padding:60px 20px;
display:flex;
gap:40px;
flex-wrap:wrap;
}

/* ===== Contact Form ===== */

.contact-form{
flex:1;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.15);
}

.contact-form h2{
margin-bottom:20px;
}

.contact-form input,
.contact-form textarea{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:5px;
font-size:16px;
}

.contact-form button{
background:#004aad;
color:white;
border:none;
padding:12px 25px;
font-size:16px;
border-radius:5px;
cursor:pointer;
transition:0.3s;
}

.contact-form button:hover{
background:#c00000;
}

/* ===== Contact Info ===== */

.contact-info{
flex:1;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.15);
}

.contact-info h2{
margin-bottom:20px;
}

.info-box{
margin-bottom:20px;
}

.info-box strong{
color:#004aad;
}

/* ===== WhatsApp Button ===== */

.whatsapp-btn{
display:inline-block;
margin-top:20px;
background:#25D366;
color:white;
padding:12px 25px;
border-radius:5px;
font-weight:bold;
transition:0.3s;
}

.whatsapp-btn:hover{
background:#128C7E;
}

/* ===== Map ===== */

.map{
width:100%;
height:400px;
margin-top:40px;
}

.map iframe{
width:100%;
height:100%;
border:none;
}

/* ===== Footer ===== */

footer{
background:#004aad;
color:white;
text-align:center;
padding:20px;
margin-top:40px;
}

/* ===== Responsive ===== */

@media(max-width:768px){

.contact-container{
flex-direction:column;
}

.contact-hero h1{
font-size:35px;
}

}

</style>
</head>

<body>

<header>

<h2>NCYMOTORS</h2>

<nav>
<a href="index.php">Home</a>
<a href="services.php">Services</a>
<a href="contact.php">Contact</a>
<a href="booking.php">Book</a>
</nav>

</header>


<!-- HERO -->

<section class="contact-hero">

<h1>Contact Us</h1>
<p>Need help with your vehicle? Our team is ready to assist you.</p>

</section>


<!-- CONTACT SECTION -->

<section class="contact-container">

<!-- FORM -->

<div class="contact-form">

<h2>Send Us a Message</h2>

<form id="contactForm">

<input type="text" placeholder="Your Name" required>

<input type="email" placeholder="Your Email" required>

<textarea rows="6" placeholder="Your Message"></textarea>

<button type="submit">Send Message</button>

</form>

</div>


<!-- CONTACT INFO -->

<div class="contact-info">

<h2>Our Information</h2>

<div class="info-box">
<strong>📍 Location:</strong>
<p>Bamenda, Cameroon</p>
</div>

<div class="info-box">
<strong>📞 Phone:</strong>
<p>+237 652352417</p>
</div>

<div class="info-box">
<strong>📧 Email:</strong>
<p>ncymoto@gmail.com</p>
</div>

<div class="info-box">
<strong>⏰ Working Hours:</strong>
<p>Mon - Sat : 8:00 AM - 6:00 PM</p>
</div>

<a href="https://wa.me/237123456789" target="_blank" class="whatsapp-btn">
Chat With Us on WhatsApp
</a>

</div>

</section>


<!-- MAP -->

<section class="map">

<iframe src="https://maps.google.com/maps?q=bamenda&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>

</section>


<footer>

<p>© 2026 NCYMOTORS</p>

</footer>


<script>

/* Simple contact form feedback */

document.getElementById("contactForm").addEventListener("submit", function(e){

e.preventDefault();

alert("Thank you! Your message has been sent.");

});

</script>

</body>
</html>