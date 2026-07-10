<?php
// Include configuration and required files
require_once("./resources/Config.php");
// require_once("config/db.php");
require_once("models/Customer.php");
require_once("models/User.php");

// Initialize User model & Database connection engine
$user = new User();
$db = new Database();
$pdo = $db->getConnection();

// Redirect if token is not supplied in the URL
if (!isset($_GET['token']) || empty(trim($_GET['token']))) {
    redirect("error-404");
}

$msg = "";
$token = trim($_GET['token']);
$mail = "";

try {
    // 1. Validate Token Existence and Fetch Owner Details securely
$stmt = $pdo->prepare("SELECT email, UNIX_TIMESTAMP(created_at) AS token_seconds FROM forgot_password WHERE token = :token LIMIT 1");
    $stmt->execute(['token' => $token]);
    $forgotRow = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$forgotRow) {
        // Token does not exist
        redirect("error-404");
    }

    $mail = $forgotRow['email'];

    // 2. Clear out timezone configurations and compare raw epoch seconds directly
    $tokenTimestamp = (int)$forgotRow['token_seconds'];
    $currentTimestamp = time(); // Absolute global standard seconds
    $timeDifference = $currentTimestamp - $tokenTimestamp;

    if ($timeDifference > 900) {
        // Automatically clean up the expired token row instance safely
        $deleteStmt = $pdo->prepare("DELETE FROM forgot_password WHERE token = :token");
        $deleteStmt->execute(['token' => $token]);
        
        redirect("session_time_out");
    }
    // 3. Process Live Password Reset Request Actions
    if (isset($_POST['reset'])) {
        // Enforce basic validation constraints on backend execution layers
        $password = $_POST['password'];

        if (strlen($password) < 6) {
            $msg = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Password must be at least 6 characters long!</p>";
        } else {
            // Begin transactional safe writing space
            $pdo->beginTransaction();

            // Hash using high-security modern criteria engines
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // Update user profile rows securely via parameter mapping tags
            $updatePassword = $pdo->prepare("UPDATE users SET password = :password WHERE email = :email");
            $updateSuccess = $updatePassword->execute([
                'password' => $hashedPassword,
                'email'    => $mail
            ]);

            if ($updateSuccess) {
                // Clear out used token entries instantly to avoid re-use exploits
                $deleteToken = $pdo->prepare("DELETE FROM forgot_password WHERE token = :token");
                $deleteToken->execute(['token' => $token]);

                $pdo->commit();
                $msg = "<p class='alert alert-success alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Password Updated Successfully! <a class='loginHome' href='login'>Click here to login</a></p>";
            } else {
                $pdo->rollBack();
                $msg = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>System error encountered during setup phase.</p>";
            }
        }
    }

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $msg = $msg = "<p class='alert alert-danger alert-dismissible'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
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
                        
                        <h3 class="account-title text-center mb-4">Reset Password</h3>
                        
                        <?php echo $msg; ?>
                        
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" autofocus="" id="showpassword" name="password" class="form-control" required placeholder="Minimum 6 characters">
                            <br>
                            <div class="custom-control custom-checkbox" style="float: left;">
                                <input type="checkbox" class="custom-control-input" id="togglePasswordCheckbox" onclick="TogglePasswordVisibility()">
                                <label class="custom-control-label" for="togglePasswordCheckbox" style="cursor: pointer; user-select: none;">Show Password</label>
                            </div>
                            <br>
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
        function TogglePasswordVisibility() {
            var passwordField = document.getElementById("showpassword");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
    </script>
</body>
</html>