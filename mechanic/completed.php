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
    <title>Job History | NCYMOTORS</title>
    <style>
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .table-box { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #f8f9fa; color: #777; font-size: 13px; text-transform: uppercase; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #444; }
        .success-pill { background: #d4edda; color: #155724; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        @media (max-width: 600px) { .table-box { overflow-x: auto; } }
    </style>
</head>
<body>
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">
        <h1 style="font-size: 24px; color: #333;">My Service History</h1>
        <p style="color: #888; margin-bottom: 30px;">List of all vehicles you have successfully repaired.</p>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Vehicle</th>
                        <th>Plate No.</th>
                        <th>Customer</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td><strong><?php echo $row['car_model']; ?></strong></td>
                            <td><code><?php echo $row['car_plate']; ?></code></td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><span class="success-pill">Fixed ✔</span></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding:30px; color:#999;">You haven't completed any jobs yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>