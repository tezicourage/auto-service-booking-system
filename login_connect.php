<?php
session_start();

$conn = new mysqli("localhost","root","","garage");

if($conn->connect_error){
    die("Connection Failed");
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE email='$email' AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0){

    $_SESSION['admin'] = $email;

    header("Location: dashboard.php");

}else{

    echo "Invalid Login Details";

}
?>