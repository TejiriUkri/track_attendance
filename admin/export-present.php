<?php
// Include configuration and SimpleXLSXGen library
require_once("../resources/Config.php");
require_once("./vendor/SimpleXLSXGen.php");

// Set timezone
date_default_timezone_set('Africa/Lagos');

// Prepare data for export
$query = mysqli_query($connection, "SELECT * FROM attendance");
$cellMemberDB = [
    ['Id', 'Name', 'Department', 'Time Clock In', 'Time Clock Out', 'Day', 'Date', 'Role']
];

$id = 0;
if (mysqli_num_rows($query) > 0) {
    foreach ($query as $row) {
        $id++;
        $cellMemberDB[] = [
            $id,
            $row['fullname'],
            $row['department'],
            $row['time_clock_in'],
            $row['time_clock_out'],
            $row['status_day'],
            $row['status_date'],
            $row['role']
        ];
    }
}

// Generate and download Excel file
$xlsx = Shuchkin\SimpleXLSXGen::fromArray($cellMemberDB);
$xlsx->downloadAs('Present-Database.xlsx');
?>