<?php
require('db.php');

$name="";

if (isset($_POST['name'])) {
    echo "<div class='container'>";
    echo "<table class='table table-bordered table-hover mt-3' style='color: black;'>";  // Set table font color to black
    echo "<tr>";
    echo "<th style='border: 1px solid black;'>Mem_Id</th>";
    echo "<th style='border: 1px solid black;'>Name</th>";
    echo "<th style='border: 1px solid black;'>DOB</th>";
    echo "<th style='border: 1px solid black;'>Age</th>";
    echo "<th style='border: 1px solid black;'>Package</th>";
    echo "<th style='border: 1px solid black;'>Mobile No</th>";
    echo "<th style='border: 1px solid black;'>Update</th>";
    echo "<th style='border: 1px solid black;'>Delete</th>";
    echo "</tr>";

    $name=$_POST['name'];

    $que=mysqli_query($conn,"SELECT * FROM `member` WHERE CONCAT(`mem_id`,`name`,`dob`,`age`,`package`,'mobileno') LIKE '%".$name."%'");
    if(mysqli_num_rows($que) > 0){
        while($row=mysqli_fetch_array($que)) {
            echo "<tr>";
            echo "<td style='border: 1px solid black;'>".$row['mem_id']."</td>";
            echo "<td style='border: 1px solid black;'>".$row['name']."</td>";
            echo "<td style='border: 1px solid black;'>".$row['dob']."</td>";  
            echo "<td style='border: 1px solid black;'>".$row['age']."</td>";
            echo "<td style='border: 1px solid black;'>".$row['package']."</td>";
            echo "<td style='border: 1px solid black;'>".$row['mobileno']."</td>";  
            echo "<td style='border: 1px solid black;'><a href='home.php?id=$row[mem_id]&info=update_member'><i class='fas fa-pencil-alt'></i></a></td>";
            echo "<td style='border: 1px solid black;'><a href='home.php?id=$row[mem_id]&info=delete_member'><i class='fas fa-trash-alt'></i></a></td>";
            echo "</tr>";
        }
    } else {
        echo "<div class='alert alert-warning'><b>0 result</b></div>";
    }
}
?>
