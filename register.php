<?php
include 'db.php';
$name=$phone=$area=$availability=$vehicle=$first_aid=''; 
$tasks=[]; 
$errors=[];
if ($_SERVER['REQUEST_METHOD']=='POST') {
 $name=trim($_POST['name'] ?? ''); 
 $phone=trim($_POST['phone'] ?? ''); 
 $area=$_POST['area'] ?? '';
 $tasks=$_POST['tasks'] ?? []; 
 $availability=$_POST['availability'] ?? ''; 
 $vehicle=$_POST['vehicle'] ?? '';
 $first_aid=isset($_POST['first_aid'])?'Yes':'No';
 if ($name=='') 
	 $errors[]='Please enter your name.';
 if (!preg_match('/^01[0-9]{9}$/',$phone)) 
	 $errors[]='Enter a valid 11-digit Bangladesh mobile number.';
 if ($area=='') 
	 $errors[]='Please select your area.';
 if (count($tasks)==0) 
	 $errors[]='Select at least one task.';
 if ($availability=='') 
	 $errors[]='Select availability.';
 if ($vehicle=='') 
	 $errors[]='Select vehicle type.';
 if (in_array('First Aid Assistance',$tasks) && $first_aid!='Yes') 
	 $errors[]='First Aid Assistance requires training confirmation.';
 if (count($errors)==0) {
  $volunteer_id='V'.rand(10000,99999);
  $task_text=implode(', ',$tasks);
  $stmt=mysqli_prepare($conn,"INSERT INTO volunteers (volunteer_id,name,phone,area,tasks,first_aid,availability,vehicle) VALUES (?,?,?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt,'ssssssss',$volunteer_id,$name,$phone,$area,$task_text,$first_aid,$availability,$vehicle);
  if(mysqli_stmt_execute($stmt)) { 
    header('Location: registration-confirm.php?id='.urlencode($volunteer_id)); exit; 
  }
  else { 
  $errors[]='Could not save. Please try again.'; 
  }
 }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Volunteer Registration - StrayCare</title>
<link rel="stylesheet" href="v.css">
</head>
<body>
<h1>StrayCare</h1>
<h2>Volunteer Registration</h2>
<p>Join us to help stray animals.</p>
<?php 
if($errors){
	echo '<div class="errors"><ul>'; 
	foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; 
	echo '</ul></div>'; 
	} 
?>
<form method="post">
<label>Full Name:</label>
<input name="name" value="<?php echo htmlspecialchars($name); ?>" required>
<label>Mobile Number:</label>
<input name="phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($phone); ?>" required>
<label>Area:</label>
<select name="area">
<option value="">Select Area</option>
<?php 
foreach(['Bashundhara','Gulshan','Banani','Uttara','Mirpur','Dhanmondi'] as $a) 
echo '<option '.($area==$a?'selected':'').' value="'.$a.'">'.$a.'</option>';
 ?>
</select>
<label>Available Tasks:</label>
<?php 
foreach(['Animal Rescue','Feeding','Transportation','First Aid Assistance'] as $t) 
echo '<div><input type="checkbox" name="tasks[]" value="'.htmlspecialchars($t).'" '.(in_array($t,$tasks)?'checked':'').'> '.htmlspecialchars($t).'</div>'; 
?>
<label>
<input type="checkbox" name="first_aid" <?php echo $first_aid=='Yes'?'checked':''; 
?>
> I have relevant first aid training.
</label>
<label>Availability:</label>
<select name="availability">
<option value="">Select</option>
<option <?php echo $availability=='Available'?'selected':''; ?>>Available</option>
<option <?php echo $availability=='Unavailable'?'selected':''; ?>>Unavailable</option>
</select>
<label>Vehicle Type:</label>
<select name="vehicle">
<option value="">Select Vehicle</option>
<?php 
foreach(['Cycle','Van','Pickup','None'] as $v) 
echo '<option '.($vehicle==$v?'selected':'').'>'.$v.'</option>'; 
?>
</select>
<button type="submit">Register Now</button>
</form>
<p>
<a href="volunteers.php">Volunteer List</a> | <a href="my-assignments.php">My Assignments</a>
</p>
</body>
</html>
