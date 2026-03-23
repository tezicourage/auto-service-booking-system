<?php
session_start();
// ✅ Fixed path to login
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

/* ===== GLOBAL ===== */
body {
    margin:0;
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg, #004aad, #c00000);
}

/* ===== NAVBAR ===== */
.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 30px;
    background:rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    color:white;
}

.navbar h1 {
    margin:0;
    font-weight:600;
}

.navbar .right {
    display:flex;
    align-items:center;
    gap:15px;
}

.navbar span {
    font-size:14px;
}

.navbar a {
    text-decoration:none;
    background:white;
    color:#004aad;
    padding:8px 15px;
    border-radius:20px;
    font-weight:600;
    transition:0.3s;
}

.navbar a:hover {
    background:#c00000;
    color:white;
}

/* ===== DASHBOARD ===== */
.dashboard {
    max-width:1200px;
    margin:40px auto;
    padding:20px;
}

/* TITLE */
.title {
    color:white;
    margin-bottom:20px;
}

/* ===== CARDS GRID ===== */
.cards {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px,1fr));
    gap:20px;
}

/* ===== CARD ===== */
.card {
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.card::before {
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:5px;
    background:linear-gradient(to right,#004aad,#c00000);
}

.card:hover {
    transform:translateY(-8px) scale(1.02);
}

/* ICON */
.icon {
    font-size:30px;
    margin-bottom:10px;
}

/* TEXT */
.card h3 {
    margin:10px 0;
    color:#004aad;
}

.card p {
    color:#555;
    font-size:14px;
}

/* BUTTON */
.card a {
    display:inline-block;
    margin-top:15px;
    padding:8px 15px;
    background:#004aad;
    color:white;
    border-radius:8px;
    font-size:14px;
    transition:0.3s;
}

.card a:hover {
    background:#c00000;
}

/* FOOTER SMALL */
.footer {
    text-align:center;
    color:white;
    margin-top:40px;
    font-size:14px;
    opacity:0.8;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>🚗 NCYMOTORS Admin</h1>

    <div class="right">
        <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<!-- DASHBOARD -->
<div class="dashboard">

<h2 class="title">Dashboard Overview</h2>

<div class="cards">

    <div class="card">
        <div class="icon">📋</div>
        <h3>All Bookings</h3>
        <p>View all customer repair requests and monitor activity.</p>
        <a href="view_bookings.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">🧑‍🔧</div>
        <h3>Assign Mechanics</h3>
        <p>Assign available mechanics to pending repair jobs.</p>
        <a href="assign.php">Assign Now</a>
    </div>

    <div class="card">
        <div class="icon">📦</div>
        <h3>Manage Inventory</h3>
        <p>Track spare parts, tools, and stock availability.</p>
        <a href="../inventory.php">Manage</a>
    </div>

</div>

<div class="footer">
    © 2026 NCYMOTORS • Admin Panel
</div>

</div>

</body>
</html>