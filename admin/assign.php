<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Assignment Logic
if(isset($_POST['assign'])){
    $booking_id = $_POST['booking_id'];
    $mechanic_id = $_POST['mechanic_id'];
    $conn->query("UPDATE bookings SET mechanic_id='$mechanic_id', status='Assigned' WHERE id='$booking_id'");
    $conn->query("UPDATE users SET status='Busy' WHERE id='$mechanic_id'");
}

$bookings = $conn->query("SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.status='Pending'");
$mechanics = $conn->query("SELECT * FROM users WHERE role='mechanic' AND status='Available'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Mechanics</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #f4f6f9; display: flex; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; box-sizing: border-box; }
        .table-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        select, button { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #004aad; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <?php include("includes/sidebar.php"); ?>
    <div class="main-content">
        <h1>Staff Assignment</h1>
        <div class="table-container">
            <?php if($bookings->num_rows > 0): ?>
            <table>
                <thead><tr><th>Customer</th><th>Problem</th><th>Assign Mechanic</th></tr></thead>
                <tbody>
                    <?php while($row = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $row['full_name']; ?></strong></td>
                        <td><?php echo $row['problem_desc']; ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                <select name="mechanic_id" required>
                                    <option value="">-- Choose Mechanic --</option>
                                    <?php 
                                    $mechanics->data_seek(0);
                                    while($mech = $mechanics->fetch_assoc()) echo "<option value='".$mech['id']."'>".$mech['full_name']."</option>";
                                    ?>
                                </select>
                                <button type="submit" name="assign">Assign</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>No pending jobs to assign.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>