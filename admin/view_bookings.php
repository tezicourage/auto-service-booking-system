<?php
session_start();
include("../config/db.php");

// ================= SECURITY =================
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// ================= ASSIGN MECHANIC =================
if(isset($_POST['assign'])){

    $booking_id = intval($_POST['booking_id']);
    $mechanic_id = intval($_POST['mechanic_id']);

    // Assign mechanic
    $stmt = $conn->prepare("UPDATE booking SET mechanic_id=?, status='Assigned' WHERE id=?");

    if(!$stmt){
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("ii", $mechanic_id, $booking_id);

    if($stmt->execute()){

        // 🔥 Set mechanic BUSY
        $stmt2 = $conn->prepare("UPDATE users SET status='Busy' WHERE id=?");
        $stmt2->bind_param("i", $mechanic_id);
        $stmt2->execute();

        header("Location: view_bookings.php")
        exit();

    } else {
        echo "Error: " . $conn->error;
    }
}

// ================= FETCH BOOKINGS =================
$bookings = $conn->query("
    SELECT b.*, u.full_name AS user_name 
    FROM booking b 
    JOIN users u ON b.user_id = u.id 
    ORDER BY b.id DESC
");

// ================= FETCH AVAILABLE MECHANICS =================
$mechanics = $conn->query("
    SELECT id, full_name 
    FROM users 
    WHERE role='mechanic' AND status='Available'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - View Bookings</title>

<style>
body {
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
    margin:0;
}

.navbar {
    background:#004aad;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
}

.container {
    padding:20px;
}

table {
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th, td {
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th {
    background:#004aad;
    color:white;
}

select {
    padding:6px;
    border-radius:5px;
}

button {
    background:#004aad;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:5px;
    cursor:pointer;
}

button:hover {
    background:#c00000;
}

.status {
    padding:5px 10px;
    border-radius:5px;
    color:white;
}

.pending { background:orange; }
.assigned { background:green; }
.completed { background:#007bff; }
</style>
</head>

<body>

<div class="navbar">
    <h2>Admin Dashboard</h2>
    <a href="index.php" style="color:white;">Logout</a>
</div>

<div class="container">

<h2>All Bookings</h2>

<?php if($bookings && $bookings->num_rows > 0): ?>

<table>
<tr>
    <th>User</th>
    <th>Car Model</th>
    <th>Plate</th>
    <th>Problem</th>
    <th>Status</th>
    <th>Assign Mechanic</th>
</tr>

<?php while($row = $bookings->fetch_assoc()): ?>

<tr>

<td><?php echo $row['user_name']; ?></td>
<td><?php echo $row['car_model']; ?></td>
<td><?php echo $row['car_plate']; ?></td>
<td><?php echo $row['problem_desc']; ?></td>

<td>
    <span class="status <?php echo strtolower($row['status']); ?>">
        <?php echo $row['status']; ?>
    </span>
</td>

<td>

<?php if($row['status'] == 'Pending'): ?>

<form method="POST">

<input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">

<select name="mechanic_id" required>
    <option value="">-- Select Mechanic --</option>

    <?php 
    if($mechanics && $mechanics->num_rows > 0){
        while($mech = $mechanics->fetch_assoc()){
            echo "<option value='".$mech['id']."'>".$mech['full_name']."</option>";
        }
        // 🔥 reset pointer so next row still gets data
        $mechanics->data_seek(0);
    } else {
        echo "<option>No available mechanics</option>";
    }
    ?>

</select>

<button type="submit" name="assign">Assign</button>

</form>

<?php else: ?>
    ✔ Assigned / Completed
<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

<?php else: ?>

<p>No bookings found.</p>

<?php endif; ?>

</div>

</body>
</html>