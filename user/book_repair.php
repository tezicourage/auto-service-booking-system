<?php
session_start();
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$success = false;
if(isset($_POST['book_repair'])){
    // Sanitize inputs
    $model = mysqli_real_escape_string($conn, $_POST['car_model']);
    $plate = mysqli_real_escape_string($conn, $_POST['car_plate']);
    $desc = mysqli_real_escape_string($conn, $_POST['problem_desc']);
    $uid = $_SESSION['user_id'];

    $sql = "INSERT INTO bookings (user_id, car_model, car_plate, problem_desc, status) 
            VALUES ('$uid', '$model', '$plate', '$desc', 'Pending')";
    
    if($conn->query($sql)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Repair | NCYMOTORS</title>
    <!-- Poppins Font is imported in user_nav.php usually, but including here for safety -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE DESIGN TOKENS
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --secondary-red: #e74c3c;
            --dark-blue: #004aad;
            --bg-light: #f4f6f9;
            --text-main: #333;
            --text-muted: #666;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.08);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
        }

        /* --- LAYOUT --- */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .form-card {
            max-width: 600px;
            margin: 0 auto;
            background: var(--white);
            padding: 40px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border-top: 5px solid var(--primary-red);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            margin: 0;
            color: var(--dark-blue);
            font-size: 24px;
            font-weight: 700;
        }

        .form-header p {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 5px;
        }

        /* --- FORM ELEMENTS --- */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        input[type="text"], 
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-family: inherit;
            font-size: 15px;
            box-sizing: border-box;
            transition: var(--transition);
            background-color: #fafafa;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            background-color: var(--white);
            box-shadow: 0 0 0 4px rgba(0, 74, 173, 0.05);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(90deg, var(--primary-red), var(--secondary-red));
            color: var(--white);
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(192, 57, 43, 0.3);
        }

        /* --- NOTIFICATIONS --- */
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
            border-left: 5px solid #28a745;
            font-weight: 500;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--dark-blue);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* ==========================================
           RESPONSIVENESS
           ========================================== */
        @media (max-width: 650px) {
            .form-card {
                padding: 25px 20px;
                margin: 0 10px;
            }
            .form-header h2 { font-size: 20px; }
        }
    </style>
</head>
<body>

    <!-- Reusable Navbar -->
    <?php include("includes/user_nav.php"); ?>

    <div class="container">
        <div class="form-card">
            
            <div class="form-header">
                <h2>Schedule a Repair</h2>
                <p>Provide your vehicle details and the issues you're facing.</p>
            </div>

            <!-- Success Alert Box -->
            <?php if($success): ?>
                <div class="alert-success">
                    <strong>Success!</strong> Your booking request has been submitted. 
                    Check your dashboard for updates.
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="car_model">Car Model & Year</label>
                    <input type="text" id="car_model" name="car_model" placeholder="e.g. Toyota Corolla 2015" required>
                </div>

                <div class="form-group">
                    <label for="car_plate">Plate Number</label>
                    <input type="text" id="car_plate" name="car_plate" placeholder="e.g. NW-456-BB" required>
                </div>

                <div class="form-group">
                    <label for="problem_desc">What symptoms does the car have?</label>
                    <textarea id="problem_desc" name="problem_desc" placeholder="e.g. Engine makes a clicking sound, AC is not blowing cold..." required></textarea>
                </div>

                <button type="submit" name="book_repair" class="btn-submit">Submit Repair Request</button>
            </form>

            <a href="dashboard.php" class="back-link">← Return to Dashboard</a>
        </div>
    </div>

</body>
</html>