<?php
// Include configuration and required files
require_once("../resources/Config.php");
// require_once("../config/db.php");
require_once("../models/Customer.php");
require_once("../models/User.php");

// Initialize User model
$user = new User();
$successfully = false;

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = $_POST["new_password"];
    $oldPassword = $_POST["old_password"];
    $userId = base64_decode($_GET['user']);

    try {
        // Fetch user password from DB
        $stmt = $pdo->prepare("SELECT password FROM users WHERE ID = :id");
        $stmt->execute([':id' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $storedPassword = $row['password'];

            // Verify old password
            if (password_verify($oldPassword, $storedPassword)) {
                // Hash and update new password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE users SET password = :password WHERE ID = :id");
                $updateStmt->execute([':password' => $hashedPassword, ':id' => $userId]);

                if ($updateStmt->rowCount() > 0) {
                    set_message("Password changed successfully");
                    $successfully = true;
                } else {
                    set_message("No changes made or update failed");
                }
            } else {
                set_message("Invalid old password");
            }
        } else {
            set_message("User not found");
        }

    } catch (PDOException $e) {
        set_message("Database error: " . $e->getMessage());
    }
}


// Set page variable for header inclusion
$page = 'change-password';

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
</head>
<body>
    <div class="page-wrapper">
        <div class="content">
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Change Password</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="card-box">
                            <!-- Display message -->
                            <small class="<?php echo $successfully ? 'bg bg-success' : 'bg bg-danger'; ?>" style="color: white; font-size: 14px;">
                                <?php display_message(); ?>
                            </small>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Old Password:</label>
                                        <div class="col-lg-9">
                                            <input type="password" name="old_password" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">New Password:</label>
                                        <div class="col-lg-9">
                                            <input type="password" name="new_password" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <button type="submit" name="register" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Include JavaScript dependencies -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>