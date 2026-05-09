<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include configuration and required files
require_once("./resources/Config.php");
// require_once("config/db.php");
require_once("models/Customer.php");
require_once("models/User.php");

// Initialize models
$user = new User();
$customer = new Customer();

// Check for token
if(!isset($_GET['token'])){
    redirect("error-404");
}

$token = $_GET['token'];
$getToken = $user->getToken($token);
$mail = '';
$date = '';


foreach ($getToken as $e) {
if (isset($e)) {
    $mail = $e['email'];
    $date = $e['date'];
} else {
    $mail = ""; // or handle error
    $date = "";

}
    
}

if ($user->countEmail($token) < 0) {
    header("Location: error-404");
}


date_default_timezone_set("Africa/Lagos");
$today = date("Y-m-d H:i:s");
$expiry = strtotime($date) + 3600;

if (strtotime($today) > $expiry) {
    redirect("error-404");
}



// Handle form submission
$msg = "";
if (isset($_POST['Register'])) {
    $firstname = escape_string($_POST['firstname']);
    $lastname = escape_string($_POST['lastname']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phoneNo = escape_string($_POST['phoneNo']);
    $companyName = escape_string($_POST['companyName']);
    $company_sector = escape_string($_POST['company_sector']);
    $role = "Admin";
    $addUser = [
        'firstname' => $firstname,
        'lastname' => $lastname,
        'password' => $password,
        'phoneNO' => $phoneNo,
        'email' => $mail,
        'companyName' => $companyName,
        'role' => $role
    ];

    $user->Addamin($addUser);
    $customer->UpdateadminCustomer($companyName, $company_sector, $mail);
    redirect("login");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Register Admin</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/styles.css">
    <link rel="stylesheet" type="text/css" href="assets/css/animate.css">
    <script src="assets/ass/jquery-3.0.0.js" type="text/javascript"></script>
    <link href="assets/ass/cropper.css" rel="stylesheet">
    <script src="assets/ass/cropper.js"></script>
    <!--[if lt IE 9]>
        <script src="assets/js/html5shiv.min.js"></script>
        <script src="assets/js/respond.min.js"></script>
    <![endif]-->
</head>
<body>
    <div class="main-wrapper account-wrapper rollIn">
        <div class="account-page">
            <div class="account-center">
                <div class="account-box">
                    <form action="" method="post" enctype="multipart/form-data" class="form-signin">
                        <div class="account-logo">
                            <!-- <a href="index.php"><img src="assets/img/logo.png" alt=""></a> -->
                        </div>
                        <?php echo $msg; ?>
                        <div class="form-group">
                            <label>Firstname</label>
                            <input type="text" name="firstname" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Lastname</label>
                            <input type="text" name="lastname" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phoneNo" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Company Name</label>
                            <input type="text" name="companyName" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Company Sector</label>
                            <select class="form-control" name="company_sector" required>
                                <option value="Financial Sector">Financial Sector</option>
                                <option value="Healthcare">Healthcare</option>
                                <option value="Hotel/Housing Sector">Hotel/Housing Sector</option>
                                <option value="Manufacturing">Manufacturing</option>
                                <option value="Oil & Gas">Oil & Gas</option>
                                <option value="Transportation">Transportation</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" id="showpassword" name="password" class="form-control" required>
                            <br>
                            <input type="checkbox" style="float: left;" onclick="Show()">
                            <p style="float: left; margin-left: 5px; margin-top: -4px;">Show</p><br>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="Register" class="btn btn-dark account-btn">Create Admin Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function Show() {
            var password = document.getElementById("showpassword");
            password.type = (password.type === "password") ? "text" : "password";
        }
    </script>
</body>
</html>