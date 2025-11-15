<?php
include("auth.php");
?>

<!DOCTYPE html>
<html>
<head>
	<title>GRIND SPACE</title>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
    <link rel="stylesheet" href="style.css"> 
    <style>
        .navbar-brand {
            margin: 0 auto;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-weight: bold;font-style: italic;
        }
        .nav-link {
            margin-left: auto;
        }
        .btn-logout {
            color: white;
            background-color: red;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            margin-left: auto;
        }
        .btn-logout:hover {
            background-color: darkred;
        }
    </style>
</head>

<body style="background: url('gym_bg13.jpg') no-repeat center center fixed; background-size: cover;">
    <!-- Navbar: Changed bg to brown -->
    <nav class="navbar navbar-expand-md" style="background-color:rgba(117,83,61,0.7);">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">GRIND SPACE</a>
            <a href="logout.php" class="btn btn-logout">Log Out</a>
        </div>
    </nav>

<div class="row mt-3">
  <div class="col-2">
    <div id="accordion">
    <div class="list-group">
      <!-- Sidebar GYM Section: Changed bg to brown -->
      <div class="list-group-item" style="background-color:rgba(117,83,61,0.7);">
        <a class="collapsed nav-link text-light" data-toggle="collapse" href="#collapseTwo">
        <i class="fas fa-user-alt"></i>  GYM</a>
      </div>
      <div id="collapseTwo" class="collapse" data-parent="#accordion">
          <div class="list-group-item" style="background-color:  #75533d;"><a href="home.php?info=add_gym" class="text-light">ADD GYM</a>
          </div>
          <div class="list-group-item" style="background-color:  #75533d;"><a href="home.php?info=manage_gym" class="text-light">VIEW GYMS</a></div>
        </div>
      
      <!-- Sidebar PAYMENT DEPARTMENT Section: Changed bg to brown -->
      <div class="list-group-item" style="background-color:rgba(117,83,61,0.7);">
        <a class="collapsed nav-link text-light" data-toggle="collapse" href="#collapseThree">
          <i class="fas fa-user-graduate"></i> PAYMENT DEPARTMENT
        </a>
      </div>
      <div id="collapseThree" class="collapse" data-parent="#accordion">
        <div class="list-group-item" style="background-color:  #75533d;">
          <a href="home.php?info=add_payment" class="text-light">ADD PAYMENT AREA</a>
        </div>
        <div class="list-group-item" style="background-color:  #75533d;">
          <a href="home.php?info=manage_payment" class="text-light">VIEW PAYMENT AREAS</a>
        </div>
      </div>
      
      <!-- Sidebar MEMBERS Section: Changed bg to brown -->
      <div class="list-group-item" style="background-color:rgba(117,83,61,0.7);">
        <a class="collapsed nav-link text-light" data-toggle="collapse" href="#collapsefive">
        <i class="fas fa-book"></i>  MEMBERS</a>
      </div>
      <div id="collapsefive" class="collapse" data-parent="#accordion">
          <div class="list-group-item" style="background-color:  #75533d;"><a href="home.php?info=add_member" class="text-light">ADD MEMBER</a></div>
          <div class="list-group-item" style="background-color:  #75533d;"><a href="home.php?info=manage_member" class="text-light">VIEW MEMBERS</a></div>
        </div>
      
      <!-- Sidebar TRAINERS Section: Changed bg to brown -->
      <div class="list-group-item" style="background-color:rgba(117,83,61,0.7);">
        <a class="collapsed nav-link text-light" data-toggle="collapse" href="#collapsesix">
        <i class="fas fa-users"></i> TRAINERS</a>
      </div>
      <div id="collapsesix" class="collapse" data-parent="#accordion">
          <div class="list-group-item" style="background-color:  #75533d;"><a href="home.php?info=add_trainer" class="text-light">ADD TRAINER</a></div>
          <div class="list-group-item" style="background-color:  #75533d;"><a href="home.php?info=manage_trainer" class="text-light">VIEW TRAINERS</a></div>
        </div>
      
      <!-- About Us Element -->
      <div class="list-group-item" style="background-color:rgba(117,83,61,0.7);">
        <a href="home.php?info=about_us" class="nav-link text-light"><i class="fas fa-info-circle"></i> ABOUT US</a>
      </div>
    </div>
</div>
  </div>
  
  <!-- Main Content Area -->
  <div class="col-10">
   
<?php
@$info=$_GET['info'];
if ($info!=="") {
             if ($info=="add_gym") {
             include('add_gym.php');
                }
             else if($info=="add_payment") {
             include('add_payment.php');
             }
             elseif ($info=="manage_payment") {
               include ('manage_payment.php');
             }elseif ($info=="about_us") {
               include ('about_us.php'); 
             }elseif ($info=="add_member") {
               include ('add_member.php');
             }elseif ($info=="manage_member") {
               include ('manage_member.php');
             }elseif ($info=="add_trainer") {
               include ('add_trainer.php');
             }elseif ($info=="manage_trainer") {
               include ('manage_trainer.php');
             }elseif ($info=="manage_gym") {
               include ('manage_gym.php');
             }
             
}
?>
</div>
</div>

</body>
</html>
