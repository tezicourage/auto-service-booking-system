<?php
session_start();
include("../config/db.php");

// Only mechanic allowed
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

$mechanic_id = $_SESSION['user_id'];

// ================= UPDATE STATUS =================
if(isset($_POST['update_status'])){

    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    // Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=? AND mechanic_id=?");

    if(!$stmt){
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("sii", $status, $booking_id, $mechanic_id);
    $stmt->execute();

    // 🔥 If completed → mechanic becomes AVAILABLE again
    if($status == "Completed"){
        $stmt2 = $conn->prepare("UPDATE users SET status='Available' WHERE id=?");
        $stmt2->bind_param("i", $mechanic_id);
        $stmt2->execute();
    }

    header("Location: dashboard.php");
    exit();
}

// ================= FETCH BOOKINGS =================
$stmt = $conn->prepare("
    SELECT b.*, u.full_name AS user_name 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    WHERE b.mechanic_id = ?
    ORDER BY b.created_at DESC
");

$stmt->bind_param("i", $mechanic_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mechanic Dashboard</title>

<style>
body {
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(to right, #004aad, #c00000);
}

/* NAVBAR */
.navbar {
    background: white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.navbar h2 {
    color:#004aad;
}

.navbar a {
    text-decoration:none;
    background:#c00000;
    color:white;
    padding:8px 15px;
    border-radius:5px;
}

/* CONTAINER */
.container {
    max-width:1100px;
    margin:40px auto;
    padding:20px;
}

/* TITLE */
.title {
    color:white;
    margin-bottom:20px;
}

/* CARD */
.card {
    background:white;
    border-radius:15px;
    padding:20px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    transition:0.3s;
}

.card:hover {
    transform:translateY(-5px);
}

/* STATUS BADGE */
.status {
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    color:white;
    display:inline-block;
}

.pending { background:#f0ad4e; }
.progress { background:#5bc0de; }
.done { background:#28a745; }

/* FORM */
form {
    margin-top:15px;
}

select {
    padding:8px;
    border-radius:5px;
    border:1px solid #ccc;
    margin-right:10px;
}

/* BUTTON */
button {
    background:#004aad;
    color:white;
    border:none;
    padding:8px 15px;
    border-radius:5px;
    cursor:pointer;
    transition:0.3s;
}

button:hover {
    background:#c00000;
}

/* EMPTY STATE */
.empty {
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Mechanic Dashboard</h2>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">

<h2 class="title">Assigned Repairs</h2>

<?php if($result->num_rows > 0): ?>

<?php while($row = $result->fetch_assoc()): ?>

<div class="card">

    <h3><?php echo $row['car_model']; ?> (<?php echo $row['car_plate']; ?>)</h3>

    <p><strong>Customer:</strong> <?php echo $row['user_name']; ?></p>
    <p><strong>Problem:</strong> <?php echo $row['problem_desc']; ?></p>

    <p>
        <strong>Status:</strong>
        <span class="status 
            <?php 
                if($row['status']=='Pending') echo 'pending';
                elseif($row['status']=='In Progress') echo 'progress';
                else echo 'done';
            ?>">
            <?php echo $row['status']; ?>
        </span>
    </p>

    <!-- UPDATE STATUS -->
    <form method="POST">
        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">

        <select name="status">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <button type="submit" name="update_status">Update</button>
    </form>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="empty">
    <h3>No assigned jobs yet</h3>
    <p>Once admin assigns you a job, it will appear here.</p>
</div>

<?php endif; ?>

</div>

</body>
</html>