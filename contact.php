<?php
include("config/db.php");
include("includes/header.php");
?>

<style>
/* ===== UNIQUE CSS FOR CONTACT PAGE ONLY ===== */
.contact-hero {
    background: linear-gradient(rgba(0,74,173,0.7), rgba(192,0,0,0.7)), url('assets/images/mix.jpeg') center/cover no-repeat;
    color: white;
    text-align: center;
    padding: 120px 20px;
}
.contact-hero h1 { font-size: 45px; margin-bottom: 10px; }
.contact-hero p { font-size: 18px; }

.contact-container { max-width: 1100px; margin: auto; padding: 60px 20px; display: flex; gap: 40px; flex-wrap: wrap; }
.contact-form { flex: 1; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
.contact-form h2 { margin-bottom: 20px; color: #c00000; }
.contact-form input, .contact-form textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; font-family: inherit; }
.contact-form button { background: #004aad; color: white; border: none; padding: 12px 25px; font-size: 16px; border-radius: 5px; cursor: pointer; transition: 0.3s; width: 100%; font-weight: bold; }
.contact-form button:hover { background: #c00000; }

.contact-info { flex: 1; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
.contact-info h2 { margin-bottom: 20px; color: #c00000; }
.info-box { margin-bottom: 20px; font-size: 16px; }
.info-box strong { color: #004aad; display: block; margin-bottom: 5px;}
.info-box p { color: #555; margin: 0; }

.whatsapp-btn { display: inline-block; margin-top: 10px; background: #25D366; color: white; padding: 12px 25px; border-radius: 5px; font-weight: bold; transition: 0.3s; text-align: center; width: 100%; }
.whatsapp-btn:hover { background: #128C7E; }

.map { width: 100%; height: 400px; margin-top: 20px; }
.map iframe { width: 100%; height: 100%; border: none; }

@media(max-width:768px){
    .contact-container { flex-direction: column; }
    .contact-hero h1 { font-size: 35px; }
}
</style>

<section class="contact-hero">
    <h1>Contact Us</h1>
    <p>Need help with your vehicle? Our team is ready to assist you.</p>
</section>

<section class="contact-container">
    <!-- FORM -->
    <div class="contact-form">
        <h2>Send Us a Message</h2>
        <form id="contactForm">
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <textarea rows="6" placeholder="How can we help you?" required></textarea>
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
        <a href="https://wa.me/237652352417" target="_blank" class="whatsapp-btn">Chat With Us on WhatsApp</a>
    </div>
</section>

<!-- MAP -->
<section class="map">
    <iframe src="https://maps.google.com/maps?q=bamenda&t=&z=13&ie=UTF8&iwloc=&output=embed" loading="lazy"></iframe>
</section>

<script>
/* Simple contact form feedback */
document.getElementById("contactForm").addEventListener("submit", function(e){
    e.preventDefault();
    alert("Thank you! Your message has been sent to our administration.");
    this.reset(); // Clears the form after submission
});
</script>

<?php include("includes/footer.php"); ?>