<?php
session_start();
include("config/db.php");

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT id, full_name, password, role FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);

    // ✅ This checks if the query failed and tells you WHY
    if (!$stmt) {
        die("CRITICAL SQL ERROR: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if($password == $user['password']){ 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            if($user['role'] == 'admin'){ header("Location: admin/dashboard.php"); exit(); }
            elseif($user['role'] == 'mechanic'){ header("Location: mechanic/dashboard.php"); exit(); }
            elseif($user['role'] == 'user'){ header("Location: user/dashboard.php"); exit(); }
            else{ header("Location: index.php"); exit(); }
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not registered!";
    }
}

// ✅ Now that logic is done, include the global header
include("includes/header.php");
?>

<style>
/* ===== LOGIN SPECIFIC CSS ONLY ===== */
.login-container { display:flex; min-height:85vh; }
.login-left {
    flex:1;
    background:linear-gradient(rgba(0,74,173,0.8),rgba(192,0,0,0.8)), url('assets/images/mix.jpeg') center/cover;
    color:white; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:40px;
}
.login-left h1 { font-size:40px; margin-bottom:20px; }
.login-left p { font-size:18px; max-width:400px; }
.login-right { flex:1; display:flex; justify-content:center; align-items:center; background:white; }
.login-box { width:350px; }
.login-box h2 { color:#c00000; margin-bottom:20px; text-align:center; }
.login-box input { width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; font-size:16px; font-family:inherit;}
.login-box button { width:100%; padding:12px; background:#004aad; border:none; color:white; font-size:16px; border-radius:5px; cursor:pointer; transition:0.3s; font-weight:bold;}
.login-box button:hover { background:#c00000; }
.error { color:red; text-align:center; margin-bottom:10px; }
.register-link { text-align:center; margin-top:15px; }
.register-link a { color:#004aad; font-weight:bold; }
@media(max-width:900px){ .login-container{flex-direction:column;} .login-left{padding:60px 20px;} }
</style>

<section class="login-container">
    <div class="login-left">
        <h1>Welcome Back</h1>
        <p>Login to manage your bookings, schedule car repairs, and connect with professional mechanics easily.</p>
    </div>

    <div class="login-right">
        <div class="login-box">
            <h2>User Login</h2>
            <?php if($error != "") echo "<p class='error'>$error</p>"; ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>

            <div class="register-link">
                <p>Don't have an account?</p>
                <a href="register.php">Create Account</a>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?><?php
session_start();
include("config/db.php");

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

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

        // Security Note: In a real app, use password_verify($password, $user['password'])
        if($password == $user['password']){ 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            if($user['role'] == 'admin'){ header("Location: admin/dashboard.php"); exit(); }
            elseif($user['role'] == 'mechanic'){ header("Location: mechanic/dashboard.php"); exit(); }
            elseif($user['role'] == 'user'){ header("Location: user/dashboard.php"); exit(); }
            else{ header("Location: index.php"); exit(); }
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not registered!";
    }
}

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
    min-height: calc(100vh - 70px); /* Adjusts for header height */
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

/* Right Section: The Form */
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

/* --- REUSABLE FORM COMPONENTS --- */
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

.footer-links a {
    color: var(--primary-blue);
    font-weight: 600;
    text-decoration: none;
}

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
    .login-card { margin-top: -50px; } /* Overlaps slightly with visual area */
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