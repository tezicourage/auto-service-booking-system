<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// --- LOGIC: Fetch stats ---
$count_bookings = $conn->query("SELECT id FROM bookings")->num_rows;
$count_mechs = $conn->query("SELECT id FROM users WHERE role='mechanic'")->num_rows;
$count_users = $conn->query("SELECT id FROM users WHERE role='user'")->num_rows;

/// Existing counts...
$count_bookings = $conn->query("SELECT id FROM bookings")->num_rows;

// ✅ NEW: Fetch real inventory count
$parts_query = $conn->query("SELECT id FROM inventory");
$count_parts = ($parts_query) ? $parts_query->num_rows : 0;

// ✅ NEW: Count items that are low on stock (Optional but professional)
$low_stock_query = $conn->query("SELECT id FROM inventory WHERE stock_qty <= min_stock_level");
$count_low_stock = ($low_stock_query) ? $low_stock_query->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | NCYMOTORS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* (I am keeping your existing CSS styles here as they are already great) */
        :root {
            --primary-blue: #004aad;
            --primary-red: #c0392b;
            --dark-bg: #1a1a1a;
            --light-bg: #f4f6f9;
            --sidebar-width: 260px;
            --card-shadow: 0 4px 15px rgba(0,0,0,0.05);
            --card-radius: 15px;
            --transition: all 0.3s ease;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--light-bg); color: #333; overflow-x: hidden; }
        .main-content { margin-left: var(--sidebar-width); padding: 40px; min-height: 100vh; transition: var(--transition); }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; flex-wrap: wrap; gap: 15px; }
        .welcome-msg h1 { font-size: clamp(20px, 5vw, 28px); color: #222; }
        .welcome-msg p { color: #777; font-size: 14px; }
        .date-display { font-weight: 600; color: var(--primary-blue); font-size: 14px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: var(--card-radius); box-shadow: var(--card-shadow); border-left: 5px solid var(--primary-blue); transition: var(--transition); }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h4 { margin: 0; color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card .number { font-size: 32px; font-weight: 700; color: #333; margin: 10px 0; }
        .section-title { color: #333; margin-bottom: 25px; font-size: 20px; font-weight: 600; }
        .action-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }
        .action-card { background: white; border-radius: var(--card-radius); padding: 35px 25px; text-align: center; box-shadow: var(--card-shadow); transition: var(--transition); border: 1px solid transparent; display: flex; flex-direction: column; align-items: center; }
        .action-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); border-color: #eee; }
        .card-icon { font-size: 45px; margin-bottom: 20px; }
        .action-card h3 { color: #222; margin-bottom: 12px; font-size: 18px; }
        .action-card p { color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 25px; max-width: 250px; }
        .action-btn { display: inline-block; background: var(--primary-blue); color: white; padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 14px; transition: var(--transition); margin-top: auto; }
        .action-btn:hover { background: var(--primary-red); box-shadow: 0 5px 15px rgba(192, 57, 43, 0.3); }

        @media (max-width: 992px) { .main-content { margin-left: 0; padding: 25px 20px; } }
        @media (max-width: 600px) { .header-top { text-align: center; justify-content: center; } .stats-grid { grid-template-columns: 1fr; } .action-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        
        <div class="header-top">
            <div class="welcome-msg">
                <?php $first_name = explode(' ', $_SESSION['user_name'])[0]; ?>
                <h1>Welcome Back, <?php echo $first_name; ?>!</h1>
                <p>Monitor your garage operations and team performance.</p>
            </div>
            <div class="date-display">
                📅 <?php echo date('F j, Y'); ?>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card" style="border-left-color: var(--primary-blue);">
                <h4>Service Bookings</h4>
                <div class="number"><?php echo $count_bookings; ?></div>
            </div>
            <div class="stat-card" style="border-left-color: #27ae60;">
                <h4>Active Clients</h4>
                <div class="number"><?php echo $count_users; ?></div>
            </div>
            <div class="stat-card" style="border-left-color: #f1c40f;">
                <h4>Technicians</h4>
                <div class="number"><?php echo $count_mechs; ?></div>
            </div>

            <!-- ✅ UPDATED: REAL INVENTORY COUNT -->
            <div class="stat-card" style="border-left-color: #e67e22;">
                <h4>Parts in Stock</h4>
                <div class="number"><?php echo $count_parts; ?></div>
                <?php if($count_low_stock > 0): ?>
                    <small style="color: var(--primary-red); font-weight: bold;">
                        ⚠️ <?php echo $count_low_stock; ?> items low
                    </small>
                <?php endif; ?>
            </div>
        </div>

        <h2 class="section-title">Management Control</h2>
        
        <div class="action-grid">
            
            <div class="action-card">
                <span class="card-icon">📋</span>
                <h3>Repair Requests</h3>
                <p>Review and validate new service requests submitted by your customers.</p>
                <a href="view_bookings.php" class="action-btn">View All</a>
            </div>

            <div class="action-card">
                <span class="card-icon">⚙️</span>
                <h3>Staff Distribution</h3>
                <p>Assign pending repairs to your available mechanics to optimize workflow.</p>
                <a href="assign.php" class="action-btn">Manage Staff</a>
            </div>

            <!-- ✅ UPDATED: LINK TO INVENTORY MANAGER -->
            <div class="action-card">
                <span class="card-icon">🏬</span>
                <h3>Stock Control</h3>
                <p>Monitor your inventory levels and update pricing for genuine spare parts.</p>
                <!-- ✅ LINKED HERE -->
                <a href="manage_inventory.php" class="action-btn">Inventory Manager</a>
            </div>

        </div>
    </div>
</body>
</html>