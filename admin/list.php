<?php
// Include configuration and required files
require_once("../resources/Config.php");

// Set page variable for header inclusion
$page = 'attendance';

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance List</title>
</head>
<body>
    <div class="main-wrapper">
        <div class="page-wrapper">
            <div class="content">
                <form action="" method="post">
                    <div class="table-responsive">
                        <div class="col-xs-4"></div>
                        <?php
                        // Decode parameters
                        $user = base64_decode($_GET['user']);
                        $service = base64_decode($_GET['service']);
                        $sunday = "Sunday";
                        $saturday = 'Saturday';
                        // Fetch attendance based on service
                        if ($service == 'Sunday Service') {
                            $result = $pdo->prepare("SELECT * FROM attendance WHERE status_day != :status_sun AND status_day != :status_sat  AND userid != :userid ");
                                $result->execute(['status_sun' => $sunday,
                                                'status_sat' => $saturday,
                                                'userid' => $user
                                             ]);
                        }
                        // Fetch user name
                           $stmt = $pdo->prepare("SELECT fullname FROM attendance WHERE ID = :userid ");
                                $stmt->execute(['userid' => $user]);
                                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                        $name = !empty($row['fullname']) ? ucwords($row['fullname']) : '';
                        ?>
                        <!-- Display user name -->
                        <div style="text-align: center; color: white; font-size: 24px;"><span><?php echo $name; ?></span></div>

                        <table class="table table-border table-striped custom-table mb-0">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                    <?php while ($rows = $result->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><a href=''>Absent</a></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td><?php echo $rows['status_date']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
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