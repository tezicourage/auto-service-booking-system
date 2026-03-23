<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NCYMOTORS - Car Repair Management</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE VARIABLES & RESET
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --secondary-red: #e74c3c;
            --bg-light: #f4f6f9;
            --text-dark: #333;
            --white: #ffffff;
            --transition: all 0.3s ease;
            --shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a { text-decoration: none; transition: var(--transition); }

        /* ==========================================
           RESPONSIVE NAVIGATION BAR
           ========================================== */
        header {
            background: linear-gradient(90deg, var(--primary-red), var(--secondary-red));
            padding: 15px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--white);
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
        }

        /* Nav Menu Container */
        .nav-menu {
            display: flex;
            align-items: center;
            list-style: none;
        }

        .nav-menu a {
            color: var(--white);
            margin-left: 25px;
            font-weight: 500;
            font-size: 15px;
            position: relative;
            padding: 5px 0;
        }

        /* Hover Effect */
        .nav-menu a::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            background: var(--white);
            left: 0;
            bottom: -2px;
            transition: var(--transition);
        }

        .nav-menu a:hover::after { width: 100%; }

        .btn-portal {
            background: rgba(255,255,255,0.2);
            padding: 8px 18px !important;
            border-radius: 5px;
            color: #fff !important;
        }
        
        .btn-portal:hover {
            background: var(--white) !important;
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
            background: var(--white);
            border-radius: 2px;
            transition: var(--transition);
        }

        /* ==========================================
           RESPONSIVE BREAKPOINTS (Mobile View)
           ========================================== */
        @media (max-width: 992px) {
            header { padding: 15px 5%; }
            
            .hamburger { display: flex; }

            .nav-menu {
                position: absolute;
                top: 100%;
                left: -100%; /* Hidden by default */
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
                margin: 20px 0;
                font-size: 18px;
                display: block;
            }

            .btn-portal {
                width: 200px;
                margin: 20px auto !important;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo" style="color: white;"><h2>NCYMOTORS</h2></a>

    <!-- Hamburger toggle -->
    <div class="hamburger" id="mobile-menu">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <nav class="nav-menu" id="nav-list">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Services</a>
        <a href="inventory.php">Inventory</a>
        <a href="contact.php">Contact</a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <!-- Dynamic Dashboard link based on role -->
            <?php 
               $dash_url = "login.php"; // Default
               if($_SESSION['user_role'] == 'admin') $dash_url = "admin/dashboard.php";
               elseif($_SESSION['user_role'] == 'mechanic') $dash_url = "mechanic/dashboard.php";
               elseif($_SESSION['user_role'] == 'user') $dash_url = "user/dashboard.php";
            ?>
            <a href="<?php echo $dash_url; ?>" class="btn-portal" style="color: yellow !important;">Dashboard</a>
        <?php else: ?>
            <a href="login.php" class="btn-portal">Login</a>
        <?php endif; ?>
    </nav>
</header>

<script>
    // Script to toggle mobile menu
    const menu = document.querySelector('#mobile-menu');
    const menuLinks = document.querySelector('#nav-list');

    menu.addEventListener('click', function() {
        menu.classList.toggle('is-active'); // For optional animation
        menuLinks.classList.toggle('active');
    });
</script>