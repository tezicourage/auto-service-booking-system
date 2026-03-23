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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | NCYMOTORS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            display: flex;
        }

        /* --- CONTENT AREA --- */
        .main-content {
            margin-left: 260px; /* Leave space for the fixed sidebar */
            width: calc(100% - 260px);
            padding: 40px;
            box-sizing: border-box;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .welcome-msg h1 { margin: 0; font-size: 28px; color: #333; }
        .welcome-msg p { margin: 5px 0 0; color: #777; }

        /* --- STATS GRID --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-left: 5px solid #004aad;
        }

        .stat-card h4 { margin: 0; color: #777; font-size: 14px; text-transform: uppercase; }
        .stat-card .number { font-size: 32px; font-weight: 600; color: #333; margin: 10px 0; }

        /* --- ACTION CARDS --- */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #eee;
        }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .card-icon { font-size: 40px; margin-bottom: 15px; display: block; }
        .action-card h3 { color: #004aad; margin-bottom: 10px; }
        .action-card p { color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px; }

        .action-btn {
            display: inline-block;
            background: #004aad;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }
        .action-btn:hover { background: #c0392b; }
    </style>
</head>
<body>

    <!-- INCLUDE THE REUSABLE SIDEBAR -->
    <?php include("includes/sidebar.php"); ?>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        
        <div class="header-top">
            <div class="welcome-msg">
                <!-- Using explode to show only the first name -->
                <h1>Welcome Back, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>!</h1>
                <p>Here's what is happening with your garage today.</p>
            </div>
            <div class="date-display">
                <span style="font-weight: 600; color: #004aad;"><?php echo date('F j, Y'); ?></span>
            </div>
        </div>

        <!-- QUICK STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Bookings</h4>
                <div class="number"><?php echo $count_bookings; ?></div>
            </div>
            <div class="stat-card" style="border-left-color: #27ae60;">
                <h4>Registered Users</h4>
                <div class="number"><?php echo $count_users; ?></div>
            </div>
            <div class="stat-card" style="border-left-color: #f1c40f;">
                <h4>Available Mechanics</h4>
                <div class="number"><?php echo $count_mechs; ?></div>
            </div>
            <div class="stat-card" style="border-left-color: #e67e22;">
                <h4>Parts Categories</h4>
                <div class="number">17</div>
            </div>
        </div>

        <!-- MAIN ACTIONS -->
        <h2 style="color: #333; margin-bottom: 20px;">Management Control</h2>
        <div class="action-grid">
            
            <div class="action-card">
                <span class="card-icon">📋</span>
                <h3>Repair Requests</h3>
                <p>Review new service requests submitted by customers. Check symptoms and vehicle details.</p>
                <a href="view_bookings.php" class="action-btn">View All</a>
            </div>

            <div class="action-card">
                <span class="card-icon">⚙️</span>
                <h3>Work Distribution</h3>
                <p>Assign pending repairs to your available mechanics to optimize workshop workflow.</p>
                <a href="assign.php" class="action-btn">Manage Staff</a>
            </div>

            <div class="action-card">
                <span class="card-icon">🏬</span>
                <h3>Spare Parts</h3>
                <p>Monitor your inventory levels, update pricing, and check for parts that need restocking.</p>
                <a href="../inventory.php" class="action-btn">Inventory</a>
            </div>

        </div>
    </div>
</body>
</html>