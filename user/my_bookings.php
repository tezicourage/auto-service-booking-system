<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$bookings = $conn->query("SELECT * FROM bookings WHERE user_id = '$uid' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | NCYMOTORS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }
        h1 { margin-bottom: 30px; color: #333; }
        .booking-table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        th { text-align: left; padding: 20px; background: #f8f9fa; color: #555; }
        td { padding: 20px; border-bottom: 1px solid #eee; font-size: 14px; }
        .status-pill { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .pending { background: #fff3cd; color: #856404; }
        .assigned { background: #d1ecf1; color: #0c5460; }
        .completed { background: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <?php include("includes/user_nav.php"); ?>

    <div class="container">
        <h1>My Repair History</h1>
        <table class="booking-table">
            <thead>
                <tr>
                    <th>Car Detail</th>
                    <th>Issue Reported</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($bookings->num_rows > 0): ?>
                    <?php while($row = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $row['car_model']; ?></strong><br><small><?php echo $row['car_plate']; ?></small></td>
                        <td><?php echo $row['problem_desc']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td><span class="status-pill <?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center; color:#999;">You haven't booked any repairs yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>