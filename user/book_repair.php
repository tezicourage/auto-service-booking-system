<?php
session_start();
include("../config/db.php");

// Ensure user is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$error = "";

// Handle form submission
if(isset($_POST['book_repair'])){
    $car_model = trim($_POST['car_model']);
    $car_plate = trim($_POST['car_plate']);
    $problem_desc = trim($_POST['problem_desc']);
    $user_id = $_SESSION['user_id'];

    if($car_model && $car_plate && $problem_desc){

        // ✅ Correct table name: bookings
        $stmt = $conn->prepare("INSERT INTO bookings(user_id, car_model, car_plate, problem_desc, status) VALUES (?, ?, ?, ?, ?)");

        $status = "Pending";
        $stmt->bind_param("issss", $user_id, $car_model, $car_plate, $problem_desc, $status);

        if($stmt->execute()){
            // ✅ Redirect after booking
            header("Location: dashboard.php?success=1");
            exit();
        } else {
            $error = "Error booking repair: " . $conn->error;
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book a Repair - NCYMOTORS</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
body {
    margin:0;
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(to right, #004aad, #c00000);
    min-height: 100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container {
    background:white;
    max-width:600px;
    width:100%;
    padding:40px;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

h2 {
    text-align:center;
    margin-bottom:25px;
    color:#004aad;
}

input, textarea {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}

button {
    width:100%;
    padding:14px;
    background:#004aad;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover {
    background:#c00000;
}

.error {
    background:#f8d7da;
    color:#721c24;
    padding:10px;
    margin-bottom:15px;
    border-radius:5px;
    text-align:center;
}

a {
    display:block;
    margin-top:15px;
    text-align:center;
    color:#004aad;
    text-decoration:none;
}
</style>
</head>
<body>

<div class="container">
    <h2>Book a Car Repair</h2>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="car_model" placeholder="Car Model (e.g Toyota Corolla)" required>
        <input type="text" name="car_plate" placeholder="Plate Number (e.g ABC-1234)" required>
        <textarea name="problem_desc" placeholder="Describe the problem..." required></textarea>

        <button type="submit" name="book_repair">Book Repair</button>
    </form>

    <a href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>