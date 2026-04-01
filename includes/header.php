<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Step 1: Detect current page for the "Active" highlight
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NCYMOTORS - Car Repair Management</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Step 2: Link to Master Stylesheet -->
    <link rel="stylesheet" href="assets/css/global.css">
    
    <style>
        /* Header-specific styling using Global Variables */
        header {
            background: linear-gradient(90deg, var(--primary-red), var(--secondary-red));
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-white);
            position: sticky;
            top: 0;
            z-index: 2000;
            box-shadow: var(--shadow);
        }

        .logo h2 {
            font-weight: 700;
            letter-spacing: 1px;
            margin: 0;
            font-size: 24px;
            color: var(--text-white);
        }

        /* Nav Menu */
        .nav-menu {
            display: flex;
            align-items: center;
            list-style: none;
        }

        .nav-menu a {
            color: rgba(255, 255, 255, 0.8);
            margin-left: 25px;
            font-weight: 500;
            font-size: 15px;
            position: relative;
            padding: 5px 0;
            transition: var(--transition);
        }

        /* Hover & Active States */
        .nav-menu a:hover, 
        .nav-menu a.active {
            color: var(--text-white);
        }

        .nav-menu a::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            background: var(--text-white);
            left: 0;
            bottom: -2px;
            transition: var(--transition);
        }

        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 100%;
        }

        /* Portal Button Styling */
        .btn-portal {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px !important;
            border-radius: var(--radius-md);
            margin-left: 25px;
        }
        
        .btn-portal:hover,
        .btn-portal.active-btn {
            background: var(--text-white) !important;
            color: var(--primary-red) !important;
        }

        /* Hamburger Menu Icon */
        .hamburger {
            display: none;
            cursor: pointer;
            flex-direction: column;
            gap: 5px;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: var(--text-white);
            border-radius: 2px;
            transition: var(--transition);
        }

        /* ==========================================
           RESPONSIVE BREAKPOINTS
           ========================================== */
        @media (max-width: 992px) {
            header { padding: 15px 5%; }
            .hamburger { display: flex; }

            .nav-menu {
                position: absolute;
                top: 100%;
                left: -100%; 
                flex-direction: column;
                background: var(--primary-red);
                width: 100%;
                height: 100vh;
                text-align: center;
                transition: 0.5s;
                padding-top: 50px;
                box-shadow: 0 10px 10px rgba(0,0,0,0.1);
            }

            .nav-menu.active { left: 0; }

            .nav-menu a {
                margin: 15px 0;
                font-size: 18px;
                display: block;
            }

            .nav-menu a::after { display: none; } /* Hide underline on mobile */

            .nav-menu a.active {
                background: rgba(255, 255, 255, 0.1);
                width: 80%;
                border-radius: var(--radius-md);
                padding: 10px;
            }

            .btn-portal {
                width: 80%;
                margin: 15px auto !important;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" style="text-decoration:none;">
        <div class="logo"><h2>NCYMOTORS</h2></div>
    </a>

    <div class="hamburger" id="mobile-menu">
        <span></span><span></span><span></span>
    </div>

    <nav class="nav-menu" id="nav-list">
        <!-- ternary operator checks if current_page matches link to add 'active' class -->
        <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
        <a href="about.php" class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
        <a href="services.php" class="<?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a>
        <a href="inventory.php" class="<?php echo ($current_page == 'inventory.php') ? 'active' : ''; ?>">Inventory</a>
        <a href="contact.php" class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php 
               // Determine Dashboard URL and check if it's the current location
               $dash_url = "login.php"; 
               $is_dash_active = (strpos($_SERVER['REQUEST_URI'], 'dashboard.php') !== false);

               if($_SESSION['user_role'] == 'admin') $dash_url = "admin/dashboard.php";
               elseif($_SESSION['user_role'] == 'mechanic') $dash_url = "mechanic/dashboard.php";
               elseif($_SESSION['user_role'] == 'user') $dash_url = "user/dashboard.php";
            ?>
            <a href="<?php echo $dash_url; ?>" class="btn-portal <?php echo ($is_dash_active) ? 'active-btn' : ''; ?>" style="color: yellow;">Dashboard</a>
        <?php else: ?>
            <a href="login.php" class="btn-portal <?php echo ($current_page == 'login.php') ? 'active-btn' : ''; ?>">Login</a>
        <?php endif; ?>
    </nav>
</header>

<script>
    const menu = document.querySelector('#mobile-menu');
    const menuLinks = document.querySelector('#nav-list');

    menu.addEventListener('click', function() {
        menuLinks.classList.toggle('active');
    });
</script>