<?php
// Logic to find the current page name for active highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Re-run the booking count specifically for the sidebar badge
$sidebar_bookings = $conn->query("SELECT id FROM bookings")->num_rows;
?>
<style>
    :root {
        --primary-blue: #004aad;
        --primary-red: #c0392b;
        --dark-bg: #1a1a1a;
        --sidebar-width: 260px;
    }

    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--dark-bg);
        color: white;
        position: fixed;
        display: flex;
        flex-direction: column;
        padding: 20px 0;
        z-index: 1000;
    }

    .sidebar-header {
        text-align: center;
        padding-bottom: 30px;
        border-bottom: 1px solid #333;
        margin-bottom: 20px;
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 22px;
        color: var(--primary-red);
    }

    .sidebar-menu {
        flex-grow: 1;
        padding: 0 20px;
    }

    .menu-item {
        display: block;
        color: #ccc;
        text-decoration: none;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        transition: 0.3s;
        font-size: 14px;
    }

    .menu-item:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .menu-item.active {
        background: var(--primary-red);
        color: white;
    }

    .logout-btn {
        margin: 20px;
        padding: 12px;
        background: #444;
        color: white;
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        transition: 0.3s;
    }

    .logout-btn:hover { background: #b03030; }

    .badge {
        background: #e74c3c;
        color: white;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 11px;
        float: right;
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <h2>NCYMOTORS</h2>
        <small style="color: #666;">Admin Panel v1.0</small>
    </div>
    
    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">🏠 Dashboard</a>
        
        <a href="view_bookings.php" class="menu-item <?php echo ($current_page == 'view_bookings.php') ? 'active' : ''; ?>">
            📋 View Bookings 
            <?php if($sidebar_bookings > 0) echo "<span class='badge'>$sidebar_bookings</span>"; ?>
        </a>
        
        <a href="assign.php" class="menu-item <?php echo ($current_page == 'assign.php') ? 'active' : ''; ?>">🧑‍🔧 Assign Staff</a>
        
        <a href="../inventory.php" class="menu-item">📦 Manage Inventory</a>
        
        <a href="#" class="menu-item">📊 Financial Reports</a>
        
        <a href="#" class="menu-item">⚙️ Settings</a>
    </div>

    <a href="../logout.php" class="logout-btn">Sign Out</a>
</div>