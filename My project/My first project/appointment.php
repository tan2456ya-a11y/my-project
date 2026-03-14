<?php
include "db.php";

if(isset($_POST['submit']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$disease=$_POST['disease'];

$query="INSERT INTO patients(name,email,phone,disease)
VALUES('$name','$email','$phone','$disease')";

mysqli_query($conn,$query);

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
padding:20px;
}

/* container */

.container{
background:white;
padding:30px;
width:100%;
max-width:400px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.container h2{
text-align:center;
margin-bottom:20px;
color:#333;
}

/* form */

input,select{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
font-size:14px;
}

/* button */

button{
width:100%;
padding:12px;
background:#007bff;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#0056b3;
}

/* success message */

#msg{
text-align:center;
margin-top:10px;
color:green;
font-weight:bold;
}

/* appointment slip */

.slip{
display:none;
margin-top:20px;
border:2px dashed #007bff;
padding:20px;
border-radius:10px;
background:#f9fbff;
}

.slip h3{
text-align:center;
margin-bottom:15px;
color:#007bff;
}

.slip p{
margin:8px 0;
font-size:15px;
}

.print-btn{
margin-top:15px;
background:#28a745;
}

.print-btn:hover{
background:#1e7e34;
}

/* responsive */

@media(max-width:500px){

.container{
padding:20px;
}

input,select{
font-size:13px;
}

}

</style>
</head>

<body>

<div class="container">

<h2>Book Appointment</h2>

<form id="appointmentForm">

<input type="text" id="name" placeholder="Patient Name" required>

<input type="email" id="email" placeholder="Email" required>

<input type="date" id="date" required>

<select id="doctor">

<option value="">Select Doctor</option>
<option>Dr. Sharma</option>
<option>Dr. Singh</option>
<option>Dr. Khan</option>

</select>

<button type="submit">Book Appointment</button>

</form>

<p id="msg"></p>

<!-- Appointment Slip -->

<div id="slip" class="slip">

<h3>Hospital Appointment Slip</h3>

<p><b>Appointment ID:</b> <span id="aid"></span></p>

<p><b>Name:</b> <span id="sname"></span></p>

<p><b>Email:</b> <span id="semail"></span></p>

<p><b>Date:</b> <span id="sdate"></span></p>

<p><b>Doctor:</b> <span id="sdoctor"></span></p>

<button class="print-btn" onclick="printSlip()">Print Slip</button>

</div>

</div>

<script>

document.getElementById("appointmentForm").addEventListener("submit", function(e){

e.preventDefault();

let name=document.getElementById("name").value;
let email=document.getElementById("email").value;
let date=document.getElementById("date").value;
let doctor=document.getElementById("doctor").value;

if(name=="" || email=="" || date=="" || doctor==""){

alert("Please fill all fields");
return;

}

/* generate appointment id */

let appointmentID="APT"+Math.floor(Math.random()*10000);

/* show slip */

document.getElementById("slip").style.display="block";

document.getElementById("aid").innerText=appointmentID;
document.getElementById("sname").innerText=name;
document.getElementById("semail").innerText=email;
document.getElementById("sdate").innerText=date;
document.getElementById("sdoctor").innerText=doctor;

document.getElementById("msg").innerHTML="Appointment Booked Successfully";

});

/* print function */

function printSlip(){

let slip=document.getElementById("slip").innerHTML;

let newWindow=window.open("","","width=600,height=600");

newWindow.document.write("<h2 style='text-align:center'>Hospital Appointment Slip</h2>");
newWindow.document.write(slip);

newWindow.print();

}

</script>

</body>
</html>