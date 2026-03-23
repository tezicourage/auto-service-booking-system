<?php
session_start();
include("config/db.php"); // Correct path to your database

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Assign mechanic to booking
if(isset($_POST['assign'])){
    $booking_id = $_POST['booking_id'];
    $mechanic_id = $_POST['mechanic_id'];
    $conn->query("UPDATE bookings SET mechanic_id='$mechanic_id', status='Assigned' WHERE id='$booking_id'");
    $success = "Mechanic assigned successfully!";
}

// Fetch all pending bookings
$bookings = $conn->query("SELECT b.*, u.full_name AS user_name 
                          FROM bookings b 
                          JOIN users u ON b.user_id = u.id 
                          WHERE b.status='Pending'");

// Fetch all mechanics
$mechanics = $conn->query("SELECT * FROM users WHERE role='mechanic'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assign Mechanics - Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body {
    margin:0;
    font-family: 'Roboto', sans-serif;
    background: #f5f7fa;
}
.navbar {
    background:#cf2929;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.navbar h1 {margin:0; font-size:24px;}
.navbar a {color:white; margin-left:20px; font-weight:bold; text-decoration:none; padding:8px 15px; border-radius:5px; transition:0.3s;}
.navbar a:hover {background:#a00000;}
.container { max-width:1200px; margin:30px auto; padding:0 20px; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #ddd; }
th { background:#004aad; color:white; }
tr:hover { background:#f1f1f1; }
select, button { padding:8px 12px; border-radius:5px; border:1px solid #ccc; font-size:14px; }
button { background:#004aad; color:white; border:none; cursor:pointer; transition:0.3s; }
button:hover { background:#c00000; }
.success { background:#d4edda; color:#155724; padding:10px 15px; border-radius:5px; margin-bottom:20px; text-align:center; }
</style>
</head>
<body>

<div class="navbar">
    <h1>Admin Dashboard</h1>
    <div>
        <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Assign Mechanics to Bookings</h2>

    <?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>

    <?php if($bookings && $bookings->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Car Model</th>
                <th>Car Plate</th>
                <th>Problem</th>
                <th>Assign Mechanic</th>
            </tr>
        </thead>
        <tbody>
            <?php while($booking = $bookings->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                <td><?php echo htmlspecialchars($booking['car_model']); ?></td>
                <td><?php echo htmlspecialchars($booking['car_plate']); ?></td>
                <td><?php echo htmlspecialchars($booking['problem_desc']); ?></td>
                <td>
                    <form method="POST" style="display:flex; gap:5px;">
                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                        <select name="mechanic_id" required>
                            <option value="">Select Mechanic</option>
                            <?php
                            $mechanics->data_seek(0); // Reset pointer for each row
                            while($mech = $mechanics->fetch_assoc()): ?>
                                <option value="<?php echo $mech['id']; ?>"><?php echo htmlspecialchars($mech['full_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" name="assign">Assign</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No pending bookings at the moment.</p>
    <?php endif; ?>
</div>

</body>
</html>