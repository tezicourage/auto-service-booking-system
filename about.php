<?php
include("config/db.php");
include("includes/header.php");
?>

<style>
/* ===== UNIQUE CSS FOR ABOUT PAGE ONLY ===== */
.hero-about {
    position: relative;
    background: url("assets/images/red.jpeg") center/cover no-repeat;
    height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
}
.hero-about::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.65);
}
.hero-about h1 {
    position: relative;
    font-size: 48px;
    animation: fadeDown 1.5s ease;
}

.about-section {
    padding: 100px 80px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 60px;
    background: white;
}
.about-img { flex: 1; animation: slideLeft 1.5s ease; }
.about-img img { width: 100%; height: 420px; object-fit: cover; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
.about-text { flex: 1; animation: slideRight 1.5s ease; }
.about-text h2 { font-size: 34px; color: #c0392b; margin-bottom: 20px; }
.about-text p { margin-bottom: 18px; line-height: 1.7; }

.stats { display: flex; gap: 25px; margin-top: 30px; flex-wrap: wrap; }
.stat-box { background: #fff; padding: 30px; border-radius: 12px; flex: 1; text-align: center; box-shadow: 0 6px 20px rgba(0,0,0,0.08); transition: 0.4s; }
.stat-box:hover { transform: translateY(-10px); background: #c0392b; color: white; }
.stat-box h3 { font-size: 32px; margin-bottom: 5px; }

.services-about { padding: 100px 80px; text-align: center; background: #f9f9f9; }
.services-about h2 { font-size: 34px; color: #c0392b; margin-bottom: 60px; }
.service-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; }
.service-box-about { background: white; padding: 35px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.08); transition: 0.4s; position: relative; overflow: hidden; }
.service-box-about::before { content: ""; position: absolute; width: 100%; height: 5px; background: #c0392b; top: 0; left: 0; }
.service-box-about:hover { transform: translateY(-12px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
.service-box-about h3 { margin-bottom: 12px; color: #c0392b; }

.professional {
    background: url("assets/images/red.jpeg") center/cover no-repeat;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    position: relative;
}
.professional::before { content: ""; position: absolute; width: 100%; height: 100%; background: rgba(0,0,0,0.7); }
.professional h2 { position: relative; font-size: 36px; animation: fadeUp 1.5s ease; }

@keyframes fadeDown{ from{opacity:0; transform:translateY(-40px);} to{opacity:1; transform:translateY(0);} }
@keyframes fadeUp{ from{opacity:0; transform:translateY(40px);} to{opacity:1; transform:translateY(0);} }
@keyframes slideLeft{ from{opacity:0; transform:translateX(-80px);} to{opacity:1; transform:translateX(0);} }
@keyframes slideRight{ from{opacity:0; transform:translateX(80px);} to{opacity:1; transform:translateX(0);} }

@media(max-width:768px){
    .about-section { flex-direction: column; padding: 60px 30px; }
    .services-about { padding: 60px 30px; }
    .hero-about h1 { font-size: 32px; padding: 0 20px; }
}
</style>

<section class="hero-about">
    <h1>We Are Qualified & Professional</h1>
</section>

<section class="about-section">
    <div class="about-img">
        <img src="assets/images/red.jpeg" alt="About NYCMOTORS">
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
                <p>Spare Parts for Sale</p>
            </div>
        </div>
    </div>
</section>

<section class="services-about">
    <h2>Auto Repair Services</h2>
    <div class="service-grid">
        <div class="service-box-about">
            <h3>Engine Diagnostics</h3>
            <p>Advanced engine scanning tools.</p>
        </div>
        <div class="service-box-about">
            <h3>Brake Repair</h3>
            <p>Professional brake inspection.</p>
        </div>
        <div class="service-box-about">
            <h3>Suspension Service</h3>
            <p>Complete suspension maintenance.</p>
        </div>
        <div class="service-box-about">
            <h3>Tyre Replacement</h3>
            <p>Wheel alignment & balancing.</p>
        </div>
        <div class="service-box-about">
            <h3>Battery Service</h3>
            <p>Battery testing and installation.</p>
        </div>
        <div class="service-box-about">
            <h3>Mechanic Training</h3>
            <p>Hands-on automotive training.</p>
        </div>
    </div>
</section>

<section class="professional">
    <h2>Qualified & Experienced Auto Professionals</h2>
</section>

<?php include("includes/footer.php"); ?>