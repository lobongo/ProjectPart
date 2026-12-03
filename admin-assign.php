<?php 
include 'db.php'; 
$msg=''; 
if($_SERVER['REQUEST_METHOD']=='POST'){ 
$vid=$_POST['volunteer_id'] ?? ''; 
$task=trim($_POST['task_name'] ?? ''); 
$date=$_POST['assignment_date'] ?? ''; 
if($vid && $task && $date){
	$stmt=mysqli_prepare($conn,"INSERT INTO assignments (volunteer_id,task_name,assignment_date) VALUES (?,?,?)");
	mysqli_stmt_bind_param($stmt,'sss',$vid,$task,$date); 
	if(mysqli_stmt_execute($stmt))
		$msg='Assignment saved!';
	else
		$msg='Could not save assignment.';
	}
else
	$msg='Please fill in all fields.';
} 
$vlist=mysqli_query($conn,"SELECT volunteer_id,name FROM volunteers ORDER BY name"); 
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Assign Task</title>
<link rel="stylesheet" href="v.css">
</head>
<body>
<h1>StrayCare</h1>
<h2>Assign Task (Admin)</h2>
<?php 
echo htmlspecialchars($msg); 
?>
<form method="post">
<label>Volunteer</label>
<select name="volunteer_id">
<option value="">Select Volunteer</option>
<?php 
while($v=mysqli_fetch_assoc($vlist))
	echo '<option value="'.htmlspecialchars($v['volunteer_id']).'">'.htmlspecialchars($v['name'].' - '.$v['volunteer_id']).'</option>'; 
?>
</select>
<label>Task Name</label>
<input name="task_name">
<label>Assignment Date</label>
<input type="date" name="assignment_date">
<button>Assign Task</button>
</form>
<a href="volunteers.php">Volunteer List</a>
</body>
</html>
