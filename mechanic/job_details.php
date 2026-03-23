<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

$booking_id = $_GET['id'];
$mech_id = $_SESSION['user_id'];

// Update Status Logic
if(isset($_POST['update_job'])){
    $new_status = $_POST['status'];
    $conn->query("UPDATE bookings SET status='$new_status' WHERE id='$booking_id'");
    
    // If completed, set mechanic back to Available
    if($new_status == 'Completed'){
        $conn->query("UPDATE users SET status='Available' WHERE id='$mech_id'");
        header("Location: dashboard.php");
        exit();
    }
}

// Fetch Booking Details
$res = $conn->query("SELECT b.*, u.full_name, u.phone FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = '$booking_id'");
$job = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Card | #<?php echo $booking_id; ?></title>
    <style>
        .container { max-width: 700px; margin: 30px auto; padding: 0 15px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); }
        .section-title { font-size: 14px; text-transform: uppercase; color: #999; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .info-row { margin-bottom: 20px; }
        .info-row h2 { margin: 0; color: #2c3e50; }
        
        select, textarea { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd; font-family: inherit; margin-bottom: 20px; box-sizing: border-box; }
        .btn-update { width: 100%; padding: 15px; background: var(--status-green); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">
        <a href="dashboard.php" style="text-decoration:none; color:var(--mech-accent); font-size:14px;">← Back to Workshop</a>
        <br><br>
        
        <div class="card">
            <div class="info-row">
                <div class="section-title">Vehicle Info</div>
                <h2><?php echo $job['car_model']; ?></h2>
                <p>Plate Number: <strong><?php echo $job['car_plate']; ?></strong></p>
            </div>

            <div class="info-row">
                <div class="section-title">Customer Complaint</div>
                <p style="background: #fdf9e7; padding: 15px; border-radius: 8px; border-left: 4px solid #f1c40f;">
                    <?php echo $job['problem_desc']; ?>
                </p>
            </div>

            <div class="info-row">
                <div class="section-title">Update Repair Status</div>
                <form method="POST">
                    <select name="status">
                        <option value="Assigned" <?php if($job['status']=='Assigned') echo 'selected'; ?>>Assigned (Waiting)</option>
                        <option value="In Progress" <?php if($job['status']=='In Progress') echo 'selected'; ?>>In Progress (Working)</option>
                        <option value="Completed" <?php if($job['status']=='Completed') echo 'selected'; ?>>Completed (Done)</option>
                    </select>

                    <div class="section-title">Mechanic Diagnosis Notes</div>
                    <textarea rows="4" placeholder="Enter findings (e.g. Brake pads worn out, needs replacement)"></textarea>

                    <button type="submit" name="update_job" class="btn-update">Save & Update Status</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>