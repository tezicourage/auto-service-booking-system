<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include("config/db.php");

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if($password == $user['password']){ // Note: You should use password_verify() in production
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            // ✅ Redirect correctly to the new folders
            if($user['role'] == 'admin'){
                header("Location: admin/dashboard.php");
                exit();
            }
            elseif($user['role'] == 'mechanic'){
                header("Location: mechanic/dashboard.php");
                exit();
            }
            elseif($user['role'] == 'user'){  
                header("Location: user/dashboard.php");
                exit();
            }
            else{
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Car Repair System</title>
<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f4f6f9;}
header
{background:black;color:white;
padding:15px 30px;display:flex;
justify-content:space-between;
align-items:center;
}
nav a
{color:white;
margin-left:20px;font-weight
:bold;text-decoration:none;
}
nav a:hover{color:#ffdddd;}
.login-container
{
    display:flex;
min-height:90vh;
}
.login-left
{flex:1;
background:linear-gradient(rgba(0,74,173,0.8),rgba(192,0,0,0.8)),
 url('assets/images/mix.jpeg');
 background-size:cover;
 background-position:center;
 color:white;
 display:flex;
 flex-direction:column;
 justify-content:center;
 align-items:center;
 text-align:center;
 padding:40px;
}
.login-left h1
{
    font-size:40px;
    margin-bottom:20px;
}
.login-left p
{
    font-size:18px;
max-width:400px;
}
.login-right{flex:1;
display:flex;
justify-content:center;
align-items:center
;background:white;
}
.login-box
{
    width:350px;}
.login-box h2
{
    color:#c00000;
margin-bottom:20px;
text-align:center;
}
.login-box input
{
    width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:5px;
font-size:16px;
}
.login-box button
{width:100%;
padding:12px;
background:#004aad;
border:none;
color:white;
font-size:16px;
border-radius:5px;
cursor:pointer;
transition:0.3s;
}
.login-box button:hover
{
    background:#c00000;
}
.error
{color:red;
text-align:center;
margin-bottom:10px;}
.register-link
{text-align:center;
margin-top:15px;}
.register-link a{color:#004aad;font-weight:bold;}
footer{background:black;
color:white;
text-align:center;
padding:15px;}
@media(max-width:900px){.login-container{flex-direction:column;}.login-left{padding:60px 20px;}}
</style>
</head>
<body>

<header>
<h2>NCYMOTORS</h2>
<nav>
<a href="index.php">Home</a>
<a href="services.php">Services</a>
<a href="contact.php">Contact</a>
</nav>
</header>

<section class="login-container">
<div class="login-left">
<h1>Welcome Back</h1>
<p>Login to manage your bookings, schedule car repairs, and connect with professional mechanics easily.</p>
</div>

<div class="login-right">
<div class="login-box">
<h2>User Login</h2>

<?php if($error != ""){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">
<input type="email" name="email" placeholder="Email Address" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>

<div class="register-link">
<p>Don't have an account?</p>
<a href="registration.php">Create Account</a>
</div>
</div>
</div>
</section>

<footer>
<p>© 2026 NCYMOTORS</p>
</footer>

</body>
</html>