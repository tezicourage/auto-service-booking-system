
<?php
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>About Us - WhiteGarage</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* Google Font */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins', sans-serif;
    background:#f4f6f9;
    color:#333;
    overflow-x:hidden;
}

/* Smooth scroll */
html{
    scroll-behavior:smooth;
}

/* HEADER */
header{
    background:linear-gradient(90deg,#c0392b,#e74c3c);
    color:white;
    padding:18px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
}

header h2{
    font-weight:700;
    letter-spacing:1px;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:30px;
    font-weight:500;
    position:relative;
}

nav a::after{
    content:"";
    position:absolute;
    width:0%;
    height:2px;
    background:white;
    left:0;
    bottom:-5px;
    transition:0.3s;
}

nav a:hover::after{
    width:100%;
}

/* HERO SECTION */
.hero{
    position:relative;
    background:url("assets/images/red.jpeg") center/cover no-repeat;
    height:500px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
}

.hero::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
}

.hero h1{
    position:relative;
    font-size:48px;
    animation:fadeDown 1.5s ease;
}

/* ABOUT SECTION */
.about-section{
    padding:100px 80px;
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:60px;
    background:white;
}

.about-img{
    flex:1;
    animation:slideLeft 1.5s ease;
}

.about-img img{
    width:100%;
    height:420px;
    object-fit:cover;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

.about-text{
    flex:1;
    animation:slideRight 1.5s ease;
}

.about-text h2{
    font-size:34px;
    color:#c0392b;
    margin-bottom:20px;
}

.about-text p{
    margin-bottom:18px;
    line-height:1.7;
}

/* STATS */
.stats{
    display:flex;
    gap:25px;
    margin-top:30px;
    flex-wrap:wrap;
}

.stat-box{
    background:#fff;
    padding:30px;
    border-radius:12px;
    flex:1;
    text-align:center;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
    transition:0.4s;
}

.stat-box:hover{
    transform:translateY(-10px);
    background:#c0392b;
    color:white;
}

.stat-box h3{
    font-size:32px;
    margin-bottom:5px;
}

/* SERVICES */
.services{
    padding:100px 80px;
    text-align:center;
    background:#f9f9f9;
}

.services h2{
    font-size:34px;
    color:#c0392b;
    margin-bottom:60px;
}

.service-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:40px;
}

.service-box{
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.4s;
    position:relative;
    overflow:hidden;
}

.service-box::before{
    content:"";
    position:absolute;
    width:100%;
    height:5px;
    background:#c0392b;
    top:0;
    left:0;
}

.service-box:hover{
    transform:translateY(-12px);
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

.service-box h3{
    margin-bottom:12px;
    color:#c0392b;
}

/* PROFESSIONAL BANNER */
.professional{
    background:url("assets/images/red.jpeg") center/cover no-repeat;
    height:300px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
    position:relative;
}

.professional::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.7);
}

.professional h2{
    position:relative;
    font-size:36px;
    animation:fadeUp 1.5s ease;
}

/* FOOTER */
footer{
    background:#111;
    color:white;
    text-align:center;
    padding:30px;
}

/* ANIMATIONS */
@keyframes fadeDown{
    from{opacity:0; transform:translateY(-40px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes slideLeft{
    from{opacity:0; transform:translateX(-80px);}
    to{opacity:1; transform:translateX(0);}
}

@keyframes slideRight{
    from{opacity:0; transform:translateX(80px);}
    to{opacity:1; transform:translateX(0);}
}

/* RESPONSIVE */
@media(max-width:768px){
    .about-section{
        flex-direction:column;
        padding:60px 30px;
    }
    .services{
        padding:60px 30px;
    }
    .hero h1{
        font-size:32px;
        padding:0 20px;
    }
}

</style>
</head>

<body>

<header>
    <h2>NYCMOTORS</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="hero">
    <h1>We Are Qualified & Professional</h1>
</section>

<section class="about-section">
    <div class="about-img">
        <img src="assets/images/red.jpeg">
    </div>

    <div class="about-text">
        <h2>Who We Are</h2>
        <p>NYCMOTORS has over 25 years of experience in auto repair and maintenance.</p>
        <p>We also train young mechanics with modern automotive technology.</p>

        <div class="stats">
            <div class="stat-box">
                <h3>25+</h3>
                <p>Years Experience</p>
            </div>
            <div class="stat-box">
                <h3>500+</h3>
                <p>Cars Repaired</p>
            </div>
            <div class="stat-box">
                <h3>50+</h3>
                <p>Mechanics Trained</p>
            </div>
            <div class="stat-box">
                <h3>50+</h3>
                <p>spare parts for sale</p>
            </div>
        </div>
    </div>
</section>

<section class="services">
    <h2>Auto Repair Services</h2>

    <div class="service-grid">
        <div class="service-box">
            <h3>Engine Diagnostics</h3>
            <p>Advanced engine scanning tools.</p>
        </div>
        <div class="service-box">
            <h3>Brake Repair</h3>
            <p>Professional brake inspection.</p>
        </div>
        <div class="service-box">
            <h3>Suspension Service</h3>
            <p>Complete suspension maintenance.</p>
        </div>
        <div class="service-box">
            <h3>Tyre Replacement</h3>
            <p>Wheel alignment & balancing.</p>
        </div>
        <div class="service-box">
            <h3>Battery Service</h3>
            <p>Battery testing and installation.</p>
        </div>
        <div class="service-box">
            <h3>Mechanic Training</h3>
            <p>Hands-on automotive training.</p>
        </div>
    </div>
</section>

<section class="professional">
    <h2>Qualified & Experienced Auto Professionals</h2>
</section>

<footer>
    © 2026 NYCMOTORS | All Rights Reserved
</footer>

</body>
</html>