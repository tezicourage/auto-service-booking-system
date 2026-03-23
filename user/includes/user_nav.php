<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Import Poppins Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-red: #c0392b;
        --secondary-red: #e74c3c;
        --dark-blue: #004aad;
        --font-main: 'Poppins', sans-serif;
    }

    body { margin: 0; font-family: var(--font-main); background-color: #f4f6f9; }

    /* --- RESPONSIVE HEADER --- */
    .user-header {
        background: linear-gradient(90deg, var(--primary-red), var(--secondary-red));
        padding: 15px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .user-header h2 { font-weight: 700; letter-spacing: 0.5px; margin: 0; font-size: 20px; }
    
    .nav-links { display: flex; gap: 20px; align-items: center; }
    
    .nav-links a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        font-size: 13px;
        padding: 8px 12px;
        border-radius: 6px;
        transition: 0.3s;
    }

    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.active { background: white; color: var(--primary-red); }

    .btn-logout-nav {
        border: 1px solid white;
    }

    /* --- MOBILE MENU ICON (Hidden on Desktop) --- */
    .menu-toggle {
        display: none;
        font-size: 24px;
        cursor: pointer;
    }

    /* --- RESPONSIVENESS --- */
    @media (max-width: 850px) {
        .nav-links {
            display: none; /* We hide links on mobile by default */
            flex-direction: column;
            position: absolute;
            top: 60px;
            left: 0;
            width: 100%;
            background: var(--primary-red);
            padding: 20px 0;
            box-shadow: 0 10px 10px rgba(0,0,0,0.1);
        }
        .nav-links.active { display: flex; }
        .menu-toggle { display: block; }
        .user-header { padding: 15px 20px; }
    }
</style>

<header class="user-header">
    <a href="dashboard.php" style="color:white; text-decoration:none;"><h2>NCYMOTORS Portal</h2></a>
    
    <!-- Mobile Toggle Icon -->
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <nav class="nav-links" id="navLinks">
        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a>
        <a href="book_repair.php" class="<?php echo ($current_page == 'book_repair.php') ? 'active' : ''; ?>">Book Repair</a>
        <a href="my_bookings.php" class="<?php echo ($current_page == 'my_bookings.php') ? 'active' : ''; ?>">History</a>
        <a href="../inventory.php">Parts Store</a>
        <a href="../logout.php" class="btn-logout-nav">Sign Out</a>
    </nav>
</header>

<script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}
</script>