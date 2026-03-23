<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>



<h1>Welcome to WhiteGarage Admin Dashboard</h1>

<a href="logout.php">Logout</a>