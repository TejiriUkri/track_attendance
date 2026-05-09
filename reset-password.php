<?php
// Include configuration and required files
require_once("./resources/Config.php");
require_once("config/db.php");
require_once("models/Customer.php");
require_once("models/User.php");

// Initialize User model
$user = new User();

// Redirect if token not set
if (!isset($_GET['token'])) {
    redirect("error-404");
}

$msg = "";
$token = $_GET['token'];

// Fetch email from token
$getEmail = $user->getForget_password($token);
foreach ($getEmail as $row) {
    $mail = $row->email;
}

// Check if token exists
if ($user->CountForget_password($token) == 0) {
    redirect("error-404");
}

// Check token expiration (15 minutes)
date_default_timezone_set("Africa/Lagos");
$sqli = "SELECT TIMESTAMPDIFF(SECOND, date, NOW()) AS tdif FROM forgot_password WHERE token = '$token'";
$sql_result = mysqli_query($connection, $sqli);
$row = mysqli_fetch_array($sql_result);
$tdif = $row['tdif'];
if ($tdif > 900) {
    redirect("session_time_out");
}

// Handle password reset
if (isset($_POST['reset'])) {
    $password = escape_string($_POST['password']);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $updatePassword = mysqli_query($connection, "UPDATE users SET password = '$hashedPassword' WHERE email = '$mail'");
    if ($updatePassword) {
        mysqli_query($connection, "DELETE FROM forgot_password WHERE token = '$token'");
        $msg = "<p class='alert alert-success alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Password Updated Successfully! <a class='loginHome' href='login'> Click to login</p>";
    } else {
        $msg = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Something went wrong contact admin</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reset Password</title>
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
                        <?php echo $msg; ?>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" autofocus="" id="showpassword" name="password" class="form-control">
                            <br>
                            <input type="checkbox" style="float: left;" onclick="Show()">
                            <p style="float: left; margin-left: 5px; margin-top: -4px;">Show</p><br>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="reset" class="btn btn-dark account-btn">Reset Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function Show() {
            var password = document.getElementById("showpassword");
            if (password.type === "password") {
                password.type = "text";
            } else {
                password.type = "password";
            }
        }
    </script>
</body>
</html>