<?php
session_start();

// 1. Clear all session data immediately for security
session_unset();
session_destroy();

// 2. Set the redirect destination
$redirect_url = "login.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signing Out | NCYMOTORS</title>
    <!-- Automatic redirect after 2 seconds -->
    <meta http-equiv="refresh" content="2;url=<?php echo $redirect_url; ?>">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           REUSABLE DESIGN SYSTEM
           ========================================== */
        :root {
            --primary-red: #c0392b;
            --primary-blue: #004aad;
            --bg-light: #f4f6f9;
            --white: #ffffff;
            --radius: 15px;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* --- LOGOUT CARD --- */
        .logout-card {
            background: var(--white);
            padding: 40px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
            max-width: 400px;
            width: 90%;
            border-top: 5px solid var(--primary-red);
            animation: fadeInUp 0.6s ease-out;
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: #fff5f5;
            color: var(--primary-red);
            font-size: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
        }

        h1 { font-size: 22px; color: #333; margin-bottom: 10px; }
        p { color: #777; font-size: 14px; margin-bottom: 25px; }

        /* --- LOADING SPINNER --- */
        .spinner {
            width: 30px;
            height: 30px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--primary-blue);
            border-radius: 50%;
            margin: 0 auto;
            animation: spin 1s linear infinite;
        }

        /* --- ANIMATIONS --- */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Mobile Adjustments */
        @media (max-width: 480px) {
            .logout-card { padding: 30px 20px; }
            h1 { font-size: 18px; }
        }
    </style>
</head>
<body>

    <div class="logout-card">
        <div class="icon-circle">👋</div>
        <h1>Signing Out...</h1>
        <p>Thank you for using NCYMOTORS. We are securing your account and redirecting you to the login page.</p>
        
        <div class="spinner"></div>

        <div style="margin-top: 20px; font-size: 12px; color: #aaa;">
            Redirecting in 2 seconds...
        </div>
    </div>

</body>
</html>