<?php
include("config/db.php");

$error = "";
$success = "";

if(isset($_POST['register'])){
    $full_name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']); 

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $error = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(full_name,email,phone,password,role,created_at) VALUES(?,?,?,?,?,NOW())");
        $role = 'user';
        $stmt->bind_param("sssss", $full_name, $email, $phone, $password, $role);
        if($stmt->execute()){
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

// ✅ Logic done, include header
include("includes/header.php");
?>

<style>
/* ===== REGISTER SPECIFIC CSS ONLY ===== */
.register-container { display:flex; min-height:85vh; }
.register-left {
    flex:1;
    background:linear-gradient(rgba(0,74,173,0.8),rgba(192,0,0,0.8)), url('assets/images/mix.jpeg') center/cover;
    color:white; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:40px;
}
.register-left h1 { font-size:40px; margin-bottom:20px; }
.register-left p { font-size:18px; max-width:400px; }
.register-right { flex:1; display:flex; justify-content:center; align-items:center; background:white; }
.register-box { width:380px; }
.register-box h2 { color:#c00000; margin-bottom:20px; text-align:center; }
.register-box input { width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; font-size:16px; font-family:inherit;}
.register-box button { width:100%; padding:12px; background:#004aad; border:none; color:white; font-size:16px; border-radius:5px; cursor:pointer; transition:0.3s; font-weight:bold;}
.register-box button:hover { background:#c00000; }
.error { color:red; text-align:center; margin-bottom:10px; }
.success { color:green; text-align:center; margin-bottom:10px; }
.login-link { text-align:center; margin-top:15px; }
.login-link a { color:#004aad; font-weight:bold; }
@media(max-width:900px){ .register-container{flex-direction:column;} .register-left{padding:60px 20px;} }
</style>

<section class="register-container">
    <div class="register-left">
        <h1>Create Account</h1>
        <p>Join our platform to book car repairs easily, connect with professional mechanics, and manage your vehicle services online.</p>
    </div>

    <div class="register-right">
        <div class="register-box">
            <h2>User Registration</h2>
            <?php if($error) echo "<p class='error'>$error</p>"; ?>
            <?php if($success) echo "<p class='success'>$success</p>"; ?>

            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <input type="password" name="password" placeholder="Password" required id="pass">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required id="conf">
                <button type="submit" name="register">Create Account</button>
            </form>

            <div class="login-link">
                <p>Already have an account?</p>
                <a href="login.php">Login Here</a>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelector("form").addEventListener("submit", function(e){
    if(document.getElementById("pass").value !== document.getElementById("conf").value){
        alert("Passwords do not match!");
        e.preventDefault();
    }
});
</script>

<?php include("includes/footer.php"); ?>