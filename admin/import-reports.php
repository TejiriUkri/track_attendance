<?php
ini_set('memory_limit', '1024M'); // 1 GB
// Include configuration and required files
require_once("../resources/Config.php");
// require_once("../config/db.php");
require_once("../models/Customer.php");
require_once("../models/User.php");

// Initialize User model
$user = new User();

// Set page variable for header inclusion
$page = 'import-reports';

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");

// Set timezone and date variables
date_default_timezone_set('Africa/Lagos');
$current_date = date("F j, Y");
$current_month = date("F");
$companyName = $_SESSION['companyName'];

// Require PhpSpreadsheet autoload
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Handle file import
if (isset($_POST['import'])) {
    $fileName = $_FILES['file']['name'];
    $file_ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $allowed_ext = ['xls', 'csv', 'xlsx'];

    if (in_array($file_ext, $allowed_ext)) {
        $targetPath = 'uploads/' . $fileName;
        move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

        $spreadsheet = IOFactory::load($targetPath);
        $excelData = $spreadsheet->getActiveSheet()->toArray();

        $count = 0;
        foreach ($excelData as $row) {
            if ($count > 0 && !empty($row[0])) { // Skip header and empty rows
                $email = $row[2];

                $addUsers = [
                    'firstname' => $row[0],
                    'lastname' => $row[1],
                    'address' => $row[4],
                    'email' => $email,
                    'birthday' => $row[3],
                    'phoneNO' => $row[8],
                    'status' => 'absent',
                    'gender' => strtolower($row[5]),
                    'department' => strtolower($row[7]),
                    'role' => strtolower($row[6]),
                    'Date_Added' => $current_date,
                    'image' => '',
                    'companyName' => $companyName
                ];

                if ($user->users_count($email) > 0) {
                    $msg = "User Already Exists";
                } elseif(empty($email)) {
                    $msg = "⚠️ Email is required and cannot be empty.";
                    $msg = "Users Imported Successfully";
    
                      }else {
                    $user->ImportedUsers($addUsers);
                    $msg = "Users Imported Successfully";

}
                }
            }
            $count++;
        }else{
        $msg = "Invalid file type. Only XLS, CSV, XLSX allowed.";
    }
    unlink($targetPath); // Clean up uploaded file
}
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Import Reports</title>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
</head>
<body>
    <div class="page-wrapper">
        <div class="content">
            <div class="row">
                <div class="col-sm-8 col-5">
                    <h4 class="page-title">Import Reports</h4>
                </div>
                <div class="col-sm-4 col-7 text-right m-b-30">
                    <a href="template.xlsx" class="btn btn-primary btn-rounded float-right" download>
                        <i class="fa fa-download"></i> Download Template
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card-box">
                        <?php if (isset($msg)): ?>
                            <small class="bg bg-success"><?php echo $msg; ?></small>
                        <?php endif; ?>
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Import File</label>
                                        <input type="file" name="file" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <small class="bg bg-warning">Note: All column should be filled before importing.</small>
                            <div class="text-center m-t-20">
                                <button type="submit" name="import" class="btn btn-primary">Import</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-striped custom-table mb-0 datatable">
                            <thead class="thead-dark">
                                <tr>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Birthday</th>
                                    <th>Address</th>
                                    <th>Gender</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Phone No</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $companyName = $_SESSION['companyName'];
                                $admin = "Admin";
                                $rows = $user->CountNotAdmin($companyName, $admin);
                                $limit = pagination($rows ?: 1);
                                $users = $user->users($companyName, $admin, $limit);

                                foreach ($users as $row) {
                                    $firstname = ucwords($row['firstname']);
                                    $lastname = ucwords($row['lastname']);
                                    $email = $row['email'];
                                    $birthday = $row['birthday'];
                                    $address = $row['address'];
                                    $gender = $row['gender'];
                                    $role = $row['role'];
                                    $department = $row['department'];
                                    $phoneNo = $row['phoneNO'];
                                ?>
                                    <tr>
                                        <td><strong><?php echo $firstname; ?></strong></td>
                                        <td><strong><?php echo $lastname; ?></strong></td>
                                        <td><?php echo $email; ?></td>
                                        <td><?php echo $birthday; ?></td>
                                        <td><?php echo $address; ?></td>
                                        <td><?php echo $gender; ?></td>
                                        <td><?php echo $role; ?></td>
                                        <td><?php echo $department; ?></td>
                                        <td class="text-center"><?php echo $phoneNo; ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php if (isset($_SESSION['page'])) { echo $_SESSION['page']; } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar-overlay" data-reff=""></div>
    </div>

    <!-- Include JavaScript dependencies -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>