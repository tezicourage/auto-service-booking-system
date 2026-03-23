<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total_repairs = $conn->query("SELECT id FROM bookings WHERE user_id = '$user_id'")->num_rows;
$active_repairs = $conn->query("SELECT id FROM bookings WHERE user_id = '$user_id' AND (status='Assigned' OR status='In Progress')")->num_rows;
$pending_requests = $conn->query("SELECT id FROM bookings WHERE user_id = '$user_id' AND status='Pending'")->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | NCYMOTORS</title>
    <style>
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        
        .welcome-box { margin-bottom: 30px; text-align: left; }
        .welcome-box h1 { font-size: 24px; color: #333; margin: 0; }
        .welcome-box p { color: #777; font-size: 14px; }

        /* Stats Grid - Fully Responsive */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-top: 4px solid var(--dark-blue);
            transition: 0.3s;
        }

        .stat-card h4 { margin: 0; color: #999; font-size: 12px; text-transform: uppercase; }
        .stat-card .number { font-size: 30px; font-weight: 700; color: #2c3e50; margin: 5px 0; }

        /* Action Row */
        .action-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        .action-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .btn-main {
            display: inline-block;
            background: var(--dark-blue);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-top: 15px;
        }

        .quick-links a {
            display: block;
            padding: 12px;
            background: #f8f9fa;
            margin-bottom: 10px;
            border-radius: 8px;
            color: #444;
            text-decoration: none;
            font-size: 14px;
            border-left: 4px solid transparent;
            transition: 0.2s;
        }
        .quick-links a:hover { border-left-color: var(--dark-blue); background: #eef5ff; }

        /* TABLET & MOBILE VIEW */
        @media (max-width: 900px) {
            .action-row { grid-template-columns: 1fr; }
            .welcome-box h1 { font-size: 20px; }
        }
    </style>
</head>
<body>
    <?php include("includes/user_nav.php"); ?>
    <div class="container">
        <div class="welcome-box">
            <h1>Hello, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>!</h1>
            <p>Track your vehicle's health and maintenance here.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card"><h4>Pending Jobs</h4><div class="number"><?php echo $pending_requests; ?></div></div>
            <div class="stat-card" style="border-top-color: #f1c40f;"><h4>Current Repairs</h4><div class="number"><?php echo $active_repairs; ?></div></div>
            <div class="stat-card" style="border-top-color: #2ecc71;"><h4>Total Fixed</h4><div class="number"><?php echo ($total_repairs - $active_repairs - $pending_requests); ?></div></div>
        </div>

        <div class="action-row">
            <div class="action-card">
                <h3>Schedule a Diagnosis</h3>
                <p style="font-size: 14px; color: #666;">Is your vehicle underperforming? Book a slot with our top-rated mechanics for a comprehensive check-up.</p>
                <a href="book_repair.php" class="btn-main">New Booking</a>
            </div>
            <div class="action-card">
                <h3>Quick Tasks</h3>
                <div class="quick-links">
                    <a href="my_bookings.php">My Service Records</a>
                    <a href="../inventory.php">Spare Parts Inventory</a>
                    <a href="../contact.php">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>