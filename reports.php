<?php 
include 'db.php'; $total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM volunteers"))['n']; 
$available=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM volunteers WHERE availability='Available'"))['n']; 
$area=mysqli_query($conn,"SELECT area,COUNT(*) total FROM volunteers GROUP BY area"); 
$task=mysqli_query($conn,"SELECT tasks,COUNT(*) total FROM volunteers GROUP BY tasks"); 
$assigned=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM assignments"))['n']; 
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Volunteer Reports</title>
<link rel="stylesheet" href="v.css">
</head>
<body>
<h1>StrayCare</h1>
<h2>Simple Volunteer Reports</h2>
<h3>1. Total Volunteers: <?php echo $total; ?></h3>
<h3>2. Available Volunteers: <?php echo $available; ?></h3>
<h3>3. Volunteers by Area</h3>
<table>
<tr>
<th>Area</th>
<th>Count</th>
</tr>
<?php 
while($r=mysqli_fetch_assoc($area)){ 
?>
<tr>
<td>
<?php 
echo htmlspecialchars($r['area']); 
?>
</td>
<td>
<?php 
echo $r['total']; ?></td></tr><?php } 
?>
</table>
<h3>4. Volunteer Task Groups</h3>
<table>
<tr>
<th>Tasks</th>
<th>Count</th>
</tr>
<?php 
while($r=mysqli_fetch_assoc($task)){ 
?>
<tr>
<td>
<?php 
echo htmlspecialchars($r['tasks']); 
?>
</td>
<td>
<?php 
echo $r['total']; 
?>
</td>
</tr>
<?php 
} 
?>
</table>
<h3>5. Total Assignments: <?php echo $assigned; ?></h3>
<a href="volunteers.php">Volunteer List</a>
</body>
</html>
