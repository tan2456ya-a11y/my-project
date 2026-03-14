<?php
include "db.php";

if(isset($_POST['register']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

$query="INSERT INTO patients(name,email,password)
VALUES('$name','$email','$password')";

mysqli_query($conn,$query);

echo "Registration Successful";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Patient Register</title>

<style>

body{
font-family:Arial;
background:#e9ecef;
}

form{
width:350px;
margin:120px auto;
background:white;
padding:30px;
box-shadow:0 0 10px #ccc;
}

input{
width:100%;
padding:10px;
margin:10px 0;
}

button{
width:100%;
padding:10px;
background:#198754;
color:white;
border:none;
}

</style>

</head>

<body>

<form method="post">

<h2>Patient Register</h2>

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

</body>
</html>