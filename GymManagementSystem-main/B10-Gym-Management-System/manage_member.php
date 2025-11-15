<div class="container">
	<form class="form-group mt-3" method="post" action="home.php?info=member_search">
		<h3 class="lead" style="color: black; font-weight: bold;">SEARCH MEMBER</h3> 
		<input type="text" name="name" class="form-control" placeholder="ENTER MEMBER NAME OR MEMBER ID">
	</form>

	<div class="container" style="margin-top: -90px;">
		<table class="table table-bordered table-hover" style="color: black; border: 2px solid black;">
			<tr style="border: 1px solid black;">
				<th style="border: 1px solid black;">MEMBER ID</th>
				<th style="border: 1px solid black;">MEMBER NAME</th>
				<th style="border: 1px solid black;">AGE</th>			
				<th style="border: 1px solid black;">PACKAGE</th>
				<th style="border: 1px solid black;">PAYMENT AREA ID</th>
				<th style="border: 1px solid black;">TRAINER ID</th>
			</tr>
			<?php
           require('db.php');

$all="SELECT * FROM member";
$all_query=mysqli_query($conn,$all);
if (mysqli_num_rows($all_query) > 0) {
    while($row = mysqli_fetch_assoc($all_query)) {
       echo "<tr style='border: 1px solid black;'>";
		echo "<td style='border: 1px solid black;'>".$row['mem_id']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['name']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['age']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['package']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['pay_id']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['trainer_id']."</td>";
	   echo "</tr><br>";
    }
} else {
    echo "0 results";
}
?>
		</table>
	</div>
</div>
