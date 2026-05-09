<?php
$name = $_SESSION['name'];
$companyName = $_SESSION['companyName'];
$volunteer = 'volunteer';
$currentMonth = date('F'); // e.g. "September"

// 🔸 Define error log file location (you can adjust the path if needed)
$logFile = __DIR__ . '/error_log.txt';

// 🔸 Helper function to log errors
function logError(string $message, string $filePath) {
    $timestamp = date('Y-m-d H:i:s');
    $entry = "[{$timestamp}] {$message}\n";
    file_put_contents($filePath, $entry, FILE_APPEND | LOCK_EX);
}

// ✅ Ensure session variables exist
if (!isset($_SESSION['name']) || !isset($_SESSION['companyName'])) {
    logError("Unauthorized access attempt on admin_main.php", $logFile);
    die("Unauthorized access. Please log in.");
}

 $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE companyName = :companyName");
    $stmt->execute(['companyName' => $companyName]);
    $staff = $stmt->fetchColumn();

 $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE  role = :volunteer AND companyName = :companyName");
    $stmt->execute(['companyName' => $companyName,
                    'volunteer' => $volunteer]);
    $vstaff = $stmt->fetchColumn();
    
 $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE status_month = :currentMonth AND companyName = :companyName");
    $stmt->execute(['currentMonth' => $currentMonth,
                    'companyName' => $companyName]);
    $present_count = $stmt->fetchColumn();


// Step 1: Get all user Date_Added values for this company
$stmt = $pdo->prepare("SELECT Date_Added FROM users WHERE companyName = :companyName");
$stmt->execute(['companyName' => $companyName]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Step 2: Count how many were added this month
$count = 0;
foreach ($rows as $row) {
    $dateAddedMonth = date('F', strtotime($row['Date_Added']));
    if ($dateAddedMonth === $currentMonth) {
        $count++;
    }
}





// 🟡 STEP 1: Function to count attendance by month
function countAttendanceByMonth(PDO $pdo, string $month, string $companyName, string $logFile): int {
    try {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM attendance 
            WHERE status_month = :month AND companyName = :company
        ");
        $stmt->execute(['month' => $month, 'company' => $companyName]);
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        logError("Count error for month {$month}: " . $e->getMessage(), $logFile);
        return 0;
    }
}

// 🟡 STEP 2: Define months and count attendance
$months = [
    'January','February','March','April','May','June',
    'July','August','September','October','November','December'
];

$monthCounts = [];
foreach ($months as $month) {
    $monthCounts[$month] = countAttendanceByMonth($pdo, $month, $companyName, $logFile);
}

// 🟡 STEP 3: Update adminbarchart table
$id = 1; // static row ID

try {
    $updateQuery = "
        UPDATE adminbarchart SET
            January = :January,
            February = :February,
            March = :March,
            April = :April,
            May = :May,
            June = :June,
            July = :July,
            August = :August,
            September = :September,
            October = :October,
            November = :November,
            December = :December
        WHERE id = :id
    ";

    $updateStmt = $pdo->prepare($updateQuery);
    $updateParams = array_merge($monthCounts, ['id' => $id]);
    $updateStmt->execute($updateParams);
} catch (PDOException $e) {
    logError("Update adminbarchart failed: " . $e->getMessage(), $logFile);
    die("An error occurred while updating the chart.");
}

// 🟡 STEP 4: Fetch updated chart data
try {
    $selectStmt = $pdo->prepare("SELECT * FROM adminbarchart WHERE id = :id");
    $selectStmt->execute(['id' => $id]);
    $row = $selectStmt->fetch();

    if (!$row) {
        logError("adminbarchart record with id {$id} not found.", $logFile);
        die("Error: adminbarchart record not found.");
    }
} catch (PDOException $e) {
    logError("Select adminbarchart failed: " . $e->getMessage(), $logFile);
    die("An error occurred while fetching chart data.");
}

// 🟡 STEP 5: Store total attendance counts
$Total_daysPresent = [];
foreach ($months as $month) {
    $Total_daysPresent[] = (int)$row[$month];
}

// ✅ Optional: Debug output
// echo "<pre>"; print_r($Total_daysPresent); echo "</pre>";
?>




            <div class="content">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
							<span class="dash-widget-bg1"><i class="fa fa-users" aria-hidden="true"></i></span>
							<div class="dash-widget-info text-right">
								<h3><?php if($staff > 1) {
									echo $staff;
								  ?></h3>
								<span class="widget-title1">NO of Staffs<i class="fa fa-check" aria-hidden="true"></i></span>
								<h3> <?php }else{ 
								echo $staff;	
									?></h3>
									
								<span class="widget-title1">NO of Staff<i class="fa fa-check" aria-hidden="true"></i></span>	
								<?php } ?>								
							</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg2"><i class="fa fa-user-o"></i></span>
                              <div class="dash-widget-info text-right">
                                <h3><?php if ($vstaff > 1) {
                                	echo $vstaff;
                                 ?></h3>
                                <span class="widget-title2">No of Volunteer staffs<i class="fa fa-check" aria-hidden="true"></i></span>
                            	<h3><?php
                            	}else{	
                            	echo $vstaff;	
	                            	 ?></h3>
	                            <span class="widget-title2">No of Volunteer staff<i class="fa fa-check" aria-hidden="true"></i></span>  
	                            	<?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg3"><i class="fa fa-user" aria-hidden="true"></i></span>
                             <div class="dash-widget-info text-right">
                                <h3><?php if ($count > 1) { 
                                echo $count; ?></h3>
                                <span class="widget-title3">No of staffs added this month<i class="fa fa-check" aria-hidden="true"></i></span>
                                <h3><?php
                            	}else{	
                            	echo $count;	
	                            	 ?></h3>
	                            <span class="widget-title3">No of staff added this month<i class="fa fa-check" aria-hidden="true"></i></span>  
	                            	<?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg4"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                            <div class="dash-widget-info text-right">
                                <h3><?php echo $present_count;?></h3>
                                <span class="widget-title4">Present <i class="fa fa-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                </div>


<!-- </div> -->

<style type="text/css">

:root {
	font-size: calc(16px + (24 - 16)*(100vw - 320px)/(1920 - 320));
}

.search-bar input,
.search-btn, 
.search-btn:before, 
.search-btn:after {
	transition: all 0.25s ease-out;
}
.search-bar input,
.search-btn {
	width: 3em;
	height: 3em;
}
.search-bar input:invalid:not(:focus),
.search-btn {
	cursor: pointer;
}
.search-bar,
.search-bar input:focus,
.search-bar input:valid  {
	width: 100%;
}
.search-bar input:focus,
.search-bar input:not(:focus) + .search-btn:focus {
	outline: transparent;
}
.search-bar {
	margin: auto;
	padding: 1.5em;
	justify-content: center;
	max-width: 30em;
}
.search-bar input {
	background: transparent;
	border-radius: 1.5em;
	box-shadow: 0 0 0 0.4em #171717 inset;
	padding: 0.75em;
	transform: translate(0.5em,0.5em) scale(0.5);
	transform-origin: 100% 0;
	-webkit-appearance: none;
	-moz-appearance: none;
	appearance: none;
}
.search-bar input::-webkit-search-decoration {
	-webkit-appearance: none;
}
.search-bar input:focus,
.search-bar input:valid {
	background: #fff;
	border-radius: 0.375em 0 0 0.375em;
	box-shadow: 0 0 0 0.1em #d9d9d9 inset;
	transform: scale(1);
}
.search-btn {
	background: #171717;
	border-radius: 0 0.75em 0.75em 0 / 0 1.5em 1.5em 0;
	padding: 0.75em;
	position: relative;
	transform: translate(0.25em,0.25em) rotate(45deg) scale(0.25,0.125);
	transform-origin: 0 50%;
}
.search-btn:before, 
.search-btn:after {
	content: "";
	display: block;
	opacity: 0;
	position: absolute;
}
.search-btn:before {
	border-radius: 50%;
	box-shadow: 0 0 0 0.2em #f1f1f1 inset;
	top: 0.75em;
	left: 0.75em;
	width: 1.2em;
	height: 1.2em;
}
.search-btn:after {
	background: #f1f1f1;
	border-radius: 0 0.25em 0.25em 0;
	top: 51%;
	left: 51%;
	width: 0.75em;
	height: 0.25em;
	transform: translate(0.2em,0) rotate(45deg);
	transform-origin: 0 50%;
}
.search-btn span {
	display: inline-block;
	overflow: hidden;
	width: 1px;
	height: 1px;
}

/* Active state */
.search-bar input:focus + .search-btn,
.search-bar input:valid + .search-btn {
	background: #2762f3;
	border-radius: 0 0.375em 0.375em 0;
	transform: scale(1);
}
.search-bar input:focus + .search-btn:before, 
.search-bar input:focus + .search-btn:after,
.search-bar input:valid + .search-btn:before, 
.search-bar input:valid + .search-btn:after {
	opacity: 1;
}
.search-bar input:focus + .search-btn:hover,
.search-bar input:valid + .search-btn:hover,
.search-bar input:valid:not(:focus) + .search-btn:focus {
	background: #0c48db;
}
.search-bar input:focus + .search-btn:active,
.search-bar input:valid + .search-btn:active {
	transform: translateY(1px);
}

/*@media screen and (prefers-color-scheme: dark) {
	body, input {
		color: #f1f1f1;
	}
	body {
		background: #171717;
	}
	.search-bar input {
		box-shadow: 0 0 0 0.4em #f1f1f1 inset;
	}
	.search-bar input:focus,
	.search-bar input:valid {
		background: #3d3d3d;
		box-shadow: 0 0 0 0.1em #3d3d3d inset;
	}
	.search-btn {
		background: #f1f1f1;
	}
}*/
.search-div{
	margin-top: 50px;
}
.search-div small{
	font-size: 18px;
	margin-left: 15px;
}


</style>
				<div class="row">
					<div class="col-12 col-md-6 col-lg-6 col-xl-6">
						<div class="card">
							<div class="card-body">
								<div class="chart-title">
									<h4>Active Staff Bar-Chart</h4>
									<!-- 15% Higher than Last Month -->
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
									<!-- <h4>Non - Active Staff Bar-line</h4> -->
									<div class="float-right">
										<ul class="chat-user-total">
											<li><i class="fa fa-circle current-users" aria-hidden="true"></i></li>
											<li><i class="fa fa-circle old-users" aria-hidden="true"></i> </li>
										</ul>
									</div>
								</div>	
								<!-- <canvas id="bargraph"></canvas> -->
								<form action="" method="post" class="search-bar">

								<small id="myDIV">Search For Staff Member</small>

								 <input type="search" name="search" placeholder="  search..." pattern=".*\.*" required>
									<button class="search-btn" name="submit" type="submit">
										<!-- <span>Search</span> -->
									</button>
								</form>
								
							<tbody id="output">
                                    <tr>
								<?php 
				if (isset($_POST['submit'])) {

		
				 $stmt = $pdo->prepare("SELECT * FROM users WHERE companyName = :companyName AND firstname  LIKE '%".$_POST['search']."%'");
                $stmt->execute(['companyName' => $companyName]);
				
					                         
		while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)){
					 $ID = ucwords($rows['ID']);
					 $fullname = ucwords($rows['firstname'] .' '. $rows['lastname']);
					 $department = $rows['department'];
					 $encoded_id = base64_encode($ID);

?>
                                <td><a href='report?user=<?php echo $encoded_id; ?>'><?php echo $fullname ?></a></td> 
                                <td> <span> --- </span></td>

                                <td> <span > <?php echo $department ?></span></td>
                                <td><?php echo "<br>";?></td>                 

    
                                    </tr>

                                </tbody> 
			                 <?php } } ?>       

					
								</div>
						</div>
					</div>
				</div>

				



				<div class="row">
					<div class="col-12 col-md-6 col-lg-8 col-xl-8">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title d-inline-block">Upcoming Birthdays</h4> <a href="birthday" class="btn btn-primary btn-primary float-right">View all</a>
							</div>

	
						<?php 


						$month = date('F'); // May

$companyName = $_SESSION['companyName'];

 $stmt = $pdo->prepare("SELECT * FROM users WHERE companyName = :companyName");
    $stmt->execute(['companyName' => $companyName]);


    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
	$birthdate = $row['birthday'];
	  $datetime = date('F', strtotime($birthdate));
	// 6/14/1995 this the right format 
	    if ($datetime == $month) {
	    	 $firstname = $row['firstname'] . ' ' . $row['lastname'];
	    	 $phoneNO = $row['phoneNO'];
	    	 $id = base64_encode($row['ID']);

 ?>	

							<div class="card-body p-0">
								<div class="table-responsive">
									<table class="table mb-0">
										<thead class="d-none">
									
										<tbody>
											<tr>
												<td style="min-width: 200px;">
													<a class="avatar" href=""><?php #echo substr($row['firstname'], 5) ?><img src="assets/img/user.jpg" alt="" class="w-40 rounded-circle"></a>
													<h2><a href="edit-profile?user=<?php echo $id ?>"><?php echo $firstname; ?> <span>Phone Number: <?php echo $phoneNO; ?></span></a></h2>
												</td>                 
												<td class="text-right">
													<h5 class="time-title p-0">Birthday Date</h5>
													<p><?php  echo date('F j', strtotime($birthdate));?></p>
												</td>
												
											</tr>
											
											
										</tbody>
									</table>
								</div>
							</div>


				<?php } } ?>   
			
						</div>
					</div>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                        <div class="card member-panel">
							<div class="card-header ">
								<h4 class="card-title mb-0">Attendance List</h4>
							</div>
                            <div class="card-body">
                            	  
                            	 <?php
                                   $limit = 6;
                                   $stmt = $pdo->prepare("SELECT * FROM attendance WHERE companyName = :companyName LIMIT " . $limit . " ");
                                $stmt->execute(['companyName' => $companyName]);

                                     while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                     	$fullname = $row['fullname'];
										$role = $row['role'];
                                      ?>
                                <ul class="contact-list">
                                    <li>
    
                                        <div class="contact-cont">


                                            <div class="float-left user-img m-r-10">
                                                <a href="" title=""><img src="assets/img/user.jpg" alt="" class="w-40 rounded-circle"><span class="status online"></span></a>
                                            </div>
                                        <div class="contact-info">
                                                <span class="contact-name text-ellipsis"><?php echo $fullname; ?></span>
                                                <span class="contact-date"><?php echo $role; ?></span> 
                                            </div>

   

                                        </div>


                                    </li>
                                    
                                </ul>
                                  <?php } ?>      

                            </div>
                            <div class="card-footer text-center bg-white">
                                <a href="attendance" class="text-muted">View staffs</a>
                            </div>
                        </div>
                    </div>
				</div>

            </div>

<script type="text/javascript">

<!-- 📊 Chart.js Visualization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    // Attendance Present Line Chart
    const lineData = {
        labels: labels,
        datasets: [{
            label: " Attendance HR(Present)",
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

    // Attendance Absent Bar Chart
    const barData = {
        labels: labels,
        datasets: [{
            label: " Attendance HR(Absent)",
            backgroundColor: "rgba(255, 99, 132, 0.5)",
            borderColor: "rgba(255, 99, 132, 1)",
            borderWidth: 1,
            data: <?php echo json_encode($Total_daysAbsent ?? []); ?>
        }]
    };

    const barCtx = document.getElementById('bargraph')?.getContext('2d');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: barData,
            options: {
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>











