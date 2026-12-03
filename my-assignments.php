<?php 
include 'db.php';
$vid=$_GET['id'] ?? ''; 
$result=null; 
if($vid!=''){ 
$stmt=mysqli_prepare($conn,"SELECT * FROM assignments WHERE volunteer_id=? ORDER BY assignment_date");
mysqli_stmt_bind_param($stmt,'s',$vid);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
} 
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Assignments</title>
<link rel="stylesheet" href="v.css">
</head>
<body>
<h1>StrayCare</h1>
<h2>My Assignments</h2>
<form method="get">
<label>Enter Volunteer ID</label>
<input name="id" placeholder="e.g. V11" value="
<?php 
echo htmlspecialchars($vid); 
?>
">
<button>Show Assignments</button>
</form>
<?php 
if($result){ 
?>
<table>
<tr>
<th>Task</th>
<th>Date</th>
<th>Status</th>
</tr>
<?php 
while($r=mysqli_fetch_assoc($result)){ 
?>
<tr>
<td>
<?php 
echo htmlspecialchars($r['task_name']);
 ?>
</td>
<td>
<?php 
echo htmlspecialchars($r['assignment_date']); 
?>
</td>
<td>
<?php 
echo htmlspecialchars($r['status']); 
?>
</td>
</tr>
<?php 
}
?>
</table>
<?php 
} 
?>
<a href="register.php">Registration</a>
</body>
</html>
