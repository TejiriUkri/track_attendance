<?php 
require_once("../resources/Config.php");
#protectUrl($_SESSION['church'], 'church1'); 

require_once ('./vendor/SimpleXLSXGen.php');

$name = $_SESSION['name'];
// $church = $_SESSION['church']; 

date_default_timezone_set('Africa/Lagos');
    $current_timezone = date_default_timezone_get();

    $current_month = date("F");

// absent individuals for that current month 
// status_month = '{$current_month}'    
$query = mysqli_query($connection, "SELECT * FROM chapel");
$cellMemberDB = [
    ['Id', 'Name', 'Department', 'Time Clock In', 'Day','Date','Role']
];

$id = 0;
if (mysqli_num_rows($query) > 0) {
	foreach ($query as $row){


		$id++;


		$status = 'Present';
		$cellMemberDB = array_merge($cellMemberDB, array(array($id, $row['fullname'], $row['department'], $row['time_clock_in'], $row['status_day'], $row['status_date'],$row['role']))); 

}

}
$xlsx = Shuchkin\SimpleXLSXGen::fromArray( $cellMemberDB );
// saveAs('books.xlsx'); // or  or $xlsx_content = (string) $xlsx 
$xlsx->downloadAs('Chapel-Database.xlsx');
