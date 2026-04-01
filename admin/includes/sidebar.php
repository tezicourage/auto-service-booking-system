<?php
// Logic to find the current page name for active highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Re-run the booking count specifically for the sidebar badge
// Added a check to ensure $conn exists to prevent errors
if(isset($conn)) {
    $sidebar_bookings = $conn->query("SELECT id FROM bookings WHERE status='Pending'")->num_rows;
} else {
    $sidebar_bookings = 0;
}
?>

<style>
    /* ==========================================
       CENTRALIZED DESIGN TOKENS (REUSABLE)
       ========================================== */
    :root {
        --primary-blue: #004aad;
        --primary-red: #c0392b;
        --dark-bg: #1a1a1a;
        --sidebar-width: 260px;
        --transition-speed: 0.3s;
        --text-gray: #ccc;
        --white: #ffffff;
    }

    /* --- SIDEBAR CORE --- */
    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--dark-bg);
        color: var(--white);
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        padding: 20px 0;
        z-index: 2000;
        transition: transform var(--transition-speed) ease-in-out;
    }

    .sidebar-header {
        text-align: center;
        padding-bottom: 25px;
        border-bottom: 1px solid #333;
        margin-bottom: 20px;
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: var(--primary-red);
    }

    .sidebar-menu {
        flex-grow: 1;
        padding: 0 15px;
        overflow-y: auto;
    }

    .menu-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: var(--text-gray);
        text-decoration: none;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 8px;
        transition: var(--transition-speed);
        font-size: 14px;
        font-weight: 500;
    }

    .menu-item:hover {
        background: rgba(255, 255, 255, 0.05);
        color: var(--white);
    }

    /* Active Highlight */
    .menu-item.active {
        background: var(--primary-red);
        color: var(--white);
        box-shadow: 0 4px 10px rgba(192, 57, 43, 0.3);
    }

    .logout-btn {
        margin: 15px;
        padding: 12px;
        background: #333;
        color: var(--white);
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        transition: var(--transition-speed);
    }

    .logout-btn:hover { background: #b03030; }

    .badge-count {
        background: var(--primary-blue);
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
    }

    /* --- MOBILE TOP BAR (Hidden on Desktop) --- */
    .mobile-nav-toggle {
        display: none;
        background: var(--dark-bg);
        color: white;
        padding: 15px 20px;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 2500;
    }

    /* ==========================================
       RESPONSIVENESS (MOBILE & TABLET)
       ========================================== */
    @media (max-width: 992px) {
        /* Hide sidebar off-screen by default */
        .sidebar {
            transform: translateX(-100%);
        }

        /* Show Top Bar on Mobile */
        .mobile-nav-toggle {
            display: flex;
        }

        /* When sidebar is active (Toggled via JS) */
        .sidebar.open {
            transform: translateX(0);
            box-shadow: 10px 0 30px rgba(0,0,0,0.5);
        }

        /* Adjust main content padding globally */
        /* Note: You must add 'margin-left: 0' to your dashboard.php main content container on mobile */
    }
</style>

<!-- Top Bar for Mobile devices -->
<div class="mobile-nav-toggle">
    <span style="font-weight: 700; color: var(--primary-red);">NCYMOTORS ADMIN</span>
    <div id="burger-icon" style="cursor: pointer; font-size: 24px;">☰</div>
</div>

<!-- Main Sidebar Container -->
<aside class="sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <h2>NCYMOTORS</h2>
        <small style="color: #888; font-weight: 500;">MANAGEMENT SYSTEM</small>
    </div>
    
    <nav class="sidebar-menu">
        <a href="dashboard.php" class="menu-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <span>🏠 Dashboard</span>
        </a>
        
        <a href="view_bookings.php" class="menu-item <?php echo ($current_page == 'view_bookings.php') ? 'active' : ''; ?>">
            <span>📋 View Bookings</span>
            <?php if($sidebar_bookings > 0): ?>
                <span class="badge-count"><?php echo $sidebar_bookings; ?></span>
            <?php endif; ?>
        </a>
        
        <a href="assign.php" class="menu-item <?php echo ($current_page == 'assign.php') ? 'active' : ''; ?>">
            <span>🧑‍🔧 Assign Staff</span>
        </a>
        
        <a href="manage_inventory.php" class="menu-item">
            <span>📦 Manage Inventory</span>
        </a>
        
        <a href="#" class="menu-item">
            <span>📊 Financial Reports</span>
        </a>
        
        <a href="#" class="menu-item">
            <span>⚙️ Settings</span>
        </a>
    </nav>

    <a href="../logout.php" class="logout-btn">Sign Out</a>
</aside>

<!-- Overlay for Mobile to close sidebar when clicking outside -->
<div id="sidebarOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1500;"></div>

<script>
    const sidebar = document.getElementById('adminSidebar');
    const burger = document.getElementById('burger-icon');
    const overlay = document.getElementById('sidebarOverlay');

    // Toggle function
    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
    }

    burger.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>