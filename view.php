<?php
session_start();
include("config/db.php"); 

// Ensure mechanic is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: login.php");
    exit();
}

$mechanic_id = $_SESSION['user_id'];
$status_message = "";

// Handle status update
if(isset($_POST['update_status'])){
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=? AND mechanic_id=?");
    $stmt->bind_param("sii", $new_status, $booking_id, $mechanic_id);
    if($stmt->execute()){
        $status_message = "Booking status updated successfully!";
    } else {
        $status_message = "Error: ".$conn->error;
    }
}

// Fetch bookings assigned to this mechanic
$bookings_sql = "SELECT b.id, b.car_model, b.car_plate, b.problem_desc, b.status, u.full_name AS user_name, u.email AS user_email 
                 FROM bookings b 
                 JOIN users u ON b.user_id = u.id 
                 WHERE b.mechanic_id = $mechanic_id
                 ORDER BY b.created_at DESC";
$bookings_result = $conn->query($bookings_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mechanic Dashboard - NCYMOTORS</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body { margin:0; font-family:'Roboto', sans-serif; background:#f4f6f9; color:#333;}
.navbar {background:#004aad; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center;}
.navbar a {color:white; text-decoration:none; margin-left:20px; font-weight:bold;}
.navbar a:hover {color:#ffdede;}
.container { max-width:1200px; margin:30px auto; padding:0 20px;}
h2 {text-align:center; margin-bottom:30px; color:#004aad;}
table {width:100%; border-collapse:collapse; margin-bottom:30px;}
th, td {padding:12px; border:1px solid #ccc; text-align:left;}
th {background:#004aad; color:white;}
.status-form select, .status-form button {padding:8px 12px; border-radius:5px; border:1px solid #ccc;}
.status-form button {background:#004aad; color:white; cursor:pointer;}
.status-form button:hover {background:#c00000;}
.success {background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:20px; text-align:center;}
.error {background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:20px; text-align:center;}
@media(max-width:768px){table, th, td {font-size:14px;}}
</style>
</head>
<body>

<div class="navbar">
    <h1>Mechanic Dashboard</h1>
    <div>
        <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Assigned Bookings</h2>

    <?php if($status_message) echo "<div class='success'>$status_message</div>"; ?>

    <?php if($bookings_result && $bookings_result->num_rows > 0): ?>
        <table>
            <tr>
                <th>User Name</th>
                <th>Email</th>
                <th>Car Model</th>
                <th>Car Plate</th>
                <th>Problem</th>
                <th>Status</th>
                <th>Update Status</th>
            </tr>
            <?php while($row = $bookings_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                <td><?php echo htmlspecialchars($row['car_model']); ?></td>
                <td><?php echo htmlspecialchars($row['car_plate']); ?></td>
                <td><?php echo htmlspecialchars($row['problem_desc']); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                        <select name="status" required>
                            <option value="">Select</option>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No bookings assigned yet.</p>
    <?php endif; ?>
</div>

</body>
</html>