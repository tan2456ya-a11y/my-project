<?php
include "db.php";

$query="SELECT * FROM patients";
$result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
padding:40px;
}

table{
width:80%;
margin:auto;
border-collapse:collapse;
background:white;
}

th,td{
padding:12px;
border:1px solid #ccc;
text-align:center;
}

th{
background:#0b6efd;
color:white;
}

h2{
text-align:center;
}

</style>

</head>

<body>

<h2>Registered Patients</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>