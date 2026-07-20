<?php
// Include configuration and required files
require_once("../resources/Config.php");
// require_once("../config/db.php");
require_once("../models/Customer.php");
require_once("../models/User.php");

// Initialize User model
$user = new User();

// Set page variable for header inclusion
$page = 'export-reports';

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Export Database</title>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Handle export button click
            $("#export-to-excel").on("click", function(e) {
                e.preventDefault();
                $("#hidden-type").val("export-to-excel");
                $("#export-form").submit();
            });
        });
    </script>
</head>
<body>
    echo SESSION['msg'];
    <div class="page-wrapper">
        <div class="content">
            <div class="row">
                <div class="col-sm-8 col-5">
                    <h4 class="page-title">Export Database</h4>
                </div>
                <div class="col-sm-4 col-7 text-right m-b-30">
                    <a href="#" id="export-to-excel" class="btn btn-primary btn-rounded float-right">
                        <i class="fa fa-upload"></i> Export Database
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <form action="export-db" method="post" id="export-form">
                            <input type="hidden" value="" id="hidden-type" name="ExportType">
                            <table class="table table-striped custom-table mb-0 datatable">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Name</th>
                                        <th class="text-center">Email</th>
                                        <th>Birthday</th>
                                        <th>Address</th>
                                        <th>Gender</th>
                                        <th>Department</th>
                                        <th>Role</th>
                                        <th>Phone No</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $companyName = $_SESSION['companyName'];
                                    $admin = "Admin";
                                    $rows = $user->CountNotAdmin($companyName, $admin);
                                    // $limit = pagination($rows ?: 1);
                                    $limit = pagination($rows ?: 1);
                                    
                                    $users = $user->users($companyName, $admin, $limit);

                                    foreach ($users as $row) {
                                        $member_id = base64_encode($row['ID']);
                                        $firstname = ucwords($row['firstname']);
                                        $lastname = ucwords($row['lastname']);
                                        $department = ucwords($row['department']);
                                        $role = strtoupper($row['role']);
                                        $email = $row['email'];
                                        $birthday = date('F j', strtotime($row['birthday']));
                                        $address = $row['address'];
                                        $gender = $row['gender'] === 'female' ? 'F' : 'M';
                                        $phoneNo = $row['phoneNO'];
                                    ?>
                                        <tr>
                                            <td><strong><?php echo $firstname . ' ' . $lastname; ?></strong></td>
                                            <td class="text-center"><?php echo $email; ?></td>
                                            <td><?php echo $birthday; ?></td>
                                            <td><?php echo $address; ?></td>
                                            <td><?php echo $gender; ?></td>
                                            <td><?php echo $department; ?></td>
                                            <td><?php echo $role; ?></td>
                                            <td class="text-center"><?php echo $phoneNo; ?></td>
                                            <td class="text-right">
                                                <div class="dropdown dropdown-action">
                                                    <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a class="dropdown-item" href="edit?edit=<?php echo $member_id; ?>">
                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                        </a>
                                                        <a class="dropdown-item" href="delete?id=<?php echo $member_id; ?>">
                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <?php if (isset($_SESSION['page'])) { echo $_SESSION['page']; } ?>
                        </form>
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
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>