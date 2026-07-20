<?php
// Include configuration and required files
require_once("../resources/Config.php");
// require_once("../config/db.php");
require_once("../models/Customer.php");
require_once("../models/User.php");

// Set page variable for header inclusion
$page = 'attendance';

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");


// Initialize Customer model
$customer = new Customer();
$companyName = $_SESSION['companyName'];

// Get attendance count and set pagination
$rows = $customer->Countattendance($companyName);
$limit = pagination($rows ?: 1);

// Fetch attendance data
$result = $customer->Getattendance($companyName, $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance</title>
    <!-- Include jQuery for AJAX search -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Center table header text */
        th {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="page-wrapper">
            <div class="content">
                <!-- Export Database Button -->
                <form id="export-form" action="export-present" method="post">
                    <input type="hidden" id="hidden-type" name="type">
                    <a href="export-present" id="export-to-excel" class="btn btn-primary btn-rounded">
                        <i class="fa fa-upload"></i> Export Database
                    </a>
                </form>

                <!-- Page Title -->
                <div style="text-align: center; color: white; font-size: 24px;">
                    <span>Office Attendance</span>
                </div>

                <!-- Search Form -->
                <form action="" method="post">
                    <div class="table-responsive">
                        <div class="col-xs-4">
                            <input type="text" name="searchKeyword" placeholder="Enter your search keyword" id="search" class="form-control">
                        </div>
                        <div class="tilting"></div>

                        <!-- Attendance Table -->
                        <table class="table table-border table-striped custom-table mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Full Name</th>
                                    <th></th>
                                    <th>Department</th>
                                    <th></th>
                                    <th>Time Clock In</th>
                                    <th></th>
                                    <th>Time Clock Out</th>
                                    <th></th>
                                    <th>Day</th>
                                    <th></th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="output">
                                <?php foreach ($result as $row): ?>
                                    <?php
                                    $ID = ucwords($row['id']);
                                    $fullname = ucwords($row['firstname'] .' '. $row['lastname']);
                                    $department = ucwords($row['department']);
                                    $time_clock_in = $row['time_clock_in'];
                                    $time_clock_out = $row['time_clock_out'];
                                    $status_day = date('l', strtotime($row['log_date']));
                                    $status_date = date('M j', strtotime($row['log_date']));
                                    $encoded_id = base64_encode($ID);
                                    ?>
                                    <tr>
                                        <td><a href="report?user=<?php echo $encoded_id; ?>"><?php echo $fullname; ?></a></td>
                                        <td></td>
                                        <td><span><?php echo $department; ?></span></td>
                                        <td></td>
                                        <td><span><?php echo $time_clock_in; ?></span></td>
                                        <td></td>
                                        <td><span><?php echo $time_clock_out; ?></span></td>
                                        <td></td>
                                        <td><span><?php echo $status_day; ?></span></td>
                                        <td></td>
                                        <td><?php echo $status_date; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </form>

                <!-- Pagination -->
                <?php if (isset($_SESSION['page'])): ?>
                    <?php echo $_SESSION['page']; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="sidebar-overlay" data-reff=""></div>

    <!-- JavaScript for AJAX Search and Export -->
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

            // Handle export button click
            $("#export-to-excel").on("click", function(e) {
                e.preventDefault();
                $("#hidden-type").val("export-to-excel");
                $("#export-form").submit();
            });
        });
    </script>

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