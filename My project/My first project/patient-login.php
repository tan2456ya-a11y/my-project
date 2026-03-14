<?php
include "db.php";

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM patients 
WHERE email='$email' AND password='$password'";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{

echo "Login Successful";

}
else{

echo "Invalid Login";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Patient Login</title>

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

.register{
text-align:center;
margin-top:10px;
}

.register a{
text-decoration:none;
color:#198754;
font-weight:bold;
}

</style>

</head>

<body>

<form method="post">

<h2>Patient Login</h2>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

<div class="register">
Don't have an account? <a href="patient-register.php">Register</a>
</div>

</form>

</body>
</html>