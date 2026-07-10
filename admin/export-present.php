<?php
// Include configuration and SimpleXLSXGen library
require_once("../resources/Config.php");
require_once("./vendor/SimpleXLSXGen.php");
require_once("../models/Customer.php");


$customer = new Customer();

$companyName = $_SESSION['companyName'];
$limit = 6;

$query = $customer->ExportDbAttendance($companyName);
// Set timezone
date_default_timezone_set('Africa/Lagos');

// Prepare data for export
// $query = mysqli_query($connection, "SELECT * FROM attendance");
$cellMemberDB = [
    ['Id', 'Name', 'Department', 'Time Clock In', 'Time Clock Out', 'Day', 'Date', 'Role']
];

$id = 0;
if (!empty($query)){
    foreach ($query as $row) {
        $id++;
        $status_day = date('l', strtotime($row['log_date']));
        $status_date = date('M j Y', strtotime($row['log_date']));
        $cellMemberDB[] = [
            $id,
            $row['firstname'] .' '. $row['lastname'],
            $row['department'],
            $row['time_clock_in'],
            $row['time_clock_out'],
            $status_day,
            $status_date,
            $row['role']
        ];
    }
}

// Generate and download Excel file
$xlsx = Shuchkin\SimpleXLSXGen::fromArray($cellMemberDB);
$xlsx->downloadAs('Present-Database.xlsx');
?>