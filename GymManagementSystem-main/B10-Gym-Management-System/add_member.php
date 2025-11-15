<?php

require('db.php');

$errors = array(); 
if (isset($_REQUEST['member'])) {

  $mem_id = mysqli_real_escape_string($conn, $_REQUEST['id']);
  $name = mysqli_real_escape_string($conn, $_REQUEST['name']);
  $age = mysqli_real_escape_string($conn, $_REQUEST['age']); 
  /*$dob = mysqli_real_escape_string($conn, $_REQUEST['dob']); */
  $package = mysqli_real_escape_string($conn, $_REQUEST['package']);
  /* $mobileno = mysqli_real_escape_string($conn, $_REQUEST['mobileno']); */
  $pay_id = mysqli_real_escape_string($conn, $_REQUEST['pay_id']);
  $trainer_id = mysqli_real_escape_string($conn, $_REQUEST['trainer_id']);
  
  $user_check_query = "SELECT * FROM member WHERE mem_id='$mem_id' LIMIT 1";
  $result = mysqli_query($conn, $user_check_query);
  $user = mysqli_fetch_assoc($result);
  
  if ($user) { 
    if ($user['mem_id'] === $mem_id) {
      array_push($errors, "<div class='alert alert-warning'><b>ID already exists</b></div>");
    }
  }

  if (count($errors) == 0) {
    $query = "INSERT INTO member (mem_id,name,age,dob,package,mobileno,pay_id,trainer_id) 
          VALUES('$mem_id','$name','$age','$package','$pay_id','$trainer_id')";
    $sql=mysqli_query($conn, $query);
    if ($sql) {
    $msg="<div class='alert alert-success'><b>Member added successfully</b></div>";
    }else{
      $msg="<div class='alert alert-warning'><b>Member not added</b></div>";
    }
  }
}
?>

<div class="container" style="color: black;">
	<form class="form-group mt-3" method="post" action="">
		<div><h3 style="color: black;">ADD MEMBER</h3></div> <!-- Set font color for header -->
		 <?php include('errors.php'); 
    echo @$msg;
    ?>
		<label class="mt-3" style="color: black;">MEMBER ID</label> <!-- Set font color for label -->
		<input type="text" name="id" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">MEMBER NAME</label> <!-- Set font color for label -->
		<input type="text" name="name" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">AGE</label> <!-- Set font color for label -->
		<input type="text" name="age" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">DOB</label> <!-- Set font color for label -->
		<input type="text" name="dob" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">PACKAGE</label> <!-- Set font color for label -->
		<input type="text" name="package" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">MOBILE NO</label> <!-- Set font color for label -->
		<input type="text" name="mobileno" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">PAYMENT AREA ID</label> <!-- Set font color for label -->
		<input type="text" name="pay_id" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">TRAINER ID</label> <!-- Set font color for label -->
		<input type="text" name="trainer_id" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<button class="btn btn-dark mt-3" style="color: white" type="submit" name="member">ADD</button>
	</form>
</div>
