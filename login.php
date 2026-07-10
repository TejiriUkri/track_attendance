<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include configuration and required files
// require_once("config/db.php");
require_once("./resources/Config.php");
require_once("models/Customer.php");
require_once("models/User.php");


// Initialize User model
$user = new User();

$db = new Database();
$pdo = $db->getConnection();


// Redirect if already logged in
if (isset($_SESSION['ID'])) {
    redirect('error-500');
} else {
    // Handle login form submission
    if (isset($_POST['submit'])) {
        $email = escape_string($_POST['email']);
        $password = escape_string($_POST['password']);
    // // Fetch stored password
    $results = $user->storedPassword($email);

    // Initialize variable to avoid undefined error
    $storedPassword = null;

    // If results found, assign the stored password
    if (!empty($results)) {
    foreach ($results as $result) {
        $storedPassword = $result['password'];
    }
}

    // Verify password only if $storedPassword exists
if ($storedPassword && password_verify($password, $storedPassword)) {
    $rows = $user->Getuser($email, $storedPassword);
    foreach ($rows as $row) {

        // Prevent session fixation attacks
        session_regenerate_id(true);
            
        $_SESSION['ID'] = $row['ID'];
        $_SESSION['name'] = $row['firstname'] . ' ' . $row['lastname'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['companyName'] = $row['companyName']; 

        // Fetch the company_id associated with this admin
        $stmtCompany = $pdo->prepare("SELECT id FROM companies WHERE user_id = ?"); 
        // (Note: use whatever your column name is for the admin ID in the companies table, e.g., user_id or admin_id)
        $stmtCompany->execute([$row['ID']]);
        $companyData = $stmtCompany->fetch();

        if ($companyData) {
            $_SESSION['company_id'] = $companyData['id']; // Store it in session!
        } else {
            // Optional: Handle case where admin hasn't created a company profile yet
            $_SESSION['company_id'] = null; 
        }    


        if ($row['role'] == 'Admin') {
            $id = base64_encode($_SESSION['ID']);

            if (empty($row['birthday']) || empty($row['firstname']) || empty($row['lastname']) || empty($row['email']) || empty($row['phoneNO']) || empty($row['gender']) || empty($row['department'])) {
                $_SESSION['message'] = "<p class='alert alert-warning alert-dismissible'> 
                    <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                    <small style='text-align: center; font-size:14px;'> Complete Filing Your Profile! 
                    <a href='profile?user=$id'>Click Here</a></small>
                </p>";
            }

            redirect('./admin/index');
        }
    }
}else {
    echo "<small class='bg bg-danger' style='color:white; font-size:14px;'>Invalid Email Or Password</small>";
}

}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/styles.css">
    <link rel="stylesheet" type="text/css" href="assets/css/animate.css">
    <script src='assets/ass/jquery-3.0.0.js' type='text/javascript'></script>
    <link href="assets/ass/cropper.css" rel="stylesheet"/>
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
                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" autofocus="" name="email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="form-group text-right">
                            <a href="forgot-password">Forgot your password?</a>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="submit" class="btn btn-dark account-btn">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>