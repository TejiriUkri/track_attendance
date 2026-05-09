<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include configuration and required files
require_once("../resources/Config.php");
// require_once("../config/db.php");
require_once("../models/Customer.php");
require_once("../models/User.php");

// Set page variable for header inclusion
$page = 'Add';

// Initialize User model
$user = new User();

// $db = new Database();
// $pdo = $db->pdo;

// Set timezone and date variables
date_default_timezone_set('Africa/Lagos');
$current_date = date("F j, Y");
$current_month = date("F");

// Handle form submission
if (isset($_POST['register'])) {
    // Sanitize input data
    $_POST['firstname'];
    $addUser = [
        'firstname' => escape_string($_POST['firstname']),
        'lastname' => escape_string($_POST['lastname']),
        'address' => escape_string($_POST['address']),
        'email' => escape_string($_POST['email']),
        'birthday' => escape_string($_POST['birthday']),
        'phoneNO' => escape_string($_POST['phoneNO']),
        'status' => "Absent",
        'Date_Added' => escape_string($_POST['Date_Added']),
        'gender' => escape_string($_POST['gender']),
        'department' => escape_string($_POST['department']),
        'image' => '',
        'role' => escape_string($_POST['role']),
        'companyName' => escape_string($_POST['company']),
    ];

    // Handle file upload
    if (isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '') {
        $todir = 'image/';
        $image = $_FILES['file']['name'];
        $tempname = $_FILES['file']['tmp_name'];
        move_uploaded_file($tempname, $todir . basename($image));
        $addUser['image'] = $image;
    }

    // Check if email already exists
    if (email_exists($addUser['email'])) {
        set_message("This email already exists");
    } else {
        $user->ImportedUsers($addUser);
        set_message("Staff added successfully");
    }
}

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff</title>
</head>
<body>
    <div class="page-wrapper">
        <div class="content">
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Add Staff</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <form action="add_staff.php" method="post" enctype="multipart/form-data">
                        <div class="card-box">
                            <!-- Display session message -->
                            <small class="bg bg-success"><?php display_message(); ?></small>

                            <div class="row">
                                <!-- Left Column: Personal Details -->
                                <div class="col-md-6">
                                    <h4 class="card-title">Personal Details</h4>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Name:</label>
                                        <div class="col-lg-9">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="text" name="firstname" placeholder="First name" class="form-control" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" name="lastname" placeholder="Last name" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Gender:</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="gender" required>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Birthday:</label>
                                        <div class="col-lg-9">
                                            <input type="date" name="birthday" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Add Image:</label>
                                        <div class="col-lg-9">
                                            <input type="file" name="file" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Department:</label>
                                        <div class="col-lg-9">
                                            <input type="text" name="department" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column: Contact and Company Details -->
                                <div class="col-md-6">
                                    <h4 class="card-title">Contact Details</h4>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Email:</label>
                                        <div class="col-lg-9">
                                            <input type="email" name="email" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Phone:</label>
                                        <div class="col-lg-9">
                                            <input type="number" name="phoneNO" maxlength="11" oninput="if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Company:</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="company" required>
                                                <option value="<?php echo $_SESSION['companyName']; ?>"><?php echo $_SESSION['companyName']; ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Address:</label>
                                        <div class="col-lg-9">
                                            <input type="text" name="address" maxlength="65" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Staff Category:</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="role">
                                                <option value="HOD">Director/Head of Department</option>
                                                <option value="Manager">Manager</option>
                                                <option value="Supervisor">Supervisor</option>
                                                <option value="HR">Human Resources Officer</option>
                                                <option value="Volunteer">Volunteer</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden Fields -->
                            <div class="form-group row" hidden>
                                <label class="col-lg-3 col-form-label">Date Added:</label>
                                <div class="col-lg-9">
                                    <select name="Date_Added" class="form-control">
                                        <option value="<?php echo $current_date; ?>"><?php echo $current_date; ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row" hidden>
                                <label class="col-lg-3 col-form-label">Month:</label>
                                <div class="col-lg-9">
                                    <select name="month" class="form-control">
                                        <option value="<?php echo $current_month; ?>"><?php echo $current_month; ?></option>
                                    </select>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-right">
                                <button type="submit" name="register" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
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
    </div>
</body>
</html>