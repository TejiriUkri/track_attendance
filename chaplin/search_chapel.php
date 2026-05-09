<?php 

// Create connection
$conn = mysqli_connect("localhost", "root", "", "office_attendance");
$date = date('F j, Y', strtotime('sunday last week'));
if (isset($_POST['name'])) {
	
$sql = "SELECT * FROM chapel WHERE fullname LIKE '%".$_POST['name']."%'";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)>0){
	while ($row=mysqli_fetch_assoc($result)) {
$fullname = $row['fullname'];
$department= $row['department'];
$time_clock_in = $row['time_clock_in'];
$status_day = $row['status_day'];
		echo "	<tr>
		          <td><a href='?'>".$fullname."<a></td>
		          <td></td>
		          <td>".$department."</td>
		          <td></td>
		          <td>".$time_clock_in."</td>
		          <td></td>
		          <td>".$status_day."</td>
		          <td></td>
		          <td>".$date."</td>
		        </tr>";
	}
}else{
	echo "<tr>
	<td>No result found</td>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
	

	</tr>";
}


}



?>