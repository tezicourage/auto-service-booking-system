<?php

$conn = new mysqli("localhost","root","","garage_db");

if($conn->connect_error){
    die("Connection failed");
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$car_model = $_POST['car_model'];
$problem = $_POST['problem'];
$booking_date = $_POST['booking_date'];

$sql = "INSERT INTO bookings(fullname,email,phone,car_model,problem,booking_date)
VALUES('$fullname','$email','$phone','$car_model','$problem','$booking_date')";

if($conn->query($sql)){
    echo "Booking Successful ✅";
}else{
    echo "Booking Failed ❌";
}

?>