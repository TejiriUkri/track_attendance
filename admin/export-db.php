<?php
// Include configuration and SimpleXLSXGen library
require_once("../resources/Config.php");
require_once("./vendor/SimpleXLSXGen.php");

// Set timezone
date_default_timezone_set('Africa/Lagos');

// Prepare data for export
$query = mysqli_query($connection, "SELECT * FROM users");
$cellMemberDB = [
    ['Id', 'Name', 'Address', 'Email', 'Birthday', 'Phone-No', 'Date Added', 'Gender', 'Department', 'Role']
];

$id = 0;
if (mysqli_num_rows($query) > 0) {
    foreach ($query as $row) {
        $id++;
        $username = $row['firstname'] . ' ' . $row['lastname'];
        $birthday = date('F j', strtotime($row['birthday']));
        $cellMemberDB[] = [
            $id,
            $username,
            $row['address'],
            $row['email'],
            $birthday,
            $row['phoneNO'],
            $row['Date_Added'],
            $row['gender'],
            $row['department'],
            $row['role']
        ];
    }
}

// Generate and download Excel file
$xlsx = Shuchkin\SimpleXLSXGen::fromArray($cellMemberDB);
$xlsx->downloadAs('Database.xlsx');
?>