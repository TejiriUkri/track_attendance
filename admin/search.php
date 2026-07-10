<?php 
session_start();
// Create connection
$conn = mysqli_connect("localhost", "root", "", "attendan_office_attendance");
$date = date('F j, Y', strtotime('sunday last week'));
$companyName = $_SESSION['companyName'];

if (isset($_POST['name'])) {
	
// 1. Add the wildcard percentage signs securely in PHP, not inside the SQL string
$searchTerm = "%" . $_POST['name'] . "%";
// 2. Write the JOIN query
$sql = "
    SELECT a.*, u.firstname, u.lastname, u.role 
    FROM attendance a
    INNER JOIN users u ON a.userid = u.ID
    WHERE u.companyName = ? 
    AND (u.firstname LIKE ? OR u.lastname LIKE ?)
";
// 3. Prepare and execute the statement securely
$stmt = $conn->prepare($sql);
// "sss" means we are passing in three Strings (companyName, firstname search, lastname search)
$stmt->bind_param("sss", $companyName, $searchTerm, $searchTerm);
$stmt->execute();
// 4. Get the results
$result = $stmt->get_result();
// 5. Loop through the rows
if(mysqli_num_rows($result)>0){
while ($row = $result->fetch_assoc()) {
    $fullname = $row['firstname'] . ' ' . $row['lastname'];
	$department = $row['department'] ?? '';
	$time_clock_in = $row['time_clock_in'] ?? '';
	$time_clock_out =  $row['time_clock_out'] ?? '';
	$status_day = $row['status_day'] ?? '';
	$log_date = $row['log_date'] ?? '';

		echo "	<tr>
		          <td><a href='?'>".$fullname."<a></td>
		          <td></td>
		          <td>".$department."</td>
		          <td></td>
		          <td>".$time_clock_in."</td>
		          <td></td>
		          <td>".$time_clock_out."</td>
		          <td></td>
		          <td>".$status_day."</td>
		          <td></td>
		          <td>".$log_date."</td>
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
	<td></td>
	<td></td>
	

	</tr>";
}


}



?>