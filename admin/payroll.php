<?php
// Include configuration and required files
require_once("../resources/Config.php");
// require_once("../config/db.php");
require_once("../models/Customer.php");
require_once("../models/User.php");

// Set page variable for header inclusion
$page = 'Payroll';

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payroll</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Handle search input
            $("#search").on("input", function() {
                var search = $(this).val();
                $.ajax({
                    type: "POST",
                    url: "search.php",
                    data: { name: search },
                    success: function(data) {
                        $("#output").html(data);
                        $(".tilting").html(
                            '<a href="export?data=' + encodeURIComponent(search) + '" class="btn btn-primary">' +
                            '<i class="fa fa-upload"></i> Export Searched Query</a>'
                        );
                    }
                });
            });
        });
    </script>
</head>
<body>
    <div class="main-wrapper">
        <div class="page-wrapper">
            <div class="content">
                <a href="" data-toggle="modal" data-target="#salary" class="btn btn-primary btn-rounded">
                    <i class="fa fa-plus"></i> Add Salary
                </a>
                <form action="" method="post">
                    <div class="table-responsive">
                        <div class="col-xs-4">
                            <?php
                            // Handle form submission for salary update
                            if (isset($_POST['submit'])) {
                                $ID = $_POST['ID'];
                                $salary_date = $_POST['salary_date'];
                                $salary = $_POST['staff_salary'];
                                $query = mysqli_query($connection, "UPDATE users SET salary = '$salary', salary_date = '$salary_date' WHERE ID = '$ID'");
                            }
                            ?>
                        </div>
                        <div style="text-align: center; color: white; font-size: 24px;"><span>Payroll</span></div>
                        <input type="text" name="searchKeyword" placeholder="Enter your search keyword" id="search" class="form-control">
                        <div class="tilting"></div>
                        <table class="table table-border table-striped custom-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width:25%;">Staff</th>
                                    <th>Staff ID</th>
                                    <th>Email</th>
                                    <th>Payment Date</th>
                                    <th>Role</th>
                                    <th>Salary</th>
                                    <th>Payslip</th>
                                </tr>
                            </thead>
                            <tbody id="output">
                                <?php
                                $companyName = $_SESSION['companyName'];
                                $admin = "Admin";
                                $user = new User();
                                $rows = $user->CountNotAdmin($companyName, $admin);
                                $limit = pagination($rows ?: 1);
                                $result = $user->users($companyName, $admin, $limit);

                                foreach ($result as $row) {
                                    $ID = $row['ID'];
                                    $firstname = ucwords($row['firstname']);
                                    $lastname = ucwords($row['lastname']);
                                    $role = ucwords($row['role']);
                                    $email = $row['email'];
                                    $salary = $row['salary'];
                                    $salary_date = $row['salary_date'];
                                    $encoded_id = base64_encode($ID);
                                ?>
                                    <tr>
                                        <td><a href='report?user=<?php echo $encoded_id; ?>'><?php echo $firstname . ' ' . $lastname; ?></a></td>
                                        <td><span > <?php echo "FT-000".$ID ?></span></td>
                                        <td><span><?php echo $email; ?></span></td>
                                        <?php $date = date('F j, Y', strtotime($salary_date)); 
                                        $dataDate = base64_encode($date);?>  
                                        <td><a href='?'><?php if($date != "January 1, 1970"){echo $date;}?></a></td>
                                        <td><?php echo $role; ?></td>  
                                        <td><span> <?php if (empty($salary)) {
                                        echo '---'; }else{
                                        echo '<span>&#8358;</span>'.$salary; 	
                                        }  ?></span></td>                            
                                        <td><a class="btn btn-sm btn-primary" href="payslip?ft=<?php echo $encoded_id; ?>&date=<?php echo $dataDate; ?>">Generate Slip</a></td> 
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Salary Modal -->
    <div class="modal fade" id="salary" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="padding:20px 50px;">
                    <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
                    <h3 align="center"><big><b>Add Salary</b></big></h3>
                </div>
                <div class="modal-body" style="padding:40px 50px;">
                    <form class="form-horizontal" action="" name="form" method="post">
                        <div class="form-group">
                            <label>Staff Name:</label>
                            <select name="ID" class="form-control" required>
                                <?php
                                $result = $user->users($companyName, $admin, $limit);
                                foreach ($result as $row) {
                                    $ID = $row->ID;
                                    $firstname = ucwords($row->firstname);
                                    $lastname = ucwords($row->lastname);
                                    echo "<option value='$ID'>$firstname $lastname</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Salary:</label>
                            <input type="text" name="staff_salary" class="form-control" placeholder="Enter Staff Salary" required>
                        </div>
                        <div class="form-group">
                            <label>Date Of Payment:</label>
                            <input type="date" name="salary_date" class="form-control" placeholder="Salary Payment Date" required>
                        </div>
                        <div class="form-group">
                            <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar-overlay" data-reff=""></div>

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