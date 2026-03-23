<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NCYMOTORS</title>
<style>
body {margin:0;font-family:'Segoe UI',sans-serif;background:#f5f7fa;color:#333;}
a{text-decoration:none;color:#fff;}
.navbar{background:#cf2929;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;}
.navbar h1{margin:0;font-size:24px;}
.navbar a{color:white;margin-left:20px;font-weight:bold;padding:8px 15px;border-radius:5px;transition:0.3s;}
.navbar a:hover{background:#a00000;}
.dashboard{max-width:1200px;margin:30px auto;padding:0 20px;}
.cards{display:flex;flex-wrap:wrap;gap:20px;}
.card{flex:1 1 250px;background:#0074d9;color:white;border-radius:10px;padding:20px;box-shadow:0 5px 15px rgba(0,0,0,0.2);transition:transform 0.3s, background 0.3s;}
.card:hover{transform:translateY(-5px);background:#005bb5;}
.card h3{margin:0 0 10px 0;font-size:20px;}
.card p{margin:0;font-size:16px;}
@media(max-width:768px){.cards{flex-direction:column;}}
</style>
</head>
<body>

<div class="navbar">
<h1>User Dashboard</h1>
<div>
<span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
<a href="../logout.php">Logout</a>
</div>
</div>

<div class="dashboard">
<div class="cards">
    <div class="card">
        <h3>Book a Repair</h3>
        <p>Schedule your car repair with trusted mechanics.</p>
        <a href="book_repair.php" style="color:yellow;"><b>Go</b></a>
    </div>
    <div class="card">
        <h3>My Bookings</h3>
        <p>Check the status of your repair bookings.</p>
        <a href="my_bookings.php" style="color:yellow;"><b>Go</b></a>
    </div>
</div>
</div>

</body>
</html>