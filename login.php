<?php
session_start();
include("config/db.php");

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Using Prepared Statements for security
    $sql = "SELECT id, full_name, password, role FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("CRITICAL SQL ERROR: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        // Verification logic
        if($password == $user['password']){ 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            // Redirect based on role
            if($user['role'] == 'admin'){ 
                header("Location: admin/dashboard.php"); 
                exit(); 
            } elseif($user['role'] == 'mechanic'){ 
                header("Location: mechanic/dashboard.php"); 
                exit(); 
            } elseif($user['role'] == 'user'){ 
                header("Location: user/dashboard.php"); 
                exit(); 
            } else { 
                header("Location: index.php"); 
                exit(); 
            }
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not registered!";
    }
}

// Include the global header once
include("includes/header.php");
?>

<style>
/* ==========================================
   REUSABLE DESIGN SYSTEM (CSS VARIABLES)
   ========================================== */
:root {
    --primary-red: #c0392b;
    --primary-blue: #004aad;
    --white: #ffffff;
    --text-muted: #666;
    --bg-light: #f4f6f9;
    --shadow: 0 15px 35px rgba(0,0,0,0.1);
    --radius: 12px;
    --transition: all 0.3s ease;
}

/* --- LAYOUT --- */
.login-page-wrapper {
    display: flex;
    min-height: calc(100vh - 70px);
    width: 100%;
}

/* Left Section: Visual/Branding */
.login-visual {
    flex: 1.2;
    background: linear-gradient(rgba(0, 74, 173, 0.7), rgba(192, 57, 43, 0.7)), 
                url('assets/images/mix.jpeg') center/cover no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: var(--white);
    padding: 60px;
}

.login-visual h1 { font-size: 48px; font-weight: 700; margin-bottom: 20px; text-shadow: 2px 2px 10px rgba(0,0,0,0.3); }
.login-visual p { font-size: 18px; max-width: 500px; line-height: 1.6; opacity: 0.9; }

/* Right Section: The Form Area */
.login-form-area {
    flex: 1;
    background: var(--bg-light);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
}

.login-card {
    background: var(--white);
    width: 100%;
    max-width: 400px;
    padding: 40px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.login-card h2 {
    text-align: center;
    color: var(--primary-red);
    margin-bottom: 30px;
    font-size: 26px;
    font-weight: 600;
}

/* --- FORM GROUPING --- */
.form-group { margin-bottom: 20px; }
.form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #444; }

input[type="email"], 
input[type="password"] {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #eee;
    border-radius: 8px;
    font-size: 15px;
    font-family: inherit;
    box-sizing: border-box;
    transition: var(--transition);
}

input:focus {
    outline: none;
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 4px rgba(0, 74, 173, 0.05);
}

.btn-login {
    width: 100%;
    padding: 15px;
    background: var(--primary-blue);
    color: var(--white);
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    margin-top: 10px;
}

.btn-login:hover {
    background: var(--primary-red);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(192, 57, 43, 0.3);
}

.error-banner {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 14px;
    border-left: 4px solid #dc3545;
}

.footer-links {
    text-align: center;
    margin-top: 25px;
    font-size: 14px;
    color: var(--text-muted);
}

.footer-links a { color: var(--primary-blue); font-weight: 600; text-decoration: none; }
.footer-links a:hover { text-decoration: underline; }

/* ==========================================
   RESPONSIVENESS
   ========================================== */
@media (max-width: 1024px) {
    .login-visual { padding: 40px; }
    .login-visual h1 { font-size: 36px; }
}

@media (max-width: 850px) {
    .login-page-wrapper { flex-direction: column; }
    .login-visual { padding: 80px 20px; flex: none; }
    .login-visual p { font-size: 16px; }
    .login-form-area { padding: 40px 20px; }
    .login-card { margin-top: -50px; } /* Create overlap effect */
}
</style>

<main class="login-page-wrapper">
    <!-- Branding Section -->
    <div class="login-visual">
        <h1>Welcome Back</h1>
        <p>Your one-stop digital platform to manage bookings, track repair progress, and keep your vehicle in top performance.</p>
    </div>

    <!-- Form Section -->
    <div class="login-form-area">
        <div class="login-card">
            <h2>User Login</h2>

            <?php if($error != ""): ?>
                <div class="error-banner"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="e.g. john@example.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" name="login" class="btn-login">Sign In</button>
            </form>

            <div class="footer-links">
                <p>Don't have an account? <a href="register.php">Create Account</a></p>
            </div>
        </div>
    </div>
</main>

<?php include("includes/footer.php"); ?>