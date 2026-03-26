<?php
// Get the current page filename to handle active states
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Poppins Font Import -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* ==========================================
       REUSABLE DESIGN TOKENS
       ========================================== */
    :root {
        --primary-red: #c0392b;
        --secondary-red: #e74c3c;
        --dark-blue: #004aad;
        --white: #ffffff;
        --transition: all 0.3s ease;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    /* --- NAV CONTAINER --- */
    .mech-header {
        background: linear-gradient(90deg, var(--primary-red), var(--secondary-red));
        padding: 0 5%;
        height: 70px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: var(--white);
        position: sticky;
        top: 0;
        z-index: 2000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-family: 'Poppins', sans-serif;
    }

    .mech-header h2 { 
        font-weight: 700; 
        letter-spacing: 1px; 
        font-size: 20px; 
    }

    /* --- NAV LINKS --- */
    .mech-nav-links {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .mech-nav-links a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        font-weight: 500;
        font-size: 13px;
        padding: 8px 15px;
        border-radius: 6px;
        transition: var(--transition);
        white-space: nowrap;
    }

    .mech-nav-links a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: var(--white);
    }

    /* Active State Logic */
    .mech-nav-links a.active {
        background: var(--white);
        color: var(--primary-red);
        font-weight: 700;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .btn-logout {
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    /* --- HAMBURGER MENU --- */
    .mech-hamburger {
        display: none;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
    }

    .mech-hamburger span {
        width: 25px;
        height: 3px;
        background-color: var(--white);
        border-radius: 2px;
        transition: var(--transition);
    }

    /* ==========================================
       RESPONSIVENESS (MOBILE VIEW)
       ========================================== */
    @media (max-width: 850px) {
        .mech-hamburger {
            display: flex;
        }

        .mech-nav-links {
            position: absolute;
            top: 70px;
            left: -100%; /* Hidden off-screen */
            width: 100%;
            height: calc(100vh - 70px);
            background: var(--primary-red);
            flex-direction: column;
            padding: 30px 0;
            transition: 0.4s ease-in-out;
            gap: 10px;
        }

        .mech-nav-links.active {
            left: 0; /* Slide in */
        }

        .mech-nav-links a {
            font-size: 16px;
            width: 80%;
            text-align: center;
            padding: 15px;
        }

        .mech-nav-links a.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
    }
</style>

<header class="mech-header">
    <a href="dashboard.php" style="color:white; text-decoration:none;">
        <h2>NCYMOTORS <span style="font-weight:300; opacity:0.8;">MECHANIC</span></h2>
    </a>

    <!-- Hamburger toggle for Mobile -->
    <div class="mech-hamburger" id="mech-toggle">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- Navigation Menu -->
    <nav class="mech-nav-links" id="mech-menu">
        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">🏠 Active Jobs</a>
        <a href="completed.php" class="<?php echo ($current_page == 'completed.php') ? 'active' : ''; ?>">📋 My History</a>
        <a href="../inventory.php">📦 Inventory</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </nav>
</header>

<script>
    // Logic to toggle the menu on mobile
    const toggleBtn = document.getElementById('mech-toggle');
    const navMenu = document.getElementById('mech-menu');

    toggleBtn.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        
        // Optional: Animate hamburger into an 'X'
        const spans = toggleBtn.getElementsByTagName('span');
        if(navMenu.classList.contains('active')) {
            spans[0].style.transform = "rotate(45deg) translate(5px, 5px)";
            spans[1].style.opacity = "0";
            spans[2].style.transform = "rotate(-45deg) translate(6px, -7px)";
        } else {
            spans[0].style.transform = "none";
            spans[1].style.opacity = "1";
            spans[2].style.transform = "none";
        }
    });
</script>