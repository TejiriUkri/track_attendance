<?php
// --- Database Connection ---
require_once '../resources/Config.php'; // ensure this file creates your $pdo connection

try {
    // Decode and sanitize user ID from GET parameter
    $userId = base64_decode($_GET['edit']);
    if (!is_numeric($userId)) {
        throw new Exception("Invalid user ID");
    }

    // Fetch user data
    $stmt = $pdo->prepare("SELECT * FROM users WHERE ID = :id");
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$userData) {
        throw new Exception("User not found.");
    }

    // Initialize variables for the form fields
    $gender     = htmlspecialchars($userData['gender']);
    $birthday   = htmlspecialchars($userData['birthday']);
    $role       = htmlspecialchars($userData['role']);
    $firstname  = htmlspecialchars($userData['firstname']);
    $lastname   = htmlspecialchars($userData['lastname']);
    $email      = htmlspecialchars($userData['email']);
    $phoneNo    = htmlspecialchars($userData['phoneNO']);
    $address    = htmlspecialchars($userData['address']);
    $department = htmlspecialchars($userData['department']);
    $new_image  = htmlspecialchars($userData['image']);

    // Handle form submission
    if (isset($_POST['submit'])) {
        $oldImage  = htmlspecialchars($userData['image']);

        // Sanitize user input
        $firstname  = trim($_POST['firstname']);
        $lastname   = trim($_POST['lastname']);
        $birthday   = trim($_POST['birthday']);
        $gender     = trim($_POST['gender']);
        $address    = trim($_POST['address']);
        $email      = trim($_POST['email']);
        $role       = trim($_POST['role']);
        $department = trim($_POST['department']);
        $phoneNo    = trim($_POST['phoneNo']);

        // --- Image Upload Handling ---
$todir = 'image/';
$image = $_FILES['file']['name'];
$tempname = $_FILES['file']['tmp_name'];
$target_path = $todir . basename($image);

if (move_uploaded_file($tempname, $target_path)) {
    $new_image = $target_path; // ✅ Store "image/user1.jpg" in DB

    $oldPath = $todir . $oldImage;
    if(!empty($oldImage) && file_exists($oldPath)) {
            unlink($oldPath); // delete old file
        }
}else{
    echo "❌ Failed to upload file";
}


        // --- Update User Data ---
        $update_stmt = $pdo->prepare("
            UPDATE users SET 
                image = :image,
                firstname = :firstname,
                lastname = :lastname,
                birthday = :birthday,
                gender = :gender,
                address = :address,
                email = :email,
                role = :role,
                department = :department,
                phoneNO = :phoneNo
            WHERE ID = :id
        ");

        $update_stmt->execute([
            ':image'      => $new_image,
            ':firstname'  => $firstname,
            ':lastname'   => $lastname,
            ':birthday'   => $birthday,
            ':gender'     => $gender,
            ':address'    => $address,
            ':email'      => $email,
            ':role'       => $role,
            ':department' => $department,
            ':phoneNo'    => $phoneNo,
            ':id'         => $userId
        ]);

        echo "<div style='color: green; font-weight:bold;'>✅ User updated successfully!</div>";
    }
} catch (PDOException $e) {
    echo "<div style='color:red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</div>";
} catch (Exception $e) {
    echo "<div style='color:red;'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}


// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>
    <script>
        $(function() {
            $('#datetimepicker').datetimepicker({
                format: 'YYYY/MM/DD'
            });
        });
    </script>
</head>
<body>
    <div class="page-wrapper">
        <div class="content">
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Edit Profile</h4>
                </div>
            </div>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="card-box">
                    <h3 class="card-title">Basic Information</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="profile-img-wrap">
                                <img class="inline-block"  src="<?php echo $new_image; ?>" alt="user">
                                <div class="fileupload btn">
                                    <span class="btn-text">Edit</span>
                                    <input class="upload" name="file" type="file">
                                </div>
                            </div>
                            <div class="profile-basic">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="focus-label">First Name:</label>
                                        <div class="form-group form-focus">
                                            <input type="text" name="firstname" class="form-control floating" value="<?php echo $firstname; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="focus-label">Last Name:</label>
                                        <div class="form-group form-focus">
                                            <input type="text" name="lastname" class="form-control floating" value="<?php echo $lastname; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="focus-label">Birth Date:</label>
                                        <div class="form-group form-focus">
                                            <div class="cal-icon">
                                                <input class="form-control datetimepicker" id="datetimepicker" name="birthday" type="text" value="<?php echo $birthday; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="focus-label">Gender:</label>
                                        <div class="form-group form-focus select-focus">
                                            <select name="gender" class="form-control floating" required>
                                                <option value="<?php echo $gender; ?>"><?php echo $gender; ?></option>
                                                <?php echo $gender === 'male' ? '<option value="female">Female</option>' : '<option value="male">Male</option>'; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-box">
                    <h3 class="card-title">Contact Information</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="focus-label">Address:</label>
                            <div class="form-group form-focus">
                                <input type="text" name="address" class="form-control floating" value="<?php echo $address; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="focus-label">Email:</label>
                            <div class="form-group form-focus">
                                <input type="email" name="email" class="form-control floating" value="<?php echo $email; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="focus-label">Role:</label>
                            <div class="form-group form-focus">
                                <select class="form-control" name="role">
                                    <option value="<?php echo $role; ?>" selected><?php echo $role; ?></option>
                                    <option value="HOD">Director/Head of Department</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="HR">Human Resources Officer</option>
                                    <option value="Volunteer">Volunteer</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="focus-label">Department:</label>
                            <div class="form-group form-focus">
                                <input type="text" name="department" class="form-control floating" value="<?php echo $department; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="focus-label">Phone Number:</label>
                            <div class="form-group form-focus">
                                <input type="text" name="phoneNo" class="form-control floating" value="<?php echo $phoneNo; ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center m-t-20">
                    <button class="btn btn-primary submit-btn" name="submit" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Include JavaScript dependencies -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>