<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

// Get ID safely
$booking_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;
$mech_id = $_SESSION['user_id'];

// Update Status Logic
if(isset($_POST['update_job'])){
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $notes = mysqli_real_escape_string($conn, $_POST['mech_notes']);
    
    // Update booking - usually you'd have a notes column in the DB, 
    // but we'll stick to your current table structure for now.
    $conn->query("UPDATE bookings SET status='$new_status' WHERE id='$booking_id'");
    
    // Logic: If completed, set mechanic back to Available
    if($new_status == 'Completed'){
        $conn->query("UPDATE users SET status='Available' WHERE id='$mech_id'");
        header("Location: dashboard.php?msg=Job Completed");
        exit();
    }
    $success_msg = "Job Card Updated Successfully!";
}

// Fetch Booking Details
$res = $conn->query("SELECT b.*, u.full_name, u.phone FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = '$booking_id'");
if($res->num_rows == 0) { header("Location: dashboard.php"); exit(); }
$job = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Card #<?php echo $booking_id; ?> | NCYMOTORS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE DESIGN SYSTEM (Shared Variables)
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --primary-blue: #004aad;
            --bg-light: #f4f6f9;
            --text-dark: #333;
            --text-muted: #777;
            --white: #ffffff;
            --success: #27ae60;
            --warning-bg: #fff3cd;
            --warning-border: #ffeeba;
            --shadow: 0 4px 15px rgba(0,0,0,0.08);
            --radius: 12px;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .btn-back {
            display: inline-block;
            text-decoration: none;
            color: var(--primary-blue);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .btn-back:hover { color: var(--primary-red); }

        /* --- JOB CARD BOX --- */
        .job-card-main {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            border-top: 6px solid var(--primary-red);
        }

        .card-header {
            padding: 25px;
            background: #fafafa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h1 { margin: 0; font-size: 20px; color: var(--text-dark); }
        .job-id { background: var(--text-dark); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; }

        .card-body { padding: 30px; }

        /* Section Styling */
        .info-section { margin-bottom: 30px; }
        .section-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
        }

        .vehicle-title { font-size: 24px; font-weight: 700; color: var(--primary-blue); margin: 0; }
        .plate-no { font-family: monospace; font-size: 18px; color: #555; background: #eee; padding: 2px 8px; border-radius: 4px; }

        /* Complaint Box */
        .complaint-box {
            background: var(--warning-bg);
            border: 1px solid var(--warning-border);
            padding: 20px;
            border-radius: 8px;
            color: #856404;
            line-height: 1.6;
            font-style: italic;
        }

        /* --- FORM ELEMENTS --- */
        .form-group { margin-bottom: 25px; }
        
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }

        select, textarea {
            width: 100%;
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #eee;
            font-family: inherit;
            font-size: 15px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        .btn-submit {
            width: 100%;
            background: var(--success);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
        }

        .btn-submit:hover {
            background: #219150;
            transform: translateY(-2px);
        }

        .success-banner {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        /* ==========================================
           RESPONSIVENESS
           ========================================== */
        @media (max-width: 600px) {
            .container { margin: 20px auto; }
            .card-body { padding: 20px; }
            .vehicle-title { font-size: 20px; }
        }
    </style>
</head>
<body>

    <!-- Reusable Mechanic Nav -->
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">
        <a href="dashboard.php" class="btn-back">← Back to Workshop Desk</a>

        <?php if(isset($success_msg)) echo "<div class='success-banner'>$success_msg</div>"; ?>

        <div class="job-card-main">
            <div class="card-header">
                <h1>Service Job Card</h1>
                <span class="job-id">ID: #<?php echo $booking_id; ?></span>
            </div>

            <div class="card-body">
                <!-- Vehicle Info -->
                <div class="info-section">
                    <span class="section-label">Vehicle Details</span>
                    <h2 class="vehicle-title"><?php echo htmlspecialchars($job['car_model']); ?></h2>
                    <p style="margin-top:10px;">Plate: <span class="plate-no"><?php echo htmlspecialchars($job['car_plate']); ?></span></p>
                </div>

                <!-- Customer Details -->
                <div class="info-section">
                    <span class="section-label">Customer</span>
                    <p style="margin:0;"><strong><?php echo htmlspecialchars($job['full_name']); ?></strong></p>
                    <p style="margin:5px 0 0; color:var(--text-muted); font-size:14px;">Contact: <?php echo htmlspecialchars($job['phone']); ?></p>
                </div>

                <!-- Complaint -->
                <div class="info-section">
                    <span class="section-label">Reported Problem</span>
                    <div class="complaint-box">
                        "<?php echo htmlspecialchars($job['problem_desc']); ?>"
                    </div>
                </div>

                <!-- Update Form -->
                <div class="info-section" style="border-top: 1px solid #eee; pt: 30px;">
                    <span class="section-label" style="margin-top:20px;">Technical Update</span>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Repair Status</label>
                            <select name="status">
                                <option value="Assigned" <?php if($job['status']=='Assigned') echo 'selected'; ?>>Assigned (Queued)</option>
                                <option value="In Progress" <?php if($job['status']=='In Progress') echo 'selected'; ?>>In Progress (Work Started)</option>
                                <option value="Completed" <?php if($job['status']=='Completed') echo 'selected'; ?>>Completed (Ready for Pickup)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Diagnosis & Work Performed</label>
                            <textarea name="mech_notes" rows="5" placeholder="What did you find? What was fixed? (e.g., Replaced spark plugs, cleaned fuel injector)"></textarea>
                        </div>

                        <button type="submit" name="update_job" class="btn-submit">Save Technical Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html><?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

// Get ID safely
$booking_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;
$mech_id = $_SESSION['user_id'];

// Update Status Logic
if(isset($_POST['update_job'])){
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $notes = mysqli_real_escape_string($conn, $_POST['mech_notes']);
    
    // Update booking - usually you'd have a notes column in the DB, 
    // but we'll stick to your current table structure for now.
    $conn->query("UPDATE bookings SET status='$new_status' WHERE id='$booking_id'");
    
    // Logic: If completed, set mechanic back to Available
    if($new_status == 'Completed'){
        $conn->query("UPDATE users SET status='Available' WHERE id='$mech_id'");
        header("Location: dashboard.php?msg=Job Completed");
        exit();
    }
    $success_msg = "Job Card Updated Successfully!";
}

// Fetch Booking Details
$res = $conn->query("SELECT b.*, u.full_name, u.phone FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = '$booking_id'");
if($res->num_rows == 0) { header("Location: dashboard.php"); exit(); }
$job = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Card #<?php echo $booking_id; ?> | NCYMOTORS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE DESIGN SYSTEM (Shared Variables)
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --primary-blue: #004aad;
            --bg-light: #f4f6f9;
            --text-dark: #333;
            --text-muted: #777;
            --white: #ffffff;
            --success: #27ae60;
            --warning-bg: #fff3cd;
            --warning-border: #ffeeba;
            --shadow: 0 4px 15px rgba(0,0,0,0.08);
            --radius: 12px;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .btn-back {
            display: inline-block;
            text-decoration: none;
            color: var(--primary-blue);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .btn-back:hover { color: var(--primary-red); }

        /* --- JOB CARD BOX --- */
        .job-card-main {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            border-top: 6px solid var(--primary-red);
        }

        .card-header {
            padding: 25px;
            background: #fafafa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h1 { margin: 0; font-size: 20px; color: var(--text-dark); }
        .job-id { background: var(--text-dark); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; }

        .card-body { padding: 30px; }

        /* Section Styling */
        .info-section { margin-bottom: 30px; }
        .section-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
        }

        .vehicle-title { font-size: 24px; font-weight: 700; color: var(--primary-blue); margin: 0; }
        .plate-no { font-family: monospace; font-size: 18px; color: #555; background: #eee; padding: 2px 8px; border-radius: 4px; }

        /* Complaint Box */
        .complaint-box {
            background: var(--warning-bg);
            border: 1px solid var(--warning-border);
            padding: 20px;
            border-radius: 8px;
            color: #856404;
            line-height: 1.6;
            font-style: italic;
        }

        /* --- FORM ELEMENTS --- */
        .form-group { margin-bottom: 25px; }
        
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }

        select, textarea {
            width: 100%;
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #eee;
            font-family: inherit;
            font-size: 15px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        .btn-submit {
            width: 100%;
            background: var(--success);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
        }

        .btn-submit:hover {
            background: #219150;
            transform: translateY(-2px);
        }

        .success-banner {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        /* ==========================================
           RESPONSIVENESS
           ========================================== */
        @media (max-width: 600px) {
            .container { margin: 20px auto; }
            .card-body { padding: 20px; }
            .vehicle-title { font-size: 20px; }
        }
    </style>
</head>
<body>

    <!-- Reusable Mechanic Nav -->
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">
        <a href="dashboard.php" class="btn-back">← Back to Workshop Desk</a>

        <?php if(isset($success_msg)) echo "<div class='success-banner'>$success_msg</div>"; ?>

        <div class="job-card-main">
            <div class="card-header">
                <h1>Service Job Card</h1>
                <span class="job-id">ID: #<?php echo $booking_id; ?></span>
            </div>

            <div class="card-body">
                <!-- Vehicle Info -->
                <div class="info-section">
                    <span class="section-label">Vehicle Details</span>
                    <h2 class="vehicle-title"><?php echo htmlspecialchars($job['car_model']); ?></h2>
                    <p style="margin-top:10px;">Plate: <span class="plate-no"><?php echo htmlspecialchars($job['car_plate']); ?></span></p>
                </div>

                <!-- Customer Details -->
                <div class="info-section">
                    <span class="section-label">Customer</span>
                    <p style="margin:0;"><strong><?php echo htmlspecialchars($job['full_name']); ?></strong></p>
                    <p style="margin:5px 0 0; color:var(--text-muted); font-size:14px;">Contact: <?php echo htmlspecialchars($job['phone']); ?></p>
                </div>

                <!-- Complaint -->
                <div class="info-section">
                    <span class="section-label">Reported Problem</span>
                    <div class="complaint-box">
                        "<?php echo htmlspecialchars($job['problem_desc']); ?>"
                    </div>
                </div>

                <!-- Update Form -->
                <div class="info-section" style="border-top: 1px solid #eee; pt: 30px;">
                    <span class="section-label" style="margin-top:20px;">Technical Update</span>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Repair Status</label>
                            <select name="status">
                                <option value="Assigned" <?php if($job['status']=='Assigned') echo 'selected'; ?>>Assigned (Queued)</option>
                                <option value="In Progress" <?php if($job['status']=='In Progress') echo 'selected'; ?>>In Progress (Work Started)</option>
                                <option value="Completed" <?php if($job['status']=='Completed') echo 'selected'; ?>>Completed (Ready for Pickup)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Diagnosis & Work Performed</label>
                            <textarea name="mech_notes" rows="5" placeholder="What did you find? What was fixed? (e.g., Replaced spark plugs, cleaned fuel injector)"></textarea>
                        </div>

                        <button type="submit" name="update_job" class="btn-submit">Save Technical Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>