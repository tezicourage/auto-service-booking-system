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

<?php include("includes/footer.php"); ?>