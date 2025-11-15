<div class="container">
	<form class="form-group mt-3" method="post" action="home.php?info=payment_search">
		<h3 class="lead" style="color: black; font-weight: bold;">SEARCH PAYMENT AREA</h3> 
		<input type="text" name="id" class="form-control" placeholder="ENTER PAYMENT AREA ID">
	</form>

	<div class="container" style="margin-top: -160px;">
		<table class="table table-bordered table-hover" style="border: 2px solid black; color: black;">
			<tr style="border: 1px solid black;">
				<th style="border: 1px solid black;">PAYMENT AREA ID</th>
				<th style="border: 1px solid black;">AMOUNT</th>
				<th style="border: 1px solid black;">GYM ID</th>
			</tr>
			<?php
           require('db.php');

$all="SELECT * FROM payment";
$all_query=mysqli_query($conn,$all);
if (mysqli_num_rows($all_query) > 0) {
    while($row = mysqli_fetch_assoc($all_query)) {
       echo "<tr style='border: 1px solid black;'>";
			echo "<td style='border: 1px solid black;'>".$row['pay_id']."</td>";
			echo "<td style='border: 1px solid black;'>".$row['amount']."</td>";
			echo "<td style='border: 1px solid black;'>".$row['gym_id']."</td>";
		echo "</tr><br>";
    }
} else {
    echo "0 results";
}
?>
		</table>
	</div>
</div>
