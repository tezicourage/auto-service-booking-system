<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$error_msg = "";
$success = false;

if(isset($_POST['book_repair'])){
    $model = mysqli_real_escape_string($conn, $_POST['car_model']);
    $year  = mysqli_real_escape_string($conn, $_POST['car_year']);
    $plate = mysqli_real_escape_string($conn, $_POST['car_plate']);
    $desc  = mysqli_real_escape_string($conn, $_POST['problem_desc']);
    $b_date = $_POST['book_date'];
    $b_time = $_POST['book_time'];
    $uid   = $_SESSION['user_id'];

    // --- BACKEND VALIDATION ---
    $day_of_week = date('w', strtotime($b_date)); // 0 = Sunday, 1-6 = Mon-Sat
    $hour = (int)date('H', strtotime($b_time));

    if($day_of_week == 0) {
        $error_msg = "The garage is closed on Sundays. Please choose another day.";
    } elseif ($hour < 8 || $hour >= 17) {
        $error_msg = "Appointments must be between 8:00 AM and 5:00 PM.";
    } else {
        $full_model_info = $model . " (" . $year . ")";
        // Combine date and time for database storage
        $scheduled_at = $b_date . " " . $b_time;

        $sql = "INSERT INTO bookings (user_id, car_model, car_plate, problem_desc, status, created_at) 
                VALUES ('$uid', '$full_model_info', '$plate', '$desc', 'Pending', '$scheduled_at')";
        
        if($conn->query($sql)) {
            $success = true;
        } else {
            $error_msg = "Database error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Repair | NCYMOTORS</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    
    <style>
        .form-card {
            max-width: 700px;
            margin: 40px auto;
            background: var(--white);
            padding: 40px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border-top: 6px solid var(--primary-red);
        }

        .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-group { flex: 1; display: flex; flex-direction: column; }
        label { font-size: 12px; font-weight: 700; margin-bottom: 8px; color: #555; text-transform: uppercase; }
        
        input, textarea { 
            width: 100%; padding: 14px; border: 1px solid #ddd; border-radius: 8px; 
            font-family: inherit; font-size: 15px; box-sizing: border-box; background: #fcfcfc;
        }
        input:focus { border-color: var(--primary-blue); outline: none; background: #fff; }

        .btn-submit { 
            width: 100%; padding: 16px; background: linear-gradient(90deg, var(--primary-red), var(--secondary-red)); 
            color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 10px;
        }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 5px solid; }
        .alert-success { background: #d4edda; color: #155724; border-left-color: #28a745; }
        .alert-danger { background: #f8d7da; color: #721c24; border-left-color: #dc3545; }

        @media (max-width: 600px) {
            .form-row { flex-direction: column; gap: 15px; }
            .form-card { padding: 25px 20px; margin: 20px; }
        }
    </style>
</head>
<body>

    <?php include("includes/user_nav.php"); ?>

    <div class="container">
        <div class="form-card">
            <h2 style="text-align: center; margin-bottom: 10px; color: var(--primary-blue);">Schedule Service</h2>
            <p style="text-align: center; color: #777; margin-bottom: 30px; font-size: 14px;">Working Hours: Mon - Sat (08:00 AM - 05:00 PM)</p>

            <?php if($success): ?>
                <div class="alert alert-success">✅ Appointment booked! We will see you then.</div>
            <?php endif; ?>

            <?php if($error_msg): ?>
                <div class="alert alert-danger">⚠️ <?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form method="POST" id="bookingForm">
                <!-- Row 1: Model & Year -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Vehicle Model</label>
                        <input type="text" name="car_model" placeholder="e.g. Toyota RAV4" required>
                    </div>
                    <div class="form-group">
                        <label>Year / Version</label>
                        <input type="number" name="car_year" placeholder="2020" min="1990" max="2026" required>
                    </div>
                </div>

                <!-- Row 2: Date & Time -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Preferred Date</label>
                        <input type="date" name="book_date" id="book_date" required>
                    </div>
                    <div class="form-group">
                        <label>Preferred Time</label>
                        <input type="time" name="book_time" id="book_time" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:20px;">
                    <label>License Plate</label>
                    <input type="text" name="car_plate" placeholder="e.g. CE 123 AB" required>
                </div>

                <div class="form-group" style="margin-bottom:20px;">
                    <label>Describe the Symptoms</label>
                    <textarea name="problem_desc" rows="4" placeholder="What is wrong with the car?" required></textarea>
                </div>

                <button type="submit" name="book_repair" class="btn-submit">Confirm Appointment</button>
            </form>
        </div>
    </div>

    <script>
        // --- JAVASCRIPT VALIDATION ---
        const dateInput = document.getElementById('book_date');
        const timeInput = document.getElementById('book_time');

        // 1. Prevent selecting past dates
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);

        // 2. Alert if Sunday is picked
        dateInput.addEventListener('change', function() {
            const day = new Date(this.value).getUTCDay();
            if (day === 0) {
                alert("We are closed on Sundays. Please select Monday to Saturday.");
                this.value = "";
            }
        });

        // 3. Alert if time is outside 8am - 5pm
        timeInput.addEventListener('change', function() {
            const time = this.value;
            const hour = parseInt(time.split(':')[0]);
            if (hour < 8 || hour >= 17) {
                alert("Please select a time between 08:00 AM and 05:00 PM.");
                this.value = "";
            }
        });
    </script>
</body>
</html>