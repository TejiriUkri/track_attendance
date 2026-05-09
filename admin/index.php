<?php
// Include configuration file
require_once("../resources/Config.php");

// Define page variable for header inclusion
$page = 'index';

// Include admin header template
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Include jQuery for session message handling -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Hide session message after 10 seconds
            setTimeout(function() {
                $('.session-message').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 10000);
        });
    </script>
</head>
<body>
    <div class="page-wrapper">
        <?php
        // Check if the request URI matches specific admin index paths
        // $valid_uris = [
        //     "https://attendanthr.net.ng/admin/index",
        //     "https://attendanthr.net.ng/admin/index",
        //     "https://attendanthr.net.ng/admin/index.php",
        //     "https://attendanthr.net.ng/admin/index.php"
        // ];

        // if (in_array($_SERVER['REQUEST_URI'], $valid_uris)) {
            // Display session message if it exists
            if (isset($_SESSION['message'])) {
                echo '<div class="session-message">' . $_SESSION['message'] . '</div>';
                unset($_SESSION['message']);
            }

            // Include main admin template
            include(TEMPLATE_FRONT . DS . "admin_main.php");
        // }
        ?>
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
    <script src="assets/js/Chart.bundle.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>