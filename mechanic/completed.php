<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

$mech_id = $_SESSION['user_id'];

// Fetch only 'Completed' jobs for this mechanic
$query = "SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.mechanic_id = '$mech_id' AND b.status = 'Completed' ORDER BY b.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service History | NCYMOTORS</title>
    
    <!-- Link to Poppins if not already in nav -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* ==========================================
           REUSABLE VARIABLES (Match Admin/User)
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --primary-blue: #004aad;
            --bg-light: #f4f6f9;
            --text-dark: #333;
            --text-muted: #777;
            --white: #ffffff;
            --success: #27ae60;
            --radius: 12px;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header-section {
            margin-bottom: 30px;
        }

        .header-section h1 {
            margin: 0;
            font-size: 26px;
            color: var(--text-dark);
        }

        .header-section p {
            color: var(--text-muted);
            margin-top: 5px;
        }

        /* ==========================================
           RESPONSIVE TABLE STYLING
           ========================================== */
        .table-card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden; /* Ensures corners are rounded */
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto; /* Crucial for mobile responsiveness */
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px; /* Ensures table doesn't squash too much */
        }

        th {
            text-align: left;
            padding: 18px 20px;
            background-color: #f8f9fa;
            color: var(--text-muted);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #eee;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #fafafa;
        }

        /* Status & Styling Classes */
        .car-info {
            display: flex;
            flex-direction: column;
        }

        .car-info strong {
            color: var(--primary-blue);
        }

        .car-info span {
            font-size: 12px;
            color: var(--text-muted);
        }

        .plate-code {
            background: #eee;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: monospace;
            font-weight: 600;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 15px;
            background-color: #d4edda;
            color: var(--success);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* ==========================================
           MOBILE ADJUSTMENTS
           ========================================== */
        @media (max-width: 768px) {
            .container { margin: 20px auto; }
            .header-section h1 { font-size: 20px; }
            th, td { padding: 12px 15px; }
        }
    </style>
</head>
<body>
    
    <!-- Reuse the same sidebar/nav as your dashboard -->
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">
        <div class="header-section">
            <h1>My Service History</h1>
            <p>A comprehensive record of all vehicles you have successfully repaired.</p>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date Completed</th>
                            <th>Vehicle Detail</th>
                            <th>Plate Number</th>
                            <th>Customer Name</th>
                            <th>Outcome</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <span style="color:var(--text-muted);">
                                        <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="car-info">
                                        <strong><?php echo htmlspecialchars($row['car_model']); ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="plate-code"><?php echo htmlspecialchars($row['car_plate']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td>
                                    <span class="status-pill">
                                        Fixed ✔
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding:50px; color:var(--text-muted);">
                                    <img src="../assets/images/empty-box.png" alt="" style="width:50px; opacity:0.3; display:block; margin: 0 auto 10px;">
                                    You haven't completed any repair jobs yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>