<?php 
require_once("../resources/Config.php");
require_once('../models/User.php');

// Initialize database connection
$db = new Database();
$pdo = $db->getConnection();

$page = 'visitor-qrcode'; 
include(TEMPLATE_FRONT . DS . "admin_header.php");
?>
 
<div class="page-wrapper">
    <div class="content">
        <div class="row">
            <div class="col-sm-12">
                <h4 class="page-title text-center mb-4">Visitor Scan Logs</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline-secondary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Recent Entry Activity</h3>
                        <a href="../Generate_Qrcode.php" class="btn btn-sm btn-primary">Generate New Pass</a>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover custom-table mb-0" id="scanLogsTable">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Log ID</th>
                                        <th>Visitor Name</th>
                                        <th>Target Company</th>
                                        <th>Scan Timestamp</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    try {
                                        $admin_company = $_SESSION['companyName'];
                                        // Fetch the latest logs, ordering by the most recent scan first
                                        $stmt = $pdo->prepare("SELECT id, visitor_name, company_visited, scan_time, status FROM scan_logs WHERE company_visited = :company ORDER BY scan_time DESC LIMIT 1000");
                                        $stmt->execute(['company' => $admin_company]);
                                        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                        if (count($logs) > 0) {
                                            foreach ($logs as $log) {
                                                // Format the timestamp to be highly readable (e.g., "17 Jul 2026, 08:15 AM")
                                                $formattedTime = date('d M Y, h:i A', strtotime($log['scan_time']));
                                                
                                                // Color-code the status badge dynamically
                                                $badgeClass = ($log['status'] === 'Allowed') ? 'badge-success' : 'badge-warning';

                                                echo "<tr>";
                                                echo "<td>#" . htmlspecialchars($log['id']) . "</td>";
                                                echo "<td><strong>" . htmlspecialchars($log['visitor_name']) . "</strong></td>";
                                                echo "<td>" . htmlspecialchars($log['company_visited']) . "</td>";
                                                echo "<td>" . $formattedTime . "</td>";
                                                echo "<td><span class='badge " . $badgeClass . "'>" . htmlspecialchars($log['status']) . "</span></td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='5' class='text-center text-muted py-4'>No scan logs recorded yet.</td></tr>";
                                        }
                                    } catch (PDOException $e) {
                                        echo "<tr><td colspan='5' class='text-center text-danger py-4'>Error loading tracking data.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php #include(TEMPLATE_FRONT . DS . "footer.php") ?>
<script src="assets/js/jquery-3.2.1.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<!-- If you are using DataTables, initializing it here will automatically add Search and Pagination! -->
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/js/jquery.slimscroll.js"></script>
<script src="assets/js/app.js"></script>

<script>
    // Initialize standard DataTable for instant search & pagination out of the box
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#scanLogsTable').DataTable({
                "order": [[ 3, "desc" ]], // Sort by the 4th column (Scan Timestamp) descending
                "pageLength": 25,
                "language": {
                    "search": "Filter Logs:"
                }
            });
        }
    });
</script>
</body>
</html>