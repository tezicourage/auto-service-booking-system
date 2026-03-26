<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

// Fetch stats for the dashboard
$total_repairs = $conn->query("SELECT id FROM bookings WHERE user_id = '$user_id'")->num_rows;
$active_repairs = $conn->query("SELECT id FROM bookings WHERE user_id = '$user_id' AND (status='Assigned' OR status='In Progress')")->num_rows;
$pending_requests = $conn->query("SELECT id FROM bookings WHERE user_id = '$user_id' AND status='Pending'")->num_rows;
$completed_repairs = $total_repairs - $active_repairs - $pending_requests;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | NCYMOTORS</title>
    <!-- Standard Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE CSS VARIABLES (DESIGN SYSTEM)
           ========================================== */
        :root {
            --primary-blue: #004aad;
            --primary-red: #c0392b;
            --bg-light: #f4f6f9;
            --text-main: #333;
            --text-muted: #777;
            --white: #ffffff;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
            --radius-lg: 15px;
            --radius-md: 8px;
            --transition: all 0.3s ease;
        }

        /* --- GLOBAL RESET --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* --- REUSABLE COMPONENTS --- */
        .card {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .btn-primary {
            display: inline-block;
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 12px 25px;
            border-radius: var(--radius-md);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: var(--primary-red);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(192, 57, 43, 0.2);
        }

        /* ==========================================
           DASHBOARD SPECIFIC STYLES
           ========================================== */
        
        .welcome-section {
            margin-bottom: 30px;
        }

        .welcome-section h1 { font-size: 28px; color: #222; }
        .welcome-section p { color: var(--text-muted); }

        /* Stats Grid - Auto Responsive */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            border-top: 5px solid var(--primary-blue);
        }

        .stat-card h4 {
            margin: 0;
            color: var(--text-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card .number {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 10px 0;
        }

        /* Action Section - 2 Columns on Desktop */
        .action-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
        }

        .action-card h3 {
            margin-bottom: 15px;
            color: #222;
        }

        .quick-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .quick-links a {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #fdfdfd;
            border: 1px solid #eee;
            border-radius: var(--radius-md);
            color: var(--text-main);
            text-decoration: none;
            font-size: 14px;
            transition: var(--transition);
        }

        .quick-links a:hover {
            background: #eef5ff;
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            padding-left: 20px;
        }

        /* ==========================================
           MEDIA QUERIES (MOBILE FIRST)
           ========================================== */
        
        @media (max-width: 992px) {
            .action-container {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .welcome-section h1 { font-size: 22px; }
            .stat-card .number { font-size: 28px; }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- REUSABLE NAVBAR -->
    <?php include("includes/user_nav.php"); ?>

    <div class="container">
        
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Hello, <?php echo explode(' ', $user_name)[0]; ?>! 👋</h1>
            <p>Welcome to your personal vehicle management portal.</p>
        </div>

        <!-- Dashboard Stats Grid -->
        <div class="stats-grid">
            
            <div class="card stat-card">
                <h4>Pending Review</h4>
                <div class="number"><?php echo $pending_requests; ?></div>
                <p style="font-size: 12px; color: var(--text-muted);">Awaiting technician assignment</p>
            </div>

            <div class="card stat-card" style="border-top-color: #f1c40f;">
                <h4>In Progress</h4>
                <div class="number"><?php echo $active_repairs; ?></div>
                <p style="font-size: 12px; color: var(--text-muted);">Vehicle is currently being serviced</p>
            </div>

            <div class="card stat-card" style="border-top-color: #27ae60;">
                <h4>Completed</h4>
                <div class="number"><?php echo $completed_repairs; ?></div>
                <p style="font-size: 12px; color: var(--text-muted);">Repairs finalized and ready</p>
            </div>

        </div>

        <!-- Secondary Action Row -->
        <div class="action-container">
            
            <!-- Schedule Card -->
            <div class="card action-card">
                <h3>Request a Diagnosis</h3>
                <p style="color: var(--text-muted); margin-bottom: 25px;">
                    Is your car making unusual noises or due for a routine check-up? 
                    Submit a repair request and our expert mechanics will take care of the rest.
                </p>
                <a href="book_repair.php" class="btn-primary">Schedule New Service</a>
            </div>

            <!-- Quick Links Card -->
            <div class="card action-card">
                <h3>Quick Access</h3>
                <div class="quick-links">
                    <a href="my_bookings.php"><span>📅</span> &nbsp; View My Repair History</a>
                    <a href="../inventory.php"><span>🛒</span> &nbsp; Check Spare Parts Stock</a>
                    <a href="../contact.php"><span>📞</span> &nbsp; Contact Workshop Support</a>
                </div>
            </div>

        </div>

    </div>

</body>
</html>