<?php
include("config/db.php");

$error = "";
$success = "";

if(isset($_POST['register'])){
    $full_name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']); 

    // Use Prepared Statement for safety
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $error = "This email is already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(full_name, email, phone, password, role, created_at) VALUES(?, ?, ?, ?, ?, NOW())");
        $role = 'user';
        $stmt->bind_param("sssss", $full_name, $email, $phone, $password, $role);
        
        if($stmt->execute()){
            $success = "Registration successful! You can now login.";
        } else {
            $error = "System Error: " . $conn->error;
        }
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
    --secondary-red: #e74c3c;
    --primary-blue: #004aad;
    --bg-light: #f4f6f9;
    --white: #ffffff;
    --text-muted: #666;
    --radius: 15px;
    --shadow: 0 15px 35px rgba(0,0,0,0.1);
    --transition: all 0.3s ease;
}

/* --- LAYOUT WRAPPER --- */
.register-page-wrapper {
    display: flex;
    min-height: calc(100vh - 70px);
    width: 100%;
}

/* Left Section: Branding & Info */
.register-visual {
    flex: 1.2;
    background: linear-gradient(rgba(0, 74, 173, 0.75), rgba(192, 57, 43, 0.75)), 
                url('assets/images/mix.jpeg') center/cover no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: var(--white);
    padding: 60px;
}

.register-visual h1 { font-size: clamp(30px, 5vw, 48px); font-weight: 700; margin-bottom: 20px; }
.register-visual p { font-size: 18px; max-width: 450px; line-height: 1.6; opacity: 0.9; }

/* Right Section: Form Area */
.register-form-area {
    flex: 1;
    background: var(--bg-light);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
}

.register-card {
    background: var(--white);
    width: 100%;
    max-width: 450px;
    padding: 40px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border-top: 5px solid var(--primary-red);
}

.register-card h2 {
    text-align: center;
    color: var(--primary-red);
    margin-bottom: 30px;
    font-size: 26px;
    font-weight: 600;
}

/* --- REUSABLE FORM COMPONENTS --- */
.form-group { margin-bottom: 18px; }
.form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #444; }

input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #eee;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
    box-sizing: border-box;
    transition: var(--transition);
}

input:focus {
    outline: none;
    border-color: var(--primary-blue);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(0, 74, 173, 0.05);
}

.btn-register {
    width: 100%;
    padding: 14px;
    background: var(--primary-blue);
    color: var(--white);
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    margin-top: 15px;
}

.btn-register:hover {
    background: var(--primary-red);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(192, 57, 43, 0.3);
}

/* --- STATUS BANNERS --- */
.alert {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 14px;
    font-weight: 500;
    border-left: 5px solid;
}
.alert-error { background: #f8d7da; color: #721c24; border-left-color: #dc3545; }
.alert-success { background: #d4edda; color: #155724; border-left-color: #28a745; }

.footer-links { text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-muted); }
.footer-links a { color: var(--primary-blue); font-weight: 600; text-decoration: none; }
.footer-links a:hover { text-decoration: underline; }

/* ==========================================
   RESPONSIVENESS
   ========================================== */
@media (max-width: 900px) {
    .register-page-wrapper { flex-direction: column; }
    .register-visual { padding: 80px 20px; flex: none; }
    .register-form-area { padding: 40px 20px; }
    .register-card { margin-top: -60px; } /* Create the overlapping card effect */
}

@media (max-width: 500px) {
    .register-card { padding: 30px 20px; }
    .register-visual h1 { font-size: 28px; }
}
</style>

<main class="register-page-wrapper">
    <!-- Branding Section -->
    <div class="register-visual">
        <h1>Join NCYMOTORS</h1>
        <p>Create an account to book your vehicle services, track repairs in real-time, and access our premium spare parts store.</p>
    </div>

    <!-- Form Section -->
    <div class="register-form-area">
        <div class="register-card">
            <h2>User Registration</h2>

            <!-- Feedback Messages -->
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" id="regForm">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="e.g. John Doe" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="e.g. john@example.com" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="e.g. 6XXXXXXXX" required>
                </div>

                <div class="form-group">
                    <label>Create Password</label>
                    <input type="password" name="password" id="pass" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" id="conf" placeholder="••••••••" required>
                </div>

                <button type="submit" name="register" class="btn-register">Create Account</button>
            </form>

            <div class="footer-links">
                <p>Already have an account? <a href="login.php">Login Here</a></p>
            </div>
        </div>
    </div>
</main>

<script>
// Frontend Password Match Validation
document.getElementById("regForm").addEventListener("submit", function(e){
    const pass = document.getElementById("pass").value;
    const conf = document.getElementById("conf").value;
    if(pass !== conf){
        alert("Passwords do not match! Please check again.");
        e.preventDefault();
    }
});
</script>

<?php include("includes/footer.php"); ?>