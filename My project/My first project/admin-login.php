<?php

if(isset($_POST['login']))
{

$username=$_POST['username'];
$password=$_POST['password'];

if($username=="tanya12" && $password=="tanya1234")
{
header("Location: dashboard.php");
}
else{
echo "Wrong Login";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<style>

body{
background:#f8f9fa;
font-family:Arial;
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
background:#dc3545;
color:white;
border:none;
}

</style>

</head>

<body>

<form method="post">

<h2>Admin Login</h2>

<input type="text" name="username" placeholder="Admin Username">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>

</body>
</html>