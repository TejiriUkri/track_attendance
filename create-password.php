<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set("Africa/Lagos");



// Include configuration and required files
require_once("./resources/Config.php");
// require_once("config/db.php");
require_once("models/Customer.php");
require_once("models/User.php");

// Initialize models
$user = new User();
$customer = new Customer();

$db = new Database();
$pdo = $db->getConnection();

// 🚀 1. GET THE TOKEN FROM THE URL
$url_token = isset($_GET['token']) ? $_GET['token'] : '';

if (!empty($url_token)) {

// 🚀 2. FETCH THE CREATION TIME FROM THE DATABASE
// Replace this with your actual database query logic to grab the token data
$token_info = $user->getTokenDetails($url_token); 

if ($token_info) {
    // Let's assume your database column name is 'created_at' or 'token_date'
    $mail = $token_info['email'];
    $date = $token_info['created_at']; 
} else {
    // If the token doesn't even exist in the DB, drop them to 404 immediately
    redirect("error-404");
    exit();
}

if (!$token_info || $token_info['is_used'] == 1) {
    redirect("error-link-expired"); 
    exit();
}

// if($user->countEmail($url_token) < 0){
    // header("Location: error-404");
    // exit();
// }


}else {
    // No token provided in the URL string
    header("Location: error-404.php");
    exit();
}

//// Ensure $date actually has the database timestamp string, otherwise fallback to now
$token_time = isset($today) ? strtotime($today) : time(); 

// 15 mins expiration threshold (900 seconds)
$expiry_time = $token_time + 900; 

// If the current time is past the expiry time, kill the link
if (time() > $expiry_time) {
    redirect("error-404");
    exit(); // Always call exit() after a redirect header to stop script execution!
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

    $new_user_id = $user->Addamin($addUser);

    if ($new_user_id) {  
    // 3. Pass the newly captured ID directly into Addcompanies
    if ($user->Addcompanies($new_user_id, $companyName)) {
         $customer->UpdateadminCustomer($companyName, $company_sector, $mail);
         $user->markTokenAsUsed($url_token);
         redirect("login");
    } else {
        echo "User created, but failed to link the company.";
    }
} else {
    echo "Failed to register user.";
}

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
                                <option value="Education">Education</option>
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