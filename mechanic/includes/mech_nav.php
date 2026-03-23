<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-red: #c0392b;
        --secondary-red: #e74c3c;
        --dark-blue: #004aad;
    }

    body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }

    /* Standardized Header to match Brand */
    .mech-header {
        background: linear-gradient(90deg, var(--primary-red), var(--secondary-red));
        padding: 15px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .mech-header h2 { font-weight: 700; letter-spacing: 1px; margin: 0; font-size: 20px; }
    
    .nav-links { display: flex; gap: 20px; align-items: center; }
    .nav-links a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        font-size: 13px;
        padding: 8px 15px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.active { background: white; color: var(--primary-red); font-weight: 700; }

    .btn-logout-mech { border: 1px solid white; }

    @media (max-width: 768px) {
        .nav-links { display: none; } /* Add your burger menu logic here if needed */
    }
</style>

<header class="mech-header">
    <a href="dashboard.php" style="color:white; text-decoration:none;"><h2>NCYMOTORS <span style="font-weight:300;">MECHANIC</span></h2></a>
    
    <nav class="nav-links">
        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">Active Jobs</a>
        <a href="completed.php" class="<?php echo ($current_page == 'completed.php') ? 'active' : ''; ?>">My History</a>
        <a href="../inventory.php">Inventory</a>
        <a href="../logout.php" class="btn-logout-mech">Logout</a>
    </nav>
</header>