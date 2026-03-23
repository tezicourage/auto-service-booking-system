<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$query = "SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id ORDER BY b.created_at DESC";
$bookings = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Bookings</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #f4f6f9; display: flex; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; box-sizing: border-box; }
        .table-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #f8f9fa; color: #555; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        .status { padding: 4px 10px; border-radius: 20px; font-size: 12px; background: #eee; }
        .pending { background: #fff3cd; color: #856404; }
    </style>
</head>
<body>
    <?php include("includes/sidebar.php"); ?>
    <div class="main-content">
        <h1>Service Requests</h1>
        <div class="table-container">
            <table>
                <thead><tr><th>Customer</th><th>Vehicle</th><th>Plate</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    <?php while($row = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $row['full_name']; ?></strong></td>
                        <td><?php echo $row['car_model']; ?></td>
                        <td><code><?php echo $row['car_plate']; ?></code></td>
                        <td><span class="status <?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>