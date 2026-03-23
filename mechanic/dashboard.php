<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

$mech_id = $_SESSION['user_id'];

// Logic: Stats for Mechanic
$active_count = $conn->query("SELECT id FROM bookings WHERE mechanic_id = '$mech_id' AND status != 'Completed'")->num_rows;
$finished_count = $conn->query("SELECT id FROM bookings WHERE mechanic_id = '$mech_id' AND status = 'Completed'")->num_rows;

// Fetch active jobs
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
    <style>
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .welcome-msg { margin-bottom: 25px; }
        .welcome-msg h1 { font-size: 26px; color: #333; margin: 0; }

        /* Stats Cards to blend with Admin/User style */
        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-top: 4px solid var(--dark-blue); }
        .stat-card h4 { margin: 0; color: #999; font-size: 12px; text-transform: uppercase; }
        .stat-card .number { font-size: 28px; font-weight: 700; color: #333; margin: 5px 0; }

        .job-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; }
        .job-card { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; position: relative; }
        .job-card:hover { transform: translateY(-5px); }
        .status-tag { position: absolute; top: 15px; right: 15px; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 20px; background: #eee; text-transform: uppercase;}
        
        .btn-open { display: block; text-align: center; background: #004aad; color: white; padding: 12px; border-radius: 8px; text-decoration: none; margin-top: 20px; font-size: 14px; font-weight: 600; transition: 0.3s; }
        .btn-open:hover { background: #c0392b; }
    </style>
</head>
<body>
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">
        <div class="welcome-msg">
            <h1>Workshop Desk</h1>
            <p style="color:#777;">Manage your assigned vehicle repairs.</p>
        </div>

        <div class="stats-row">
            <div class="stat-card"><h4>Pending Jobs</h4><div class="number"><?php echo $active_count; ?></div></div>
            <div class="stat-card" style="border-top-color: #27ae60;"><h4>Jobs Completed</h4><div class="number"><?php echo $finished_count; ?></div></div>
        </div>

        <h2 style="font-size: 18px; color: #333; margin-bottom: 20px;">Your Active Tasks</h2>
        
        <?php if($result->num_rows > 0): ?>
            <div class="job-grid">
                <?php while($row = $result->fetch_assoc()): ?>
                <div class="job-card">
                    <span class="status-tag"><?php echo $row['status']; ?></span>
                    <h3 style="margin:0; color:#c0392b;"><?php echo $row['car_model']; ?></h3>
                    <p style="font-size:12px; color:#aaa; margin-bottom:15px;">Plate: <?php echo $row['car_plate']; ?></p>
                    <p style="font-size:14px; color:#555;"><strong>Owner:</strong> <?php echo $row['full_name']; ?></p>
                    <p style="font-size:14px; color:#666;"><strong>Issue:</strong> <?php echo substr($row['problem_desc'], 0, 50); ?>...</p>
                    <a href="job_details.php?id=<?php echo $row['id']; ?>" class="btn-open">Update Job Card</a>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="background:white; padding:40px; text-align:center; border-radius:15px; color:#999;">
                No active jobs. Check with admin for new assignments.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>