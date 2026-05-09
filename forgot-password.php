<?php
// Include configuration and required files
require_once("./resources/Config.php");
// require_once("config/db.php");
require_once("models/Customer.php");
require_once("models/User.php");

// Initialize models
$user = new User();
$customer = new Customer();

// PHPMailer setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$result = "";
if (isset($_POST["forgot"])) {
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $email = filter_var($email, FILTER_VALIDATE_EMAIL);

    if (!$email) {
        $result = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Invalid email address enter a valid email address!</p>";
    } else {
        $query = mysqli_query($connection, "SELECT * FROM users WHERE email = '$email'");
        $row = mysqli_fetch_array($query);
        $username = $row['firstname'] . ' ' . $row['lastname'];

        if (mysqli_num_rows($query) > 0) {
            $token = md5(uniqid(rand(), true));
            $user->addToken($email, $token);

            $subject = "Password Reset Link: <a href='http://localhost/office-attendance/public/create-password?token=$token'>Reset Password</a>";
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'tonytechonology@gmail.com';
                $mail->Password = 'Tony@123';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                $mail->setFrom('tonytechonology@gmail.com', 'Attendance Track');
                $mail->addAddress($email, $username);
                $mail->addReplyTo("tonytechonology@gmail.com", "Attendance Track");

                $mail->isHTML(true);
                $mail->Subject = 'Password Recovery';
                $mail->Body = $subject;

                $mail->send();
                $result = "<p class='alert alert-success alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Mail has been sent</p>";
            } catch (Exception $e) {
                $result = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Message could not be sent. Mailer Error: {$mail->ErrorInfo}</p>";
            }
        } else {
            $result = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Email does not exist</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Forgot Password</title>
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
                        <?php echo $result; ?>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" autofocus="" name="email" class="form-control" required>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="forgot" class="btn btn-dark account-btn">Forgot Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>