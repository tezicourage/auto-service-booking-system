<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Fetch bookings with a JOIN to get the full name
$query = "SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id ORDER BY b.created_at DESC";
$bookings = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Requests | NCYMOTORS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ==========================================
           REUSABLE DESIGN SYSTEM (VARIABLES)
           ========================================== */
        :root {
            --primary-blue: #004aad;
            --primary-red: #c0392b;
            --bg-light: #f4f6f9;
            --text-dark: #333;
            --text-muted: #777;
            --white: #ffffff;
            --sidebar-width: 260px;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
            --radius: 15px;
        }

        /* --- GLOBAL STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-light); 
            display: flex;
            color: var(--text-dark);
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
        .header-section h1 { font-size: 26px; margin: 0; color: #222; }
        .header-section p { color: var(--text-muted); font-size: 14px; }

        /* --- TABLE CONTAINER --- */
        .table-card {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto; /* Allow horizontal scroll on small screens */
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px; /* Ensures data doesn't squash on mobile */
        }

        th {
            text-align: left;
            padding: 15px 20px;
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
            vertical-align: middle;
        }

        tr:hover { background-color: #fafafa; }

        code {
            background: #eee;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: 600;
            color: var(--primary-blue);
        }

        /* --- STATUS PILLS --- */
        .status {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }
        /* Dynamic Status Colors */
        .status.pending { background: #fff3cd; color: #856404; }
        .status.assigned { background: #d1ecf1; color: #0c5460; }
        .status.completed { background: #d4edda; color: #155724; }
        .status.in-progress { background: #e2e3e5; color: #383d41; }

        /* ==========================================
           RESPONSIVENESS (MEDIA QUERIES)
           ========================================== */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }
            /* Note: Ensure your sidebar.php has a toggle button for mobile */
        }

        @media (max-width: 600px) {
            .header-section h1 { font-size: 20px; }
            .table-card { padding: 15px; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Inclusion -->
    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        <div class="header-section">
            <h1>Service Requests</h1>
            <p>View and manage all vehicle repair bookings from clients.</p>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Vehicle Detail</th>
                            <th>Plate Number</th>
                            <th>Current Status</th>
                            <th>Submission Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($bookings->num_rows > 0): ?>
                            <?php while($row = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($row['car_model']); ?></td>
                                <td><code><?php echo htmlspecialchars($row['car_plate']); ?></code></td>
                                <td>
                                    <!-- Use dynamic class for status coloring -->
                                    <span class="status <?php echo str_replace(' ', '-', strtolower($row['status'])); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="color:var(--text-muted); font-size:12px;">
                                        <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 40px; color: var(--text-muted);">
                                    No bookings found in the database.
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