<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

$mech_id = $_SESSION['user_id'];

// --- LOGIC: Fetch Stats ---
// Active jobs (Assigned or In Progress)
$active_count = $conn->query("SELECT id FROM bookings WHERE mechanic_id = '$mech_id' AND status != 'Completed'")->num_rows;
// Finished jobs
$finished_count = $conn->query("SELECT id FROM bookings WHERE mechanic_id = '$mech_id' AND status = 'Completed'")->num_rows;

// Fetch active jobs for the grid
$stmt = $conn->prepare("SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.mechanic_id = ? AND b.status != 'Completed' ORDER BY b.created_at ASC");
$stmt->bind_param("i", $mech_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mechanic Dashboard | NCYMOTORS</title>
    <!-- Standard Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE DESIGN SYSTEM (CSS VARIABLES)
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --primary-blue: #004aad;
            --accent-yellow: #f1c40f;
            --bg-light: #f4f6f9;
            --text-dark: #333;
            --text-muted: #777;
            --white: #ffffff;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
            --radius: 12px;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* --- HEADER --- */
        .welcome-section {
            margin-bottom: 30px;
        }
        .welcome-section h1 { font-size: 28px; margin: 0; color: var(--text-dark); }
        .welcome-section p { color: var(--text-muted); margin: 5px 0 0; }

        /* --- STATS GRID --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border-top: 5px solid var(--primary-blue);
        }

        .stat-card h4 { margin: 0; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card .number { font-size: 32px; font-weight: 700; color: var(--text-dark); margin: 10px 0; }

        /* --- JOB GRID --- */
        .job-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        .job-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        /* Dynamic Status Coloring */
        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            text-transform: uppercase;
        }
        .status-assigned { background: #fff3cd; color: #856404; }
        .status-inprogress { background: #d1ecf1; color: #0c5460; }

        .job-card h3 { margin: 0 0 10px 0; color: var(--primary-red); font-size: 18px; }
        .job-card .plate-no { font-size: 12px; color: var(--text-muted); font-weight: 600; margin-bottom: 15px; display: block; }
        .job-card p { font-size: 14px; margin: 8px 0; line-height: 1.5; }
        
        /* --- ACTION BUTTON --- */
        .btn-action {
            margin-top: auto;
            display: block;
            background-color: var(--primary-blue);
            color: var(--white);
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn-action:hover {
            background-color: var(--primary-red);
        }

        /* --- EMPTY STATE --- */
        .no-jobs {
            grid-column: 1 / -1;
            background: var(--white);
            padding: 60px;
            text-align: center;
            border-radius: var(--radius);
            color: var(--text-muted);
            box-shadow: var(--shadow);
        }

        /* ==========================================
           RESPONSIVENESS
           ========================================== */
        @media (max-width: 768px) {
            .container { margin: 20px auto; }
            .welcome-section h1 { font-size: 22px; }
            .job-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Reusable Navbar -->
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">
        
        <!-- Welcome Header -->
        <div class="welcome-section">
            <h1>Workshop Desk</h1>
            <p>Welcome back! You have <strong><?php echo $active_count; ?></strong> jobs requiring attention.</p>
        </div>

        <!-- Insight Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Active Jobs</h4>
                <div class="number"><?php echo $active_count; ?></div>
            </div>
            <div class="stat-card" style="border-top-color: var(--accent-yellow);">
                <h4>Pending Parts</h4>
                <div class="number">--</div> <!-- Could link to parts requests later -->
            </div>
            <div class="stat-card" style="border-top-color: #27ae60;">
                <h4>Total Completed</h4>
                <div class="number"><?php echo $finished_count; ?></div>
            </div>
        </div>

        <h2 style="font-size: 18px; margin-bottom: 20px; color: var(--text-dark);">Current Task List</h2>

        <!-- Jobs Grid -->
        <div class="job-grid">
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <?php 
                        // Clean class for status badge styling
                        $status_class = ($row['status'] == 'In Progress') ? 'status-inprogress' : 'status-assigned';
                    ?>
                    <div class="job-card">
                        <span class="status-badge <?php echo $status_class; ?>">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                        
                        <h3><?php echo htmlspecialchars($row['car_model']); ?></h3>
                        <span class="plate-no">PLATE: <?php echo htmlspecialchars($row['car_plate']); ?></span>
                        
                        <p><strong>Owner:</strong> <?php echo htmlspecialchars($row['full_name']); ?></p>
                        <p><strong>Symptoms:</strong> <i>"<?php echo htmlspecialchars(substr($row['problem_desc'], 0, 80)); ?>..."</i></p>
                        
                        <a href="job_details.php?id=<?php echo $row['id']; ?>" class="btn-action">Update Job Card</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-jobs">
                    <p>No active repairs assigned to you at the moment.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>