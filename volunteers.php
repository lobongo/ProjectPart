<?php 
include 'db.php'; 
$search=$_GET['search'] ?? ''; 
$area=$_GET['area'] ?? ''; 
$availability=$_GET['availability'] ?? '';
$sql="SELECT * FROM volunteers WHERE name LIKE ? AND area LIKE ? AND availability LIKE ? ORDER BY id DESC"; 
$stmt=mysqli_prepare($conn,$sql); 
$s='%'.$search.'%'; 
$a=$area==''?'%':$area; 
$av=$availability==''?'%':$availability; 
mysqli_stmt_bind_param($stmt,'sss',$s,$a,$av); 
mysqli_stmt_execute($stmt); 
$result=mysqli_stmt_get_result($stmt); 
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Volunteer List</title>
<link rel="stylesheet" href="v.css">
</head>
<body>
<h1>StrayCare</h1>
<h2>Volunteer List</h2>
<form method="get">
<label>Search by Name</label>
<input name="search" value="<?php echo htmlspecialchars($search); ?>">
<label>Area</label>
<select name="area">
<option value="">All Areas</option>
<?php 
foreach(['Bashundhara','Gulshan','Banani','Uttara','Mirpur','Dhanmondi'] as $x) echo '<option '.($area==$x?'selected':'').'>'.$x.'</option>';
?>
</select>
<label>Availability</label>
<select name="availability">
<option value="">All</option><option 
<?php 
echo $availability=='Available'?'selected':''; 
?>>Available</option>
<option <?php echo $availability=='Unavailable'?'selected':''; 
?>>Unavailable</option>
</select>
<button>Search / Filter</button>
</form>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Area</th>
<th>Tasks</th>
<th>Availability</th>
<th>Vehicle</th>
</tr>
<?php 
while($v=mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo htmlspecialchars($v['volunteer_id']); ?></td>
<td><?php echo htmlspecialchars($v['name']); ?></td>
<td><?php echo htmlspecialchars($v['phone']); ?></td>
<td><?php echo htmlspecialchars($v['area']); ?></td>
<td><?php echo htmlspecialchars($v['tasks']); ?></td>
<td><?php echo htmlspecialchars($v['availability']); ?></td>
<td><?php echo htmlspecialchars($v['vehicle']); ?></td>
</tr>
<?php 
} 
?>
</table>
<p>
<a href="register.php">Registration</a> | <a href="admin-assign.php">Assign Task</a> | <a href="reports.php">Reports</a>
</p>
</body>
</html>
