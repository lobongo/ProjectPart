<?php
include 'db.php'; $id=$_GET['id'] ?? ''; 
$stmt=mysqli_prepare($conn,"SELECT * FROM volunteers WHERE volunteer_id=?"); 
mysqli_stmt_bind_param($stmt,'s',$id); 
mysqli_stmt_execute($stmt); 
$result=mysqli_stmt_get_result($stmt); 
$v=mysqli_fetch_assoc($result);
?><!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Registration Confirmed</title>
<link rel="stylesheet" href="v.css">
</head>
<body>
<div class="confirm-box">
<h1>StrayCare</h1>
<h2>Registration Confirmed!</h2>
<?php 
if($v){ 
?>
<p>Your registration was saved successfully.</p>
<p>
<b>Volunteer ID:</b> 
<?php 
echo htmlspecialchars($v['volunteer_id']); 
?>
</p>
<p>
<b>Name:</b> 
<?php
echo htmlspecialchars($v['name']); 
?>
</p>
<p>
<b>Mobile:</b> 
<?php 
echo htmlspecialchars($v['phone']); 
?>
</p>
<p>
<b>Area:</b> 
<?php 
echo htmlspecialchars($v['area']); 
?>
</p>
<p>
<b>Tasks:</b> 
<?php 
echo htmlspecialchars($v['tasks']); 
?>
</p>
<p>
<b>Availability:</b> 
<?php
echo htmlspecialchars($v['availability']); 
?>
</p>
<p>
<b>Vehicle:</b> 
<?php 
echo htmlspecialchars($v['vehicle']); 
?>
</p>
<?php
 } else { 
?>
<p>Registration details not found.</p>
<?php 
} 
?>
<a href="register.php">Register Another Volunteer</a>
<br><br>
<a href="volunteers.php">View Volunteer List</a>
</div>
</body>
</html>
