<?php
// Start session here so you don't have to write session_start() on every single public page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- We can make the title dynamic later, but a generic one works for now -->
<title>NCYMOTORS - Car Repair Management</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
    /* GLOBAL CSS FOR ALL PUBLIC PAGES */
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Poppins', sans-serif;background:#f4f6f9;color:#333;overflow-x:hidden;}
    html{scroll-behavior:smooth;}
    a{text-decoration:none;}
    
    /* SHARED HEADER CSS */
    header{
        background:linear-gradient(90deg,#c0392b,#e74c3c);
        padding:18px 60px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        color:white;
        position:sticky;
        top:0;
        z-index:1000;
    }
    header h2{font-weight:700;letter-spacing:1px; margin:0;}
    nav a{color:white; margin-left:30px; font-weight:500; position:relative;}
    nav a::after{content:"";position:absolute;width:0%;height:2px;background:white;left:0;bottom:-6px;transition:0.3s;}
    nav a:hover::after{width:100%;}

    /* SHARED FOOTER CSS */
    footer{
        background:#c0392b; /* Standardized footer color */
        color:white;
        text-align:center;
        padding:20px;
        margin-top:40px;
    }
</style>
</head>
<body>

<header>
    <h2>NCYMOTORS</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Services</a>
        <a href="inventory.php">Inventory</a>
        <a href="contact.php">Contact</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <!-- If user is logged in, show Dashboard instead of Login -->
            <a href="login.php" style="color: yellow;">Dashboard</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>