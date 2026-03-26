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
    --white: #ffffff;
    --text-dark: #333;
    --text-muted: #666;
    --bg-light: #f4f6f9;
    --shadow: 0 10px 30px rgba(0,0,0,0.1);
    --radius: 15px;
    --transition: all 0.5s ease;
}

/* --- Global Section Helpers --- */
.section-padding { padding: 80px 10%; }
.container { max-width: 1200px; margin: 0 auto; }

/* ==========================================
   HERO SECTION
   ========================================== */
.hero-about {
    position: relative;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url("assets/images/red.jpeg") center/cover no-repeat fixed;
    height: 60vh;
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: var(--white);
}

.hero-about h1 {
    font-size: clamp(32px, 5vw, 48px);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    animation: fadeDown 1s ease-out;
}

/* ==========================================
   ABOUT CONTENT (IMAGE & TEXT)
   ========================================== */
.about-flex {
    display: flex;
    align-items: center;
    gap: 60px;
    flex-wrap: wrap;
}

.about-img {
    flex: 1;
    min-width: 300px;
    animation: slideLeft 1s ease;
}

.about-img img {
    width: 100%;
    height: auto;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    display: block;
}

.about-text {
    flex: 1;
    min-width: 300px;
    animation: slideRight 1s ease;
}

.about-text h2 {
    font-size: 32px;
    color: var(--primary-red);
    margin-bottom: 20px;
    position: relative;
}

.about-text p {
    color: var(--text-muted);
    margin-bottom: 20px;
    line-height: 1.8;
}

/* ==========================================
   STATS GRID
   ========================================== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

.stat-box {
    background: var(--white);
    padding: 30px 20px;
    border-radius: var(--radius);
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: var(--transition);
}

.stat-box:hover {
    transform: translateY(-10px);
    background: var(--primary-red);
    color: var(--white);
}

.stat-box h3 { font-size: 32px; margin-bottom: 5px; }
.stat-box p { font-size: 13px; font-weight: 500; text-transform: uppercase; }

/* ==========================================
   SERVICES GRID
   ========================================== */
.services-bg { background: #f9f9f9; }

.service-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.service-card {
    background: var(--white);
    padding: 40px 30px;
    border-radius: var(--radius);
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    transition: var(--transition);
    border-top: 4px solid var(--primary-red);
    text-align: center;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow);
}

.service-card h3 { color: var(--primary-red); margin-bottom: 15px; font-size: 20px; }
.service-card p { color: var(--text-muted); font-size: 14px; }

/* ==========================================
   PROFESSIONAL BANNER (CTA)
   ========================================== */
.professional-banner {
    background: linear-gradient(rgba(192, 57, 43, 0.9), rgba(192, 57, 43, 0.9)), url("assets/images/red.jpeg") center/cover no-repeat fixed;
    padding: 100px 20px;
    text-align: center;
    color: var(--white);
}

.professional-banner h2 {
    font-size: clamp(24px, 4vw, 36px);
    font-weight: 600;
}

/* ==========================================
   ANIMATIONS & RESPONSIVENESS
   ========================================== */
@keyframes fadeDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
@keyframes slideLeft { from { opacity: 0; transform: translateX(-50px); } to { opacity: 1; transform: translateX(0); } }
@keyframes slideRight { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }

@media (max-width: 992px) {
    .section-padding { padding: 60px 5%; }
    .about-flex { gap: 40px; }
}

@media (max-width: 768px) {
    .hero-about { height: 40vh; }
    .stat-box { padding: 20px 10px; }
    .about-text { text-align: center; }
}
</style>

<!-- HERO -->
<section class="hero-about">
    <h1>We Are Qualified & Professional</h1>
</section>

<!-- MAIN CONTENT -->
<section class="section-padding bg-white">
    <div class="container about-flex">
        <div class="about-img">
            <img src="assets/images/red.jpeg" alt="About NCYMOTORS">
        </div>

        <div class="about-text">
            <h2>Who We Are</h2>
            <p>NCYMOTORS has over 25 years of experience in providing top-tier auto repair and maintenance services. We pride ourselves on precision, transparency, and technical excellence.</p>
            <p>Beyond repairs, we are dedicated to the future of the industry, training the next generation of mechanics using modern automotive diagnostic technologies.</p>

            <div class="stats-grid">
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
                    <p>Technicians</p>
                </div>
                <div class="stat-box">
                    <h3>100%</h3>
                    <p>Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="section-padding services-bg">
    <div class="container">
        <div style="text-align:center; margin-bottom: 50px;">
            <h2 style="font-size:32px; color:var(--primary-red);">Auto Repair Services</h2>
            <p style="color:var(--text-muted);">Specialized care for every vehicle that enters our workshop.</p>
        </div>
        
        <div class="service-grid">
            <div class="service-card">
                <h3>Engine Diagnostics</h3>
                <p>Advanced electronic scanning and pinpoint problem detection.</p>
            </div>
            <div class="service-card">
                <h3>Brake Systems</h3>
                <p>Comprehensive inspection and replacement of pads, discs, and fluid.</p>
            </div>
            <div class="service-card">
                <h3>Suspension Service</h3>
                <p>Complete maintenance of shocks and struts for a smooth ride.</p>
            </div>
            <div class="service-card">
                <h3>Tire Management</h3>
                <p>Professional wheel alignment, balancing, and tire replacements.</p>
            </div>
            <div class="service-card">
                <h3>Battery Care</h3>
                <p>Full battery testing, charging, and premium brand installations.</p>
            </div>
            <div class="service-card">
                <h3>Mechanical Training</h3>
                <p>Hands-on internships and masterclasses for aspiring mechanics.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="professional-banner">
    <div class="container">
        <h2>Qualified & Experienced Auto Professionals at Your Service</h2>
        <p style="margin-top:20px; opacity:0.9;">Visit our workshop in Bamenda today for a free diagnostic consultation.</p>
    </div>
</section>

<?php include("includes/footer.php"); ?>