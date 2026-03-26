<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// Fetch user bookings with proper ordering
$stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | NCYMOTORS</title>
    <!-- Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE DESIGN TOKENS
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --primary-blue: #004aad;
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
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header-section {
            margin-bottom: 30px;
        }

        .header-section h1 {
            margin: 0;
            font-size: 28px;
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
            overflow: hidden; /* Round the corners of the table */
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto; /* Allow horizontal scroll on mobile */
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px; /* Prevents columns from squashing on mobile */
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
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #fafafa;
        }

        /* --- STYLED COMPONENTS --- */
        .car-info strong {
            color: var(--primary-blue);
            display: block;
        }

        .car-info small {
            color: var(--text-muted);
            font-family: monospace;
            background: #eee;
            padding: 2px 5px;
            border-radius: 4px;
        }

        .status-pill {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* Status Colors */
        .status-pill.pending { background: #fff3cd; color: #856404; }
        .status-pill.assigned { background: #d1ecf1; color: #0c5460; }
        .status-pill.completed { background: #d4edda; color: #155724; }
        .status-pill.in-progress { background: #e2e3e5; color: #383d41; }

        /* ==========================================
           MOBILE ADJUSTMENTS
           ========================================== */
        @media (max-width: 768px) {
            .container { margin: 20px auto; }
            .header-section h1 { font-size: 22px; }
            th, td { padding: 15px; }
        }
    </style>
</head>
<body>
    
    <!-- Include the standardized User Navbar -->
    <?php include("includes/user_nav.php"); ?>

    <div class="container">
        <div class="header-section">
            <h1>My Repair History</h1>
            <p>Track the progress of your vehicle service requests.</p>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle Details</th>
                            <th>Issue Reported</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($bookings->num_rows > 0): ?>
                            <?php while($row = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td class="car-info">
                                    <strong><?php echo htmlspecialchars($row['car_model']); ?></strong>
                                    <small><?php echo htmlspecialchars($row['car_plate']); ?></small>
                                </td>
                                <td style="max-width: 300px; color: #555;">
                                    <?php echo htmlspecialchars($row['problem_desc']); ?>
                                </td>
                                <td style="color: var(--text-muted);">
                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                </td>
                                <td>
                                    <!-- Dynamic class for status coloring -->
                                    <span class="status-pill <?php echo str_replace(' ', '-', strtolower($row['status'])); ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding: 50px; color: var(--text-muted);">
                                    <p>You haven't booked any repairs yet.</p>
                                    <a href="book_repair.php" style="color:var(--primary-blue); text-decoration:none; font-weight:600;">Book your first service here →</a>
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