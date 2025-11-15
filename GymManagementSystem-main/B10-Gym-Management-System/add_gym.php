<?php

require('db.php');

$errors = array(); 
if (isset($_REQUEST['gym'])) {

  $gym_id = mysqli_real_escape_string($conn, $_REQUEST['id']);
  $name = mysqli_real_escape_string($conn, $_REQUEST['name']);
  $address = mysqli_real_escape_string($conn, $_REQUEST['address']);
  $type = mysqli_real_escape_string($conn, $_REQUEST['type']);
  
  $user_check_query = "SELECT * FROM gym WHERE gym_id='$gym_id' LIMIT 1";
  $result = mysqli_query($conn, $user_check_query);
  $user = mysqli_fetch_assoc($result);
  
  if ($user) { 
    if ($user['gym_id'] === $gym_id) {
      array_push($errors, "<div class='alert alert-warning'><b>ID already exists</b></div>");
    }
  }

  if (count($errors) == 0) {
    $query = "INSERT INTO gym (gym_id,gym_name,address,type) 
          VALUES('$gym_id','$name','$address','$type')";
    $sql=mysqli_query($conn, $query);
    if ($sql) {
    $msg="<div class='alert alert-success'><b>Gym added successfully</b></div>";
    }else{
      $msg="<div class='alert alert-warning'><b>Gym not added</b></div>";
    }
  }
}

?>

<div class="w3-container" style="color: black;">
	<form class="form-group mt-3" method="post" action="">
		<div><h3 style="color: black;">ADD GYM</h3></div> <!-- Set font color for header -->
		 <?php include('errors.php'); 
    echo @$msg;
    ?>
		<label class="mt-3" style="color: black;">GYM ID</label> <!-- Set font color for label -->
		<input type="text" name="id" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">GYM NAME</label> <!-- Set font color for label -->
		<input type="text" name="name" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">GYM ADDRESS</label> <!-- Set font color for label -->
		<input type="text" name="address" class="form-control" style="color: black;"> <!-- Set font color for input field -->
		<label class="mt-3" style="color: black;">GYM TYPE</label> <!-- Set font color for label -->
		<select name="type" class="form-control mt-3" style="color: black;"> <!-- Set font color for select options -->
    <option value="unisex">UNISEX</option>
    <option value="women">WOMEN</option>
    <option value="men">MEN</option>  
    </select>
		<button class="btn btn-dark mt-3" style="color: white" type="submit" name="gym">ADD</button>
	</form>
</div>
