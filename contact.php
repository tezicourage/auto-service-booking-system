<?php
include("config/db.php");
include("includes/header.php");
?>

<style>
/* ==========================================
   REUSABLE DESIGN SYSTEM (Shared Variables)
   ========================================== */
:root {
    --primary-red: #c0392b;
    --secondary-red: #e74c3c;
    --primary-blue: #004aad;
    --white: #ffffff;
    --text-dark: #333;
    --text-muted: #666;
    --bg-light: #f4f6f9;
    --shadow: 0 10px 30px rgba(0,0,0,0.08);
    --radius: 15px;
    --transition: all 0.3s ease;
}

body {
    background-color: var(--bg-light);
    color: var(--text-dark);
}

/* ==========================================
   HERO SECTION
   ========================================== */
.contact-hero {
    background: linear-gradient(rgba(0, 74, 173, 0.7), rgba(192, 0, 0, 0.7)), url('assets/images/mix.jpeg') center/cover no-repeat fixed;
    color: var(--white);
    text-align: center;
    padding: 120px 20px;
}

.contact-hero h1 { 
    font-size: clamp(32px, 5vw, 48px); 
    margin-bottom: 10px; 
    font-weight: 700;
}

.contact-hero p { 
    font-size: 18px; 
    opacity: 0.9;
}

/* ==========================================
   CONTACT CONTENT GRID
   ========================================== */
.contact-wrapper {
    max-width: 1200px;
    margin: -50px auto 50px; /* Overlap the hero slightly */
    padding: 0 20px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
}

.contact-card {
    background: var(--white);
    padding: 40px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.contact-card h2 {
    margin-bottom: 25px;
    color: var(--primary-red);
    font-size: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* --- FORM STYLING --- */
.contact-form input, 
.contact-form textarea {
    width: 100%;
    padding: 14px;
    margin-bottom: 15px;
    border: 2px solid #eee;
    border-radius: 8px;
    font-size: 15px;
    font-family: inherit;
    box-sizing: border-box;
    transition: var(--transition);
}

.contact-form input:focus, 
.contact-form textarea:focus {
    outline: none;
    border-color: var(--primary-blue);
    background: #fdfdfd;
}

.btn-send {
    background: var(--primary-blue);
    color: var(--white);
    border: none;
    padding: 15px 30px;
    font-size: 16px;
    font-weight: 700;
    border-radius: 8px;
    cursor: pointer;
    transition: var(--transition);
    width: 100%;
}

.btn-send:hover {
    background: var(--primary-red);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(192, 0, 0, 0.2);
}

/* --- INFO SECTION --- */
.info-item {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
}

.info-icon {
    font-size: 20px;
    color: var(--primary-red);
    background: #fff0f0;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    flex-shrink: 0;
}

.info-content strong {
    display: block;
    color: var(--primary-blue);
    font-size: 14px;
    text-transform: uppercase;
    margin-bottom: 3px;
}

.info-content p {
    margin: 0;
    color: var(--text-muted);
    font-size: 15px;
}

.whatsapp-card-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #25D366;
    color: white;
    padding: 15px;
    border-radius: 8px;
    font-weight: 700;
    text-decoration: none;
    transition: var(--transition);
    margin-top: 20px;
}

.whatsapp-card-btn:hover {
    background: #128C7E;
    transform: scale(1.02);
}

/* ==========================================
   MAP SECTION
   ========================================== */
.map-container {
    width: 100%;
    height: 450px;
    margin-top: 50px;
    filter: grayscale(0.2);
}

.map-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* ==========================================
   RESPONSIVENESS
   ========================================== */
@media (max-width: 768px) {
    .contact-wrapper {
        margin-top: 20px;
        grid-template-columns: 1fr;
    }
    .contact-hero {
        padding: 80px 20px;
    }
    .contact-card {
        padding: 25px;
    }
}
</style>

<!-- HERO SECTION -->
<section class="contact-hero">
    <h1>Get In Touch</h1>
    <p>Have questions about your vehicle? Our experts are here to help.</p>
</section>

<!-- MAIN CONTENT -->
<section class="contact-wrapper">
    
    <!-- CONTACT FORM CARD -->
    <div class="contact-card">
        <h2>📩 Send a Message</h2>
        <form id="contactForm" class="contact-form">
            <input type="text" placeholder="Your Full Name" required>
            <input type="email" placeholder="Your Email Address" required>
            <textarea rows="5" placeholder="How can we assist you today?" required></textarea>
            <button type="submit" class="btn-send">Send Message</button>
        </form>
    </div>

    <!-- CONTACT INFO CARD -->
    <div class="contact-card">
        <h2>📍 Workshop Info</h2>
        
        <div class="info-item">
            <div class="info-icon">🏢</div>
            <div class="info-content">
                <strong>Our Location</strong>
                <p>Bamenda, North West Region, Cameroon</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">📞</div>
            <div class="info-content">
                <strong>Phone Number</strong>
                <p>+237 652 352 417</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">✉️</div>
            <div class="info-content">
                <strong>Email Address</strong>
                <p>ncymoto@gmail.com</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">⏰</div>
            <div class="info-content">
                <strong>Working Hours</strong>
                <p>Mon - Sat: 8:00 AM - 6:00 PM</p>
            </div>
        </div>

        <a href="https://wa.me/237652352417" target="_blank" class="whatsapp-card-btn">
            Chat with Us on WhatsApp
        </a>
    </div>

</section>

<!-- FULL WIDTH MAP -->
<section class="map-container">
    <iframe src="https://maps.google.com/maps?q=bamenda&t=&z=14&ie=UTF8&iwloc=&output=embed" loading="lazy"></iframe>
</section>

<script>
/* Simple contact form feedback */
document.getElementById("contactForm").addEventListener("submit", function(e){
    e.preventDefault();
    alert("Thank you! Your message has been sent to NCYMOTORS administration.");
    this.reset();
});
</script>

<?php include("includes/footer.php"); ?>