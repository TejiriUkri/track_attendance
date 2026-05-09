<?php
require_once("../resources/Config.php");

// require_once('../config/db.php');
require_once('../models/Customer.php');
require_once('../models/User.php');

$user = new User;
$customer = new Customer;

$db = new Database();
$pdo = $db->pdo;

function attendanceid_exist($pdo, $id, $current_date) {
    $stmt = $pdo->prepare("SELECT userid FROM attendance WHERE status_date = :current_date AND userid = :id");
    $stmt->execute([':current_date' => $current_date,
                     ':id' => $id]);
return $stmt; // You can use ->rowCount() or ->fetch() on the returned statement
}


  date_default_timezone_set('Africa/Lagos');
    $current_timezone = date_default_timezone_get();

    $current_date = date("F j, Y");
    $current_time = date("g:i a");
    $current_day = date("l");
    $current_month = date("F");
// get the q parameter from URL
$q = $_REQUEST["q"];



// Check connection
if (mysqli_connect_errno())
{
 echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
// lookup all hints from array if $q is different from ""
if ($q !="") {
// Select the user by email
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute([':email' => $q]);
$rowresult = $stmt->fetch(PDO::FETCH_ASSOC);

if ($rowresult) {// User found, update their status
    $updateStmt = $pdo->prepare("UPDATE users SET status = 'present', status_day= :status_day, status_date = :status_date WHERE email = :email");
    $updateStmt->execute([':status_day'  => $current_day,
                          ':status_date' => $current_date,
                          ':email'       => $q]);
}
$userid = $rowresult['ID'];
$fullname = $rowresult['firstname'] . ' ' . $rowresult['lastname'];
$gender = $rowresult['gender'];
$department = $rowresult['department'];
$role = $rowresult['role'];
$companyName = $rowresult['companyName'];


if (isset($_SESSION['email']) && isset($_SESSION['companyName'])) {
$Adminemail = $_SESSION['email'];
$company = $_SESSION['companyName'];
}else{
$Adminemail = '';
$company = '';
}

// Prepare and execute the query
// Fetch work hour settings for the company
$workHour = $pdo->prepare("SELECT * FROM customer WHERE subcriber_email = :email AND subcriber = :company");
$workHour->execute([':email'   => $Adminemail,
                    ':company' => $company]);
if ($workHour->rowCount() === 0) {
    // No record found — show timeout message and exit
    echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'>
            <small>Timed Out! Refresh your page.</small>
          </div>";
    exit;
}

// Fetch the matching row
$fetch = $stmt->fetch(PDO::FETCH_ASSOC);
$start = $fetch['start'];
$close = $fetch['close'];
date_default_timezone_set('Africa/Lagos');
$startingHours = date('g:i a', strtotime($start));
// $closingHours = date('g:i a', strtotime($close));
$closingHours = new DateTime($close);
// $time =  date('g:i a', strtotime("now"));
$time = new DateTime();

$query = attendanceid_exist($pdo, $userid,$current_date);

// check if person scanning is using his company scanner 
if ($companyName == $company) {
// Check if record already exists
if ($query->rowCount() === 0) {
    $insertStmt = $pdo->prepare("INSERT INTO attendance(userid, fullname, gender, department, time_clock_in, time_clock_out, status_date, status_day, status_month, role, companyName)VALUES(:userid, :fullname, :gender, :department, :time_in, '', :status_date, :status_day, :status_month, :role, :companyName)");
    $insertStmt->execute([
        ':userid'       => $userid,
        ':fullname'     => $fullname,
        ':gender'       => $gender,
        ':department'   => $department,
        ':time_in'      => $current_time,
        ':status_date'  => $current_date,
        ':status_day'   => $current_day,
        ':status_month' => $current_month,
        ':role'         => $role,
        ':companyName'  => $companyName
    ]);

    echo "<div class='bg bg-success' style='color:white; width:50%; font-size:18px;'>
            <small>✅ Updated Successfully</small>
          </div>";
}elseif($query->rowCount() == 1 && $time > $closingHours){
 $time_clock_out = $current_time;

$updatedStmt = $pdo->prepare("SELECT updated FROM attendance WHERE fullname = :fullname AND status_date = :status_date");
$updatedStmt->execute([':fullname'     => $fullname,
                       ':status_date'  => $current_date]);
$row = $updatedStmt->fetch(PDO::FETCH_ASSOC);
$updated = $row ? $row['updated'] : null;  // prevent undefined index notice
 if (!$updated) {
// 1️⃣ — Update time_clock_out
$updateClockOut = $pdo->prepare("UPDATE attendance SET time_clock_out = :time_clock_out WHERE fullname = :fullname AND status_date = :status_date");
$updateClockOut->execute([
    ':time_clock_out' => $time_clock_out,
    ':fullname'       => $fullname,
    ':status_date'    => $current_date
]);
echo "<div class='bg bg-success' style='color:white; width:50%; font-size:18px;'><small> Updated Successfully</small></div>";

// 2️⃣ — Mark as updated
$markUpdated = $pdo->prepare("UPDATE attendance SET updated = 1 WHERE fullname = :fullname AND status_date = :status_date");
$markUpdated->execute([
    ':fullname'    => $fullname,
    ':status_date' => $current_date]);
 }else{
  echo "<div class='bg bg-warning' style='color:white; width:50%; font-size:18px;'><small> You've Already Clocked Out </small></div>";
  
 }

}else{

 echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'><small> Already Updated </small></div>";

}

}else{

  echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'><small> Unidentified Qrcode. Please Contact System Administrator</small></div>";
 
}

}else{



  echo "<div class='bg bg-danger' style='color:white; font-size:18px;'><small> Unidentified User.</small></div>";


  }


?>