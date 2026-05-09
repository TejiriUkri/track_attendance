<?php 
require_once("../resources/Config.php"); 
require_once ('./vendor/SimpleXLSXGen.php');

date_default_timezone_set('Africa/Lagos');
    $current_timezone = date_default_timezone_get();

    $current_month = date("F");


$query = mysqli_query($connection, "SELECT * FROM chapel WHERE fullname LIKE '%".$_GET['data']."%' ");
$cellMemberDB = [
    ['Id', 'Name', 'Department', 'Time Clock In', 'Date', 'Day','Role']
];


$id = 0;
if (mysqli_num_rows($query) > 0) {
	foreach ($query as $row){
// 		$user_id = $row['user_id'];
// 		$select = mysqli_query($connection, "SELECT * FROM users WHERE member_id = '{$user_id}' ");

// while ($rows = fetch_array($select)) {

		$id++;


		$cellMemberDB = array_merge($cellMemberDB, array(array($id, $row['fullname'], $row['department'], $row['time_clock_in'],$row['status_date'], $row['status_day'], $row['role']))); 

	// }
}

}
$xlsx = Shuchkin\SimpleXLSXGen::fromArray( $cellMemberDB );
// saveAs('books.xlsx'); // or  or $xlsx_content = (string) $xlsx 
$xlsx->downloadAs('chapel-report.xlsx');
