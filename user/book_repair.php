<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}
$success = false;
if(isset($_POST['book_repair'])){
    $model = mysqli_real_escape_string($conn, $_POST['car_model']);
    $plate = mysqli_real_escape_string($conn, $_POST['car_plate']);
    $desc = mysqli_real_escape_string($conn, $_POST['problem_desc']);
    $uid = $_SESSION['user_id'];
    $sql = "INSERT INTO bookings (user_id, car_model, car_plate, problem_desc, status) VALUES ('$uid', '$model', '$plate', '$desc', 'Pending')";
    if($conn->query($sql)) $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Repair | NCYMOTORS</title>
    <style>
        .form-container { max-width: 550px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
        h2 { text-align: center; color: var(--dark-blue); margin-top: 0; }
        input, textarea { 
            width: 100%; padding: 12px; margin: 10px 0 20px 0; border: 1px solid #ddd; 
            border-radius: 8px; font-family: inherit; box-sizing: border-box; 
        }
        .btn-submit { 
            width: 100%; padding: 14px; background: var(--primary-red); color: white; border: none; 
            border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s;
        }
        .btn-submit:hover { background: var(--dark-blue); }
        @media (max-width: 600px) { .form-container { margin: 20px; padding: 20px; } }
    </style>
</head>
<body>
    <?php include("includes/user_nav.php"); ?>
    <div class="form-container">
        <h2>Book a Service</h2>
        <?php if($success) echo "<p style='color:green; text-align:center;'>Booking sent successfully!</p>"; ?>
        <form method="POST">
            <label>Car Model</label>
            <input type="text" name="car_model" placeholder="e.g. Toyota RAV4" required>
            <label>Plate Number</label>
            <input type="text" name="car_plate" placeholder="e.g. CE-000-XX" required>
            <label>Symptoms</label>
            <textarea name="problem_desc" rows="4" placeholder="Describe the issue..."></textarea>
            <button type="submit" name="book_repair" class="btn-submit">Confirm Booking</button>
        </form>
    </div>
</body>
</html>