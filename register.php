<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>

<style>
body{
    font-family: Arial;
    background:#f4f4f4;
    text-align:center;
}

form{
    width:400px;
    margin:auto;
    background:white;
    padding:30px;
    margin-top:80px;
    box-shadow:0px 0px 10px #ccc;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:12px;
    background:#007BFF;
    color:white;
    border:none;
    font-size:16px;
    cursor:pointer;
}
</style>

</head>

<body>

<form action="register_process.php" method="POST">

<h2>User Registration</h2>

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

</body>
</html>