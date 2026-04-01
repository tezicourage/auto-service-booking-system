<style>
    /* ==========================================
       REUSABLE FOOTER CSS
       ========================================== */
    :root {
        --footer-bg: #1a1a1a;
        --footer-text: #bdc3c7;
        --footer-white: #ffffff;
        --accent-red: #c0392b;
    }

    .main-footer {
        background-color: var(--footer-bg);
        color: var(--footer-text);
        padding: 60px 8% 20px 8%;
        margin-top: 50px;
        font-size: 14px;
    }

    .footer-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .footer-section h3, .footer-section h4 {
        color: var(--footer-white);
        margin-bottom: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .footer-section p {
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
    }

    .footer-section ul li {
        margin-bottom: 10px;
    }

    .footer-section ul li a {
        color: var(--footer-text);
        text-decoration: none;
        transition: 0.3s;
    }

    .footer-section ul li a:hover {
        color: var(--accent-red);
        padding-left: 5px;
    }

    /* Contact Info Icons/Text */
    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    /* Bottom Bar */
    .footer-bottom {
        border-top: 1px solid #333;
        margin-top: 40px;
        padding-top: 20px;
        text-align: center;
        font-size: 13px;
    }

    /* ==========================================
       RESPONSIVENESS
       ========================================== */
    @media (max-width: 768px) {
        .main-footer {
            padding: 40px 5% 20px 5%;
            text-align: center;
        }

        .contact-item {
            justify-content: center;
        }

        .footer-section ul li a:hover {
            padding-left: 0; /* Disable horizontal shift on mobile */
        }
    }
</style>

<footer class="main-footer">
    <div class="footer-container">
        
        <!-- Section 1: Branding -->
        <div class="footer-section">
            <h3>NCYMOTORS</h3>
            <p>Your trusted partner for professional car repairs and maintenance in Bamenda. We combine modern technology with expert mechanical skills.</p>
        </div>

        <!-- Section 2: Quick Links -->
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Our Services</a></li>
                <li><a href="inventory.php">Spare Parts Store</a></li>
                <li><a href="contact.php">Contact Support</a></li>
            </ul>
        </div>

        <!-- Section 3: Reach Us -->
        <div class="footer-section">
            <h4>Reach Us</h4>
            <div class="contact-item">
                <span>📍</span>
                <p>Bamenda, North West Region, Cameroon</p>
            </div>
            <div class="contact-item">
                <span>📞</span>
                <p>+237 652 352 417</p>
            </div>
            <div class="contact-item">
                <span>✉️</span>
                <p>info@ncymotors.com</p>
            </div>
        </div>

    </div>

    <!-- The Copyright Bar -->
    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> <strong>NCYMOTORS Management System</strong> | All Rights Reserved.</p>
        <p style="font-size: 10px; margin-top: 5px; opacity: 0.5;">NCYMOTORS CARE FOR YOUR VEHICLE</p>
    </div>
</footer>

</body>
</html>