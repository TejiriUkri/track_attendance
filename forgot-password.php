<?php
// Include configuration and required files
require_once("./resources/Config.php");
require_once("models/Customer.php");
require_once("models/User.php");

// Initialize models
$user = new User();
$customer = new Customer();

// Establish clean PDO instance
$db = new Database();
$pdo = $db->getConnection();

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
        $result = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Invalid email address. Enter a valid email address!</p>";
    } else {
        try {
            // Fixed: Replaced vulnerable mysqli with secure PDO Prepared Statements
            $stmt = $pdo->prepare("SELECT firstname, lastname FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $username = trim($row['firstname'] . ' ' . $row['lastname']);
                
                // Upgraded: Replaced weak md5-rand token with cryptographically secure bytes
                $token = bin2hex(random_bytes(32));
                
                // Fires your native model system updates safely
                


                // Construct clean structured HTML message body
                $resetLink = "http://localhost/track_attendance/reset-password?token=" . $token;
                $emailBody = "
                    <h3>Password Recovery Request</h3>
                    <p>Hello " . htmlspecialchars($username) . ",</p>
                    <p>We received a request to reset your password for your account. Click the link below to proceed:</p>
                    <p><a href='" . $resetLink . "' style='padding: 10px 15px; background-color: #343a40; color: #fff; text-decoration: none; border-radius: 4px; display: inline-block;'>Reset Password</a></p>
                    <p>If you did not make this request, you can safely ignore this email.</p>
                ";

                $mail = new PHPMailer(true);

                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'tonytechonology@gmail.com';
                
                // Note: If using Gmail, this needs to be a 16-character App Password, not your raw password
                $mail->Password = 'rmydwyxeivrokote'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->SMTPSecure = 'ssl'; 
                $mail->Port       = 465;
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
                $mail->setFrom('tonytechonology@gmail.com', 'Attendance Track');
                $mail->addAddress($email, $username);
                $mail->addReplyTo("tonytechonology@gmail.com", "Attendance Track");

                $mail->isHTML(true);
                $mail->Subject = 'Password Recovery - Attendance Track';
                $mail->Body = $emailBody;

                $mail->send();
                $user->forgot_password($email, $token);

                $result = "<p class='alert alert-success alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>A password recovery link has been dispatched to your inbox.</p>";
                
                } else {
                $result = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>No account found matching that email address.</p>";
            }
        } catch (Exception $e) {
            $result = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Message could not be sent. Mailer Error: {$mail->ErrorInfo}</p>";
        } catch (PDOException $db_err) {          
$result = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Database Error: " . htmlspecialchars($db_err->getMessage()) . "</p>";
     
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
                    <form action="" method="post" class="form-signin">
                        <div class="account-logo">
                            <!-- <a href="index.php"><img src="assets/img/logo.png" alt=""></a> -->
                        </div>
                        <?php echo $result; ?>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" autofocus="" name="email" class="form-control" required>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="forgot" class="btn btn-dark account-btn">Request Reset Link</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>