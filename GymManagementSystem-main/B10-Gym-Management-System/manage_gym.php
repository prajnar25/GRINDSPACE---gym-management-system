<div class="container">
	<form class="form-group mt-3" method="post" action="home.php?info=gym_search">
		<h3 class="lead" style="color: black; font-weight: bold;">SEARCH GYM</h3> 
		<input type="text" name="name" class="form-control" placeholder="ENTER GYM NAME OR GYM ID">
	</form>

	<div class="container" style="margin-top: -140px;"> <!-- Added margin-top to move content up -->
		<table class="table table-bordered table-hover" style="border: 2px solid black; color: black; margin-top: -20px;">
			<tr style="border: 1px solid black;">
				<th style="border: 1px solid black;">GYM ID</th>
				<th style="border: 1px solid black;">GYM NAME</th>
				<th style="border: 1px solid black;">GYM ADDRESS</th>
				<th style="border: 1px solid black;">GYM TYPE</th>
			</tr>
			<?php
           require('db.php');

$all="SELECT * FROM gym";
$all_query=mysqli_query($conn,$all);
if (mysqli_num_rows($all_query) > 0) {
    while($row = mysqli_fetch_assoc($all_query)) {
       echo "<tr style='border: 1px solid black;'>";
		echo "<td style='border: 1px solid black;'>".$row['gym_id']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['gym_name']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['address']."</td>";
		echo "<td style='border: 1px solid black;'>".$row['type']."</td>";
		echo "</tr><br>";
    }
} else {
    echo "0 results";
}
?>
		</table>
	</div>
</div>
