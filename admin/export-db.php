<?php
// Include configuration and SimpleXLSXGen library
require_once("../resources/Config.php");
require_once("./vendor/SimpleXLSXGen.php");
require_once("../models/User.php");



$users = new User();

$companyName = $_SESSION['companyName'];
$admin = "Admin";
$query = $users->GetAllusers($companyName, $admin);

// Set timezone
date_default_timezone_set('Africa/Lagos');

// Prepare data for export
// $query = mysqli_query($connection, "SELECT * FROM users");
$cellMemberDB = [
    ['Id', 'Name', 'Address', 'Email', 'Birthday', 'Phone-No', 'Date Added', 'Gender', 'Department', 'Role']
];

$id = 0;
if (!empty($query)) {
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