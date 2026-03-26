<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$success_msg = "";

// ✅ Assignment Logic
if(isset($_POST['assign'])){
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $mechanic_id = mysqli_real_escape_string($conn, $_POST['mechanic_id']);
    
    // Update booking status and link mechanic
    $conn->query("UPDATE bookings SET mechanic_id='$mechanic_id', status='Assigned' WHERE id='$booking_id'");
    
    // Set mechanic to 'Busy' so they don't show up for other assignments immediately
    $conn->query("UPDATE users SET status='Busy' WHERE id='$mechanic_id'");
    
    $success_msg = "Mechanic successfully assigned to task.";
}

// Fetch Pending Bookings
$bookings = $conn->query("SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.status='Pending' ORDER BY b.created_at DESC");

// Fetch Available Mechanics
$mechanics = $conn->query("SELECT id, full_name FROM users WHERE role='mechanic' AND status='Available'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Staff | NCYMOTORS</title>
    <!-- Standard Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE DESIGN SYSTEM (Shared with Dashboard)
           ========================================== */
        :root {
            --primary-blue: #004aad;
            --primary-red: #c0392b;
            --bg-light: #f4f6f9;
            --text-dark: #333;
            --text-muted: #777;
            --white: #ffffff;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
            --radius: 15px;
            --sidebar-width: 260px;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            display: flex;
        }

        /* --- LAYOUT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 40px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .header-section { margin-bottom: 30px; }
        .header-section h1 { margin: 0; font-size: 28px; color: var(--text-dark); }
        .header-section p { color: var(--text-muted); margin-top: 5px; }

        /* --- TABLE CONTAINER --- */
        .table-card {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto; /* Enables horizontal scroll on small screens */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px; /* Ensures form elements don't squash */
        }

        th {
            text-align: left;
            padding: 15px 20px;
            background: #f8f9fa;
            color: var(--text-muted);
            font-size: 13px;
            text-transform: uppercase;
            border-bottom: 2px solid #eee;
        }

        td {
            padding: 20px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 14px;
            vertical-align: middle;
        }

        /* --- FORM ELEMENTS --- */
        .assign-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        select {
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            width: 200px;
            transition: border-color 0.3s;
        }

        select:focus { border-color: var(--primary-blue); }

        .btn-assign {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-assign:hover {
            background-color: var(--primary-red);
            transform: translateY(-2px);
        }

        .status-tag {
            font-size: 11px;
            background: #fff3cd;
            color: #856404;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 700;
        }

        /* Notifications */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
        }

        /* ==========================================
           RESPONSIVENESS
           ========================================== */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Inclusion -->
    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        <div class="header-section">
            <h1>Workforce Distribution</h1>
            <p>Assign pending repair requests to available mechanics in the workshop.</p>
        </div>

        <?php if($success_msg): ?>
            <div class="alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-responsive">
                <?php if($bookings->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Vehicle & Issue</th>
                            <th>Status</th>
                            <th>Select Mechanic</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
                            </td>
                            <td>
                                <div style="color:var(--primary-blue); font-weight:600;"><?php echo htmlspecialchars($row['car_model']); ?></div>
                                <div style="font-size:12px; color:var(--text-muted);"><?php echo htmlspecialchars($row['problem_desc']); ?></div>
                            </td>
                            <td>
                                <span class="status-tag"><?php echo $row['status']; ?></span>
                            </td>
                            <td>
                                <form method="POST" class="assign-form">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                    <select name="mechanic_id" required>
                                        <option value="">-- Available Staff --</option>
                                        <?php 
                                        // Reset mechanic pointer to loop for each booking row
                                        $mechanics->data_seek(0);
                                        if($mechanics->num_rows > 0):
                                            while($mech = $mechanics->fetch_assoc()): ?>
                                                <option value="<?php echo $mech['id']; ?>"><?php echo htmlspecialchars($mech['full_name']); ?></option>
                                            <?php endwhile; 
                                        else: ?>
                                            <option disabled>No Available Mechanics</option>
                                        <?php endif; ?>
                                    </select>
                                    <button type="submit" name="assign" class="btn-assign">Assign</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <p>🎉 All current repair requests have been assigned to mechanics.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>