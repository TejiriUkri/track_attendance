<?php
// ✅ Ensure session variables exist
if (!isset($_SESSION['name']) || !isset($_SESSION['companyName'])) {
    $logFile = __DIR__ . '/error_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[{$timestamp}] Unauthorized access attempt on admin_main.php\n", FILE_APPEND | LOCK_EX);
    die("Unauthorized access. Please log in.");
}

$name = $_SESSION['name'];
$companyName = $_SESSION['companyName'];
$volunteer = 'volunteer';
$currentMonth = date('F'); // e.g. "September"
$logFile = __DIR__ . '/error_log.txt';

function logError(string $message, string $filePath) {
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($filePath, "[{$timestamp}] {$message}\n", FILE_APPEND | LOCK_EX);
}

try {
    // 🟢 1. Get total staff
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE companyName = :companyName");
    $stmt->execute(['companyName' => $companyName]);
    $staff = $stmt->fetchColumn();

    // 🟢 2. Get volunteer staff
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = :volunteer AND companyName = :companyName");
    $stmt->execute(['companyName' => $companyName, 'volunteer' => $volunteer]);
    $vstaff = $stmt->fetchColumn();
    
  // 🟢 3. Get present count this month (Using INNER JOIN and MONTHNAME)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM attendance a
        INNER JOIN users u ON a.userid = u.ID
        WHERE u.companyName = :companyName AND MONTHNAME(a.log_date) = :currentMonth
    ");
    $stmt->execute(['currentMonth' => $currentMonth, 'companyName' => $companyName]);
    $present_count = $stmt->fetchColumn();

    // 🟢 4. OPTIMIZED: Count staff added this month using a single SQL query
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE companyName = :companyName AND MONTH(Date_Added) = MONTH(CURRENT_DATE())");
    $stmt->execute(['companyName' => $companyName]);
    $count = $stmt->fetchColumn();

 // 🟢 5. OPTIMIZED: Fetch all attendance for the year in ONE query
    $stmt = $pdo->prepare("
        SELECT MONTHNAME(a.log_date) AS status_month, COUNT(*) as month_count 
        FROM attendance a 
        INNER JOIN users u ON a.userid = u.ID
        WHERE u.companyName = :companyName 
        GROUP BY MONTHNAME(a.log_date)
    ");
    $stmt->execute(['companyName' => $companyName]);
    $groupedAttendance = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // 🟢 6. Prepare month array (default to 0 if no attendance that month)
    $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    $monthCounts = [];
    foreach ($months as $month) {
        $monthCounts[$month] = isset($groupedAttendance[$month]) ? (int)$groupedAttendance[$month] : 0;
    }

    // 🟢 7. Update adminbarchart table
    $id = 1; 
    $updateQuery = "
        UPDATE adminbarchart SET
            January = :January, February = :February, March = :March, April = :April,
            May = :May, June = :June, July = :July, August = :August,
            September = :September, October = :October, November = :November, December = :December
        WHERE id = :id
    ";
    $updateStmt = $pdo->prepare($updateQuery);
    $updateParams = array_merge($monthCounts, ['id' => $id]);
    $updateStmt->execute($updateParams);

    // 🟢 8. Fetch updated chart data
    $selectStmt = $pdo->prepare("SELECT * FROM adminbarchart WHERE id = :id");
    $selectStmt->execute(['id' => $id]);
    $row = $selectStmt->fetch();

    $Total_daysPresent = [];
    foreach ($months as $month) {
        $Total_daysPresent[] = (int)$row[$month];
    }

} catch (PDOException $e) {
    logError("Database Error: " . $e->getMessage(), $logFile);
    die("A critical database error occurred: " . $e->getMessage());
}
?>

<div class="content">
    <div class="row">
        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="dash-widget">
                <span class="dash-widget-bg1"><i class="fa fa-users" aria-hidden="true"></i></span>
                <div class="dash-widget-info text-right">
                    <h3><?php echo $staff; ?></h3>
                    <span class="widget-title1">No of Staff<?php echo $staff > 1 ? 's' : ''; ?> <i class="fa fa-check" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="dash-widget">
                <span class="dash-widget-bg2"><i class="fa fa-user-o"></i></span>
                <div class="dash-widget-info text-right">
                    <h3><?php echo $vstaff; ?></h3>
                    <span class="widget-title2">No of Volunteer Staff<?php echo $vstaff > 1 ? 's' : ''; ?> <i class="fa fa-check" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="dash-widget">
                <span class="dash-widget-bg3"><i class="fa fa-user" aria-hidden="true"></i></span>
                <div class="dash-widget-info text-right">
                    <h3><?php echo $count; ?></h3>
                    <span class="widget-title3">Staff Added This Month <i class="fa fa-check" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="dash-widget">
                <span class="dash-widget-bg4"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                <div class="dash-widget-info text-right">
                    <h3><?php echo $present_count; ?></h3>
                    <span class="widget-title4">Present <i class="fa fa-check" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12 col-md-6 col-lg-6 col-xl-6">
            <div class="card">
                <div class="card-body">
                    <div class="chart-title">
                        <h4>Active Staff Bar-Chart</h4>
                        <span class="float-right"><i class="fa fa-caret-up" aria-hidden="true"></i></span>
                    </div>  
                    <canvas id="linegraph"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-6 col-lg-6 col-xl-6 search-div">
            <div class="card">
                <div class="card-body">
                    <div class="chart-title">
                        <div class="float-right">
                            <ul class="chat-user-total">
                                <li><i class="fa fa-circle current-users" aria-hidden="true"></i></li>
                                <li><i class="fa fa-circle old-users" aria-hidden="true"></i> </li>
                            </ul>
                        </div>
                    </div>  
                    
                    <form action="" method="post" class="search-bar">
                        <small id="myDIV">Search For Staff Member</small>
                        <input type="search" name="search" placeholder=" search..." required>
                        <button class="search-btn" name="submit" type="submit"></button>
                    </form>
                    
                    <table class="table mt-3">
                        <tbody id="output">
                        <?php 
                        if (isset($_POST['submit'])) {
                            // 🟢 SECURED: Fixed SQL Injection vulnerability
                            $searchTerm = '%' . $_POST['search'] . '%';
                            $stmt = $pdo->prepare("SELECT * FROM users WHERE companyName = :companyName AND firstname LIKE :search");
                            $stmt->execute(['companyName' => $companyName, 'search' => $searchTerm]);
                            
                            while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $ID = ucwords($rows['ID']);
                                $fullname = ucwords($rows['firstname'] .' '. $rows['lastname']);
                                $department = $rows['department'];
                                $encoded_id = base64_encode($ID);
                        ?>
                            <tr>
                                <td><a href='report?user=<?php echo $encoded_id; ?>'><?php echo htmlspecialchars($fullname); ?></a></td> 
                                <td><span> --- </span></td>
                                <td><span><?php echo htmlspecialchars($department); ?></span></td>
                            </tr>
                        <?php 
                            } 
                        } 
                        ?>      
                        </tbody> 
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12 col-md-6 col-lg-8 col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title d-inline-block">Upcoming Birthdays</h4> 
                    <a href="birthday" class="btn btn-primary float-right">View all</a>
                </div>
                
                <?php 
                // Fetch birthdays only for the current month
                $stmt = $pdo->prepare("SELECT * FROM users WHERE companyName = :companyName AND MONTH(birthday) = MONTH(CURRENT_DATE())");
                $stmt->execute(['companyName' => $companyName]);

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $birthdate = $row['birthday'];
                    $firstname = $row['firstname'] . ' ' . $row['lastname'];
                    $phoneNO = $row['phoneNO'];
                    $id = base64_encode($row['ID']);
                ?> 
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <td style="min-width: 200px;">
                                        <a class="avatar" href=""><img src="assets/img/user.jpg" alt="" class="w-40 rounded-circle"></a>
                                        <h2><a href="edit-profile?user=<?php echo $id ?>"><?php echo htmlspecialchars($firstname); ?> <br><span>Phone: <?php echo htmlspecialchars($phoneNO); ?></span></a></h2>
                                    </td>                
                                    <td class="text-right">
                                        <h5 class="time-title p-0">Birthday Date</h5>
                                        <p><?php echo date('F j', strtotime($birthdate)); ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php } ?>   
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4 col-xl-4">
            <div class="card member-panel">
                <div class="card-header">
                    <h4 class="card-title mb-0">Recent Attendance</h4>
                </div>
                <div class="card-body">
                    <?php
                    $limit = 6;
                    // Use INNER JOIN to grab the user's name and role along with their attendance
                    $stmt = $pdo->prepare("
                        SELECT u.firstname, u.lastname, u.role, a.log_date, a.time_clock_in 
                        FROM attendance a
                        INNER JOIN users u ON a.userid = u.ID
                        WHERE u.companyName = :companyName 
                        ORDER BY a.id DESC 
                        LIMIT :limit
                    ");
                    $stmt->bindValue(':companyName', $companyName, PDO::PARAM_STR);
                    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
                    $stmt->execute();

                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        // Rebuild the fullname from the users table
                        $fullname = $row['firstname'] . ' ' . $row['lastname'];
                        $role = $row['role'];
                    ?>
                    <ul class="contact-list">
                        <li>
                            <div class="contact-cont">
                                <div class="float-left user-img m-r-10">
                                    <img src="assets/img/user.jpg" alt="" class="w-40 rounded-circle">
                                </div>
                                <div class="contact-info">
                                    <span class="contact-name text-ellipsis"><?php echo htmlspecialchars($fullname); ?></span>
                                    <span class="contact-date"><?php echo htmlspecialchars($role); ?></span> 
                                </div>
                            </div>
                        </li>
                    </ul>
                    <?php } ?>      
                </div>
                <div class="card-footer text-center bg-white">
                    <a href="attendance" class="text-muted">View all staff</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    // Attendance Present Line Chart
    const lineData = {
        labels: labels,
        datasets: [{
            label: " Attendance HR (Present)",
            backgroundColor: "rgba(0, 158, 251, 0.5)",
            borderColor: "rgba(0, 158, 251, 1)",
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            data: <?php echo json_encode($Total_daysPresent ?? []); ?>
        }]
    };

    const lineCtx = document.getElementById('linegraph')?.getContext('2d');
    if (lineCtx) {
        new Chart(lineCtx, {
            type: 'line',
            data: lineData,
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                interaction: { mode: 'index', intersect: false }
            }
        });
    }
});
</script>