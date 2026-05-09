<?php

/*
  PDO compatibility helpers added during automated conversion.
  IMPORTANT: Create a PDO instance and assign it to $pdo before including this file.
  Example (place in your config/connection file):
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=my_database;charset=utf8mb4', 'db_user', 'db_pass');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("DB Connection failed: " . $e->getMessage());
    }

  These helper functions replace common mysqli_* calls used in the original file.
*/


$database = new Database();
$pdo = $database->getConnection();  // now $pdo is defined properly


function set_pdo($newPdo) {
    global $pdo;
    $pdo = $newPdo;
}

function get_pdo() {
    global $pdo;
    return $pdo;
}

function escape_strings($value) {
    // Returns the escaped string without surrounding quotes (like mysqli_real_escape_string)
    global $pdo;
    if (!isset($pdo)) return addslashes($value);
    $quoted = $pdo->quote($value);
    // PDO::quote returns the string with surrounding single quotes; remove them
    if (strlen($quoted) >= 2) {
        return substr($quoted, 1, -1);
    }
    return $quoted;
}

function fetch_arrays($stmt) {
    if ($stmt instanceof PDOStatement) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    return false;
}

function num_rows($stmt) {
    if ($stmt instanceof PDOStatement) {
        // rowCount() works reliably for buffered queries in MySQL; if not, consider using fetchAll()
        return $stmt->rowCount();
    }
    return 0;
}

function db_error() {
    global $pdo;
    if (!isset($pdo)) return '';
    $info = $pdo->errorInfo();
    return isset($info[2]) ? $info[2] : '';
}


function query($sql, $params = array()) {
    // PDO-based query helper.
    global $pdo;
    if (!isset($pdo)) {
        trigger_error("PDO connection (\$pdo) is not set. Please create and assign a PDO instance to \$pdo before including this file.", E_USER_ERROR);
    }
    try {
        if (!empty($params) && is_array($params)) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } else {
            $stmt = $pdo->query($sql);
            return $stmt;
        }
    } catch (PDOException $e) {
        // Use a readable error and stop execution for easier debugging during migration.
        die("Database Query Error: " . $e->getMessage());
    }
}


function redirect($url=''){
if(!empty($url)){
    echo '<script>location.href="'.$url.'"</script>';    
}

}


// function redirect($location){
    
//     header("Location: $location ");
// }


function encryptId($id){

$key = 'qkerjduewe334&&sdeekrdndfHF*^dffdOew';
// $encrypt_key = base64_decode($key);
// $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
// $id = openssl_encrypt($id,'aes-256-cbc',$encrypt_key, 0, $iv);
// return base64_encode($id);
$msg_encrypt = base64_encode(openssl_encrypt($id, 'aes-128-cbc', $key, 0, '5555555555555555'));

return $msg_encrypt;

}

function decryptId($id, $msg_encrypt){

$key = 'qkerjduewe334&&sdeekrdndfHF*^dffdOew';

// $encrypt_key = base64_decode($key);
// list($encrypt_data, $iv) = array_pad(explode('::', base64_decode($id), 2), 2, null);
// return openssl_decrypt($encrypt_data, 'aes-256-cbc', $encrypt_key, 0, $iv);
$msg_decrypted = openssl_decrypt(base64_decode($msg_encrypt), 'aes-128-cbc', $key, 0, '5555555555555555');

return $msg_decrypted;

}
function email_exists($email) {
    // Access the global PDO connection
    global $pdo;

    try {
        // Use a prepared statement to prevent syntax errors and SQL injection
        $stmt = $pdo->prepare("SELECT email FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // If at least one row is found, the email exists
        return $stmt->rowCount() > 0;

    } catch (PDOException $e) {
        // Optional: Log the error or display a custom message
        error_log("Email exists check failed: " . $e->getMessage());
        return false;
    }
}


function is_admin($email){
    global $pdo;

    // Prepare query
    $stmt = $pdo->prepare("SELECT role FROM users WHERE email = :email LIMIT 1");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    // Fetch record
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if found and role is Admin
    if ($row && $row['role'] === 'Admin') {
        return true;
    } else {
        return false;
    }
}


function is_chalpin($email = ''){
    global $connection;
    
$query = "SELECT role FROM users WHERE email = '{$email}' "; 
    
$result = query($query);
confirm($result); 
    
$row = fetch_arrays($result);
    
    if($row['role'] == 'Chaplin' ){
        
        return true;
    }else{
        
        return false;
    }
    

}



function confirm($result){
    
global $connection;
    
    if(!$result){
        
        die("QUERY FAILED " . db_error());
    }
    
}

function display_message(){
    
    if(isset($_SESSION['message'])){
        
        echo $_SESSION['message'];
        unset($_SESSION['message']);
    }
}

function set_message($msg){

if(!empty($msg)){
    
 $_SESSION['message'] = $msg;
} else{
    
$msg = "";
    
}   
    
    
}

function protectUrl($session, $church){

    if(!isset($session) || $session != $church){
    redirect("../error-404.php");
}

}  


function escape_string($string){
    
    global $connection;
    
    return escape_strings($string);
    
}

function fetch_array($result){
    
    return fetch_arrays($result);
}


function notification($userid, $activity, $username, $loggedin, $church)
{
  global $connection;

  return query( "INSERT INTO activities(userid,activity,name,loggedin_user,church,post_date) VALUES('{$userid}','{$activity}','{$username}','{$loggedin}','{$church}', now())");
}


function add_member(){
global $connection;

if(isset($_POST['register'])){

$firstname = escape_string($_POST['firstname']);
$lastname = escape_string($_POST['lastname']);
$password = escape_string($_POST['password']);
$gender = escape_string($_POST['gender']); 
$birthday = escape_string($_POST['birthday']); 
$department = escape_string($_POST['department']); 
$email = escape_string($_POST['email']); 
$phoneNo = escape_string($_POST['phoneNO']); 
$company = escape_string($_POST['company']);
$address = escape_string($_POST['address']);
$Date_Added = escape_string($_POST['Date_Added']);
$role = escape_string($_POST['role']);

$password = "";

$Month = escape_string($_POST['month']);
$todir = 'image/';
 
$image = $_FILES['file']['name'];
$tempname = $_FILES['file']['tmp_name'];
move_uploaded_file($tempname, $todir . basename($image));


if(email_exists($email)){
    set_message("This email already exist");
}else{

     $query = query("INSERT INTO users(firstname,lastname,address,email,birthday,phoneNO,status,Date_Added,gender,department,image,role,password,companyName) VALUES('{$firstname}','{$lastname}','{$address}','{$email}','{$birthday}','{$phoneNo}','Present','{$Date_Added}','{$gender}','{$department}','{$image}','{$role}','{$password}','{$company}')"); 
    set_message("Added Successfully");   
    }
}


} 





function department_exists($department){
    
global $connection;
    
$query = query( "SELECT department FROM department WHERE department = '{$department}' "); 
confirm($query); 
    if(num_rows($query) > 0){
        
        return true;
        
    }else{
        
        return false;
    }
    
    
}


function add_department(){

global $connection;
if (isset($_POST['submit'])) {

$department = escape_string(ucfirst($_POST['department']));
$userid = 0;

if (department_exists($department)) {
    set_message('Department already exist');
}else{

    $query = query( "INSERT INTO department(userid,department) VALUES('{$userid}','{$department}')");
   if ($query) {
        set_message("Inserted Successfully");
    }else{
        set_message("Error!");
    }     
}

}

}


function pagination($rows)
{

    if(isset($_GET['page'])){
    
$page = preg_replace('#[^0-9]#', '', $_GET['page']);   
}else{
    
    $page = 1;
}    
    
$perpage = 6;    

$lastpage = ceil($rows / $perpage);    
    
if($page < 1){
    
    $page = 1;
}elseif($page > $lastpage){
    
    
  $page = $lastpage;  
}
    
$middleNumbers = ''; 
    
$sub1 = $page - 1;   
$sub2 = $page - 2;    
$add1 = $page + 1;
$add2 = $page + 2;    

if($page == 1){
    
 
$middleNumbers .= '<li class="page-item active"><a>' . $page . '</a></li>';    
    
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $add1 .'">' . $add1 . '</a></li>';    



}elseif($page == $lastpage){
    
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $sub1 .'">' . $sub1 . '</a></li>';    
    
$middleNumbers .= '<li class="page-item active"><a>' . $page . '</a></li>';    
}elseif($page > 2 && $page < ($lastpage -1)){
    
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $sub2 .'">' . $sub2 . '</a></li>'; 
    
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $sub1 .'">' . $sub1 . '</a></li>';    

$middleNumbers .= '<li class="page-item active"><a>' . $page . '</a></li>'; 
    
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $add1 .'">' . $add1 . '</a></li>'; 
    
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $add2 .'">' . $add2 . '</a></li>';     
    

}elseif($page > 1 && $page < $lastpage){
    
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $sub1 .'">' . $sub1 . '</a></li>';       

$middleNumbers .= '<li class="page-item active"><a>' . $page . '</a></li>'; 
        
$middleNumbers .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $add2 .'">' . $add2 . '</a></li>';     
    

}

$outputPagination = ""; 

if($page != 1){
$prev = $page - 1;        
  
$outputPagination .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $prev .'">Back</a></li>';       
    }
    
$outputPagination .= $middleNumbers;   
    
  if($page != $lastpage){
$next = $page + 1;        
  
$outputPagination .= '<li class="page-item"><a class="page-link" href="'.$_SERVER['PHP_SELF'].'?page='. $next .'">Next</a></li>';       
    }

$_SESSION['page'] = "<div class='text-center'><ul class='pager'>{$outputPagination}</ul></div>";

 
$limit = ($page-1) * $perpage . ',' . $perpage;


return $limit; 
}




function admin_cell_members()
{
global $connection;

$userid = $_SESSION['member_id'];
$result = query( "SELECT * FROM users WHERE member_id != '{$userid}'");
$rows = num_rows($result);

if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

    
$query2 = query( "SELECT * FROM users WHERE member_id != '{$userid}' LIMIT " . $limit . " ");   
confirm($query2);            
 while($row = fetch_array($query2)){
 $member_id = $row['member_id'];
 $firstname = ucwords($row['firstname']);
 $lastname = ucwords($row['lastname']);
 $gender = $row['gender']; 
 $birthday = $row['birthday']; 
 $role = ucwords($row['role']); 
 $email = $row['email']; 
 $phoneNo = $row['phoneNO'];
 $status = $row['status']; 
 $address = ucwords($row['address']);
 $status_date = $row['status_date'];
 $status_day = $row['status_day'];     
    

    if ($gender == 'female') {
        $gender = "F";
        }elseif ($gender == 'male') {
        $gender = "M";
        }   

// encryptId() learn more about it.
$counter = query( "SELECT userid FROM users WHERE userid = '{$member_id}' ");   
$ucount = num_rows($counter);

        $encoded_id = base64_encode($member_id);
$genders = $row['gender'];
$recruited = 'Recruited';
// $select = "";
//   if($status == 'absent'){
// $select = query( "SELECT * FROM absent WHERE user_id = '{$member_id}' ");
//  }elseif($status == 'present'){
// $select = query( "SELECT * FROM present WHERE user_id = '{$member_id}' ");

//  } 

// while ($row = fetch_array($select)) {

//    $status_day = $row['status_day'];
//    $status_date = $row['status_date'];       
$cellMembers = <<<DELIMETER
     

                    <tbody>
                                    <tr>
                            
                            <td class='link'><a href="report?user={$encoded_id}">$firstname</a></td>
                                <td class='link'><a href='report?user={$encoded_id}'>$lastname</a></td>
                                <td>$gender<span class='span'>($genders)</span></td>
                                <td>$address</td>
                                <td>$phoneNo</td> 
                                <td><a href=''>{$status}</a> <span>{$status_day}({$status_date})</span></td>
                                         
                                <td>$role</td>
                                <td>$ucount<span class='span'> ($recruited)</span></td>
                                <td>$email</td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-action">
                                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="edit_member?edit={$encoded_id}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                    <a class="dropdown-item" href="delete_member?id={$encoded_id}"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                
                                </tbody>     

                           
     
DELIMETER;
     
     echo $cellMembers;
 }  
    
}
// }


function admin_absent()
{

global $connection;
$name = $_SESSION['name'];


$result = query( "SELECT * FROM absent WHERE status_day = 'Sunday'  ");
$rows = num_rows($result);
if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = query( "SELECT * FROM absent WHERE status_day = 'Sunday'  LIMIT " . $limit . " ");     
confirm($result);  

 while ($row = fetch_array($result)) {
   $absent_id = $row['absent_id'];
   $user_id = $row['user_id'];
   $username = $row['username'];   
   $status_date = ucwords($row['status_date']);
   $status_day = ucwords($row['status_day']);
   $status_month = ucwords($row['status_month']);
   $phoneNo = $row['phoneNO'];
   $role = ucwords($row['role']);
   $gender = $row['gender']; 

if($gender == 'female'){
$gender = "F";
}elseif ($gender == 'male') {
$gender = "M";
} 

$genders = $row['gender'];



 $absent = <<<DELIMETER

                      <tbody>
                                    <tr>
                            <td><input class='checkBoxes' type='checkbox' name='checkBoxArray[]' value='$phoneNo'></td>
            
                            <td>$username</td>
                                <td>$gender<span class='span'>($genders)</span></td>
                                <td>$phoneNo</td>
                                
                                         
                                 <td><span> $status_day ($status_date)</span></td>

                                    <td>$status_month</td>                            
                                    <td><a href=''>Absent</a></td>                            


                                <td>$role</td>
                      
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $absent;       

}

}



function admin_attendance()
{

global $connection;
$name = $_SESSION['name'];
// $church = $_SESSION['church'];

$result = query( "SELECT * FROM present WHERE status_day = 'Sunday' ");
$rows = num_rows($result);
if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = query( "SELECT * FROM present WHERE status_day = 'Sunday' LIMIT " . $limit . " ");   
confirm($result);  
while ($row = fetch_array($result)) {
$present_id = $row['present_id'];
$userid = $row['user_id'];
$username = $row['username'];
$role = $row['role']; 
$status_date = $row['status_date'];
$status_day = $row['status_day'];
$status_month = $row['status_month']; 



                       
$select = query( "SELECT * FROM users WHERE member_id = '{$userid}' ");

while ($row = fetch_array($select)) {
$email = $row['email']; 
$phoneNo = $row['phoneNO'];
$username = $row['firstname'] . ' ' . $row['lastname'];
$address = $row['address']; 
$role = $row['role'];
$gender = $row['gender'];

if($gender == 'female'){
$gender = "F";
}elseif ($gender == 'male') {
$gender = "M";
}     
$genders = $row['gender'];

$attendance = <<<DELIMETER
        <tbody>
          <tr>
            
                            <td>$username</td>
                                <td>$gender<span class='span'>($genders)</span></td>
                                <td>$phoneNo</td>
                                <td><span>$status_day ($status_date)</span></td>
                                <td>$status_month</td>                            
                                <td><a href=''>Present</></td>                            
                                <td>$role</td>
                  
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $attendance; 
 }

}

}

function export_admin_reports()
{
  global $connection;
$name = $_SESSION['name'];
// $church = $_SESSION['church'];
$companyName = $_SESSION['companyName'];
$result = query( "SELECT * FROM users WHERE companyName = '{$companyName}' AND role != 'Admin' ");
$rows = num_rows($result);
if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$query = query( "SELECT * FROM users WHERE companyName = '{$companyName}' AND role != 'Admin' LIMIT " . $limit . " "); 
confirm($query);

while ($row = fetch_array($query)){
$member_id = $row['ID'];  
$firstname = $row['firstname'];
$lastname = $row['lastname'];
$department = $row['department'];
$role = $row['role'];
$email = $row['email'];
$birthday = $row['birthday'];
$address = $row['address'];
$gender = $row['gender'];
$phoneNo = $row['phoneNO'];

$cell_leader = $row['firstname'].' '.$row['lastname'];
$birthday = date('F j', strtotime($birthday));
$member_id = base64_encode($member_id);
if($gender == 'female'){
$gender = "F";
}elseif ($gender == 'male') {
$gender = "M";
}                                   
$data = <<<DELIMETER
        <tbody>
             <tr>
                <td>
                  <strong>{$firstname} {$lastname}</strong>
                </td>
                                        <td>$email</td>
                                        <td>$birthday</td>
                                        <td>$address</td>
                                        <td>$gender</td>
                                       <td>$department</td>
                                       <td>$role</td>
                                        <td class="text-center">
                                             $phoneNo
                                        </td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-action">
                                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="edit?edit=$member_id"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                    <a class="dropdown-item" href="delete?id=$member_id"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $data; 

  }
}

function import_admin_reports(){

  global $connection;
$name = $_SESSION['name'];
$companyName = $_SESSION['companyName'];
$result = query( "SELECT * FROM users WHERE companyName = '{$companyName}' AND role != 'Admin' ");
$rows = num_rows($result);
if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$query = query( "SELECT * FROM users WHERE companyName = '{$companyName}' AND role != 'Admin' LIMIT " . $limit . " "); 
confirm($query);

while ($row = fetch_array($query)){
$leader_id = $row['ID'];  
$firstname = ucwords($row['firstname']);
$lastname = ucwords($row['lastname']);
$role = ucwords($row['role']);
$email = $row['email'];
$birthday = $row['birthday'];
$address = ucwords($row['address']);
$gender = $row['gender'];
$phoneNo = $row['phoneNO'];
$department = $row['department'];


$birthday = date('F j', strtotime($birthday));

if($gender == 'female'){
$gender = "F";
}elseif ($gender == 'male') {
$gender = "M";
}                                   
$data = <<<DELIMETER
        <tbody>
             <tr>
                <td>
                  <strong>{$firstname}</strong>
                </td>
                <td>
                  <strong>{$lastname}</strong>
                </td>
                                        <td>$email</td>
                                        <td>$birthday</td>
                                        <td>$address</td>
                                        <td>$gender</td>
                                       <td>$role</td>
                                       <td>$department</td>
                                        <td class="text-center">
                                             $phoneNo
                                        </td>
 
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $data; 

  }
}

function cell_leader(){
global $connection;
$church = $_SESSION['church']; 

$query = "SELECT * FROM users WHERE role = 'Cell Leader' AND  church = '{$church}' ";
$query = query( $query);
confirm($query);

while ($row = fetch_array($query)){
$leader_id = $row['member_id'];	
$firstname = $row['firstname'];
$lastname = $row['lastname'];
$role = $row['role'];
$address = $row['address'];
$images = $row['image'];
$cell_leader = <<<DELIMITER

  <div class="col-md-4 col-sm-4  col-lg-3">
                        <div class="profile-widget">
                            <div class="doctor-img">
                                <a class="avatar" href="profile.php?user={$leader_id}"><img alt="" src="./image/$images"></a>
                            </div>
                            <div class="dropdown profile-action">
                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="edit-cellLeaders?edit={$leader_id}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                    <a class="dropdown-item" href="delete_cellLeader?id={$leader_id}"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                </div>
                            </div>
                             <h4 class="doctor-name text-ellipsis"><a href="profile.php?user={$leader_id}">$firstname $lastname</a></h4>
                            <div class="doc-prof">{$role}</div>
                            <div class="user-country">
                                <i class="fa fa-map-marker"></i> {$address}
                            </div>

                      </div>
   

   </div>

DELIMITER;
echo $cell_leader;
}

}




function absent()
{

  global $connection;
$name = $_SESSION['name'];
$userid =  $_SESSION['member_id'];

$result = query( "SELECT * FROM absent WHERE user_id = '{$userid}' AND status_day = 'Sunday' ");
$rows = num_rows($result);
if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = query( "SELECT * FROM absent WHERE user_id = '{$userid}' AND status_day = 'Sunday' LIMIT " . $limit . " "); 
confirm($result);

  while ($row = fetch_array($result)) {
     $absent_id = $row['absent_id'];
   $user_id = $row['user_id'];
  $status_date = $row['status_date'];
  $status_day = $row['status_day'];


$data = <<<DELIMETER
          <tbody>
                   <tr>

                                <td><span> $status_day ($status_date)</span></td>
                                <td></td>                            
                                <td><a href='?'>Absent</a></td>
                  </tr>                                
                                </tbody>
                                
DELIMETER;
     
     echo $data; 


 
 }






}


function cell_member()
{

  global $connection;
$name = $_SESSION['name'];
$userid = $_SESSION['member_id'];
$result = query( "SELECT * FROM users WHERE userid = '{$userid}' ");
$rows = num_rows($result);

if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = query( "SELECT * FROM users WHERE userid = '{$userid}' LIMIT " . $limit . " "); 
confirm($result);

  while ($row = fetch_array($result)) {
$member_id = $row['member_id'];
$firstname = $row['firstname'];
$lastname = $row['lastname'];
$gender = $row['gender']; 
$birthday = $row['birthday']; 
$role = $row['role']; 
$email = $row['email']; 
$phoneNo = $row['phoneNO'];
$status = $row['status']; 
$address = $row['address'];


if($gender == 'female'){
$gender = "F";
}elseif ($gender == 'male') {
$gender = "M";
}                                   

$data = <<<DELIMETER
          <tbody>
                  <tr>
      
              <td><img width="28" height="28" src="assets/img/user.jpg" class="rounded-circle m-r-5" alt="">$firstname</td>
                <td>$lastname</td>
                <td>$gender</td>
                <td>$address</td>
                <td>$phoneNo</td>
                <td><a href='?'>{$status}</a> <span>{$status_day}({$status_date})</span></td>          
                <td>$role</td>
                <td>$email</td>
                    <td class="text-right">
                      <div class="dropdown dropdown-action">
                        <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                        <div class="dropdown-menu dropdown-menu-right">
                          <a class="dropdown-item" href="edit_cellmembers.php?edit=$member_id"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                          <a class="dropdown-item" href="delete_cellmembers?id=$member_id"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                        </div>
                      </div>
                    </td>
                  </tr>
                
                </tbody>
                                
DELIMETER;
     
     echo $data; 

}

// }

}

function export_report()
{


  global $connection;
$church = $_SESSION['church']; 
$name = $_SESSION['name'];
$result = query( "SELECT * FROM users WHERE role != 'Cell Leader' AND Person_Who_Add_User = '{$name}' AND church = '{$church}' ");
$rows = num_rows($result);

if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = query( "SELECT * FROM users WHERE role != 'Cell Leader' AND Person_Who_Add_User = '{$name}' AND church = '{$church}' LIMIT " . $limit . " "); 
confirm($result);

 while ($row = fetch_array($result)){
$leader_id = $row['leaderID'];  
$firstname = $row['firstname'];
$lastname = $row['lastname'];
$role = $row['role'];
$email = $row['email'];
$birthday = $row['birthday'];
$address = $row['address'];
$gender = $row['gender'];
$phoneNo = $row['phoneNo']; 

if($gender == 'female'){
$gender = "F";
}elseif ($gender == 'male') {
$gender = "M";
}                                   
$data = <<<DELIMETER
            <tr>
                                        <td>
                                            <strong>{$firstname}</strong>
                                        </td>
                                        <td><strong>{$lastname}</strong></td>
                                        <td>$email</td>
                                        <td>$birthday</td>
                                        <td>$address</td>
                                        <td>$gender</td>
                                       <td>$role</td>
                                        <td class="text-center">
                                            $phoneNo
                                        </td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-action">
                                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="edit-cellLeaders?edit=$leader_id"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                    <a class="dropdown-item" href="delete_cellLeader?id=$leader_id"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                
DELIMETER;
     
     echo $data; 

}

}


function import_reports()
{
global $connection;
$church = $_SESSION['church']; 
$name = $_SESSION['name'];
$result = query( "SELECT * FROM users WHERE role != 'Cell Leader' AND Person_Who_Add_User = '{$name}' AND church = '{$church}' ");
$rows = num_rows($result);

if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = query( "SELECT * FROM users WHERE role != 'Cell Leader' AND Person_Who_Add_User = '{$name}' AND church = '{$church}' LIMIT " . $limit . " "); 
confirm($result);

 while ($row = fetch_array($result)){
$leader_id = $row['leaderID'];  
$firstname = $row['firstname'];
$lastname = $row['lastname'];
$role = $row['role'];
$email = $row['email'];
$birthday = $row['birthday'];
$address = $row['address'];
$gender = $row['gender'];
$phoneNo = $row['phoneNo']; 

if($gender == 'female'){
$gender = "F";
}elseif ($gender == 'male') {
$gender = "M";
}                                   
$data = <<<DELIMETER
                   <tbody>
                                    <tr>
                            <td><img width="28" height="28" src="assets/img/user.jpg" class="rounded-circle m-r-5" alt="">$firstname</td>
                                <td>$lastname</td>
                                <td>$address</td>
                                <td>$email</td>
                                 <td>$birthday</td>
                                <td>$phoneNo</td>

                                <td>$gender</td>
                                <td>$role</td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-action">
                                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="edit_cellmembers?edit=$member_id"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                    <a class="dropdown-item" href="delete_cellmembers?id=$member_id"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $data; 
}

}


function attendance()
{

global $connection;
// $church = $_SESSION['church']; 
$userid =  $_SESSION['member_id'];

$result = query( "SELECT * FROM present WHERE user_id = '{$userid}' AND status_day = 'Sunday' ");
$rows = num_rows($result);

if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = query( "SELECT * FROM present WHERE user_id = '{$userid}' AND status_day = 'Sunday' LIMIT " . $limit . " "); 
confirm($result);

 while ($row = fetch_array($result)){
  $present_id = $row['present_id'];
  $userid = $row['user_id'];
  $status_day = $row['status_day'];
  $status_date = $row['status_date'];


$data = <<<DELIMETER
                    <tbody>
          <tr>
                                <td><span>$status_day ($status_date)</span></td>
                                <td></td>
                                <td><a href='?'>Present</a></td>                            
                          
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $data; 
}


}



function userid_exist($id, $postdate){

        global $connection;
        return query( "SELECT userid FROM activities WHERE post_date = '{$postdate}' AND userid = " . $id . " ");
     }



function Todaysbirthday()
{
  global $connection;

    $date = date("m-d");
   $name = $_SESSION['name'];
$companyName = $_SESSION['companyName'];
        $birthday = query( "SELECT * FROM users WHERE companyName = '{$companyName}' AND birthday LIKE '%-" . $date . "'");
    
        while($row = fetch_array($birthday)){
        $id = $row['member_id'];    
        $gender = $row['gender'];  
        $firstname = $row['firstname'];
        $lastname = $row['lastname'];
        $church = $row['church'];  
    if($gender == 'female'){
        $gender = "Her";
    }elseif ($gender == 'male') {  
        $gender = "Him";
    }  
     $username = $firstname. ' ' . $lastname;
     $activity =  $username . " Birthday Is Today. Do Wish " . $gender ." A Happy Birthday. ";
    $postdate = date("y-m-d");
      $query = userid_exist($id,$postdate);
       

    if(num_rows($query) == 0){
            notification($id,$activity,$username,$name,$church);
            
        }


        auto_delete_notification_2days($id);
  
        }


}

function auto_delete_notification_2days($id){

global $connection;
$query = query( "DELETE FROM activities WHERE userid = '{$id}' AND DATEDIFF(now(), activities.post_date) > 2");
return $query;
# next tagert only post with usedid 

}




function time_ago($time, $full = false)
{

$now = new DateTime;
$ago = new DateTime($time);
$diff = $now->diff($ago);

$diff->w = floor($diff->d / 7);
$diff->d -= $diff->w * 7;

$string = array(  'y' => 'year', 
                  'm' => 'month',
                  'w' => 'week',
                  'd' => 'day',
                  'h' => 'hour',
                  'i' => 'minute',
                  's' => 'second'  
);

foreach($string as $k => &$v) {
    
    if ($diff->$k) {
        $v = $diff->$k . ' ' . $v . ( $diff->$k > 1 ? 's' : '');
    }else{
        unset($string[$k]);
    }
}

if(!$full) $string = array_slice($string, 0, 1);
return $string ? implode(', ',$string) . ' ago' : 'just now';

}




function exist($id, $statusdate){

global $connection;
return query( "SELECT user_id FROM absent WHERE status_date = '{$statusdate}' AND user_id = " . $id . " ");
}




function birthdayDates()
{

global $connection;
$church = $_SESSION['church']; 
$name = $_SESSION['name'];
$result = query( "SELECT * FROM users WHERE role != 'Cell Leader' AND status_day = 'Sunday' AND Person_Who_Add_User = '{$name}' AND church = '{$church}' ");

 while ($row = fetch_array($result)){
  $username = $row['firstname'] .' ' . $row['lastname'];
  $birthday = $row['birthday']; 
  $birthday = date('F j', strtotime($birthday));                                
$data = <<<DELIMETER
                    <tbody>
          <tr>
            
                                <td>$username</td>
                                <td>$birthday</td>
                          
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $data; 

}

}

function adminbirthdayDates($companyName)
{

global $connection;

$result = query( "SELECT * FROM users WHERE companyName = '{$companyName}'");

 while ($row = fetch_array($result)){
  $username = $row['firstname'] .' ' . $row['lastname'];
  $birthday = $row['birthday']; 
  $birthday = date('F j', strtotime($birthday));                                
$data = <<<DELIMETER
                    <tbody>
          <tr>
            
                                <td>$username</td>
                                <td>$birthday</td>
                          
                                    </tr>
                                
                                </tbody>
                                
DELIMETER;
     
     echo $data; 

}

}

function edit_special_schedule()
{

global $connection;





if(isset($_POST['submit'])){

$service_name = escape_string($_POST['service_name']);
$service_date = escape_string($_POST['service_date']);
$month = escape_string($_POST['month']);
$time = escape_string($_POST['time']);
$todir = 'image/';
$image = $_FILES['file']['name'];
$tempname = $_FILES['file']['tmp_name'];
move_uploaded_file($tempname, $todir . basename($image));


// $query = query( "INSERT INTO schedule(service_date,month,service_time,service_name,image) VALUES('{$service_date}','{$month}','{$time}','{$service_name}','{$image}')");
$update = query( "UPDATE schedule SET service_date =  '{$service_date}', month = '{$month}', service_time = '{$time}', service_name = '{$service_name}', image = '{$image}'");

$upload = query( "INSERT INTO special_service(service_date,service_name,service_time) VALUES('{$service_date}','{$service_name}','{$time}')");

$name = $_SESSION['name'];
$church = $_SESSION['church'];
   
    $last_id = "0";
     $username = $service_name;
     $activity = 'Special Service '. $service_name .' was Added'; 

    notification($last_id,$activity,$username,$name,$church); 
    set_message("Added Successfully");   
    
}

}