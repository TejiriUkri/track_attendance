<?php require_once("../resources/Config.php"); ?>
<?php #protectUrl($_SESSION['church'], 'church1'); ?> 

 
<?php $page = 'attendance'; include(TEMPLATE_FRONT . DS . "admin_header.php") ?>


    <div class="main-wrapper">

        <div class="page-wrapper">
            <div class="content">

             

<form action="" method="post">
<div class="table-responsive">  

  
                   
    <div class="col-xs-4">
                    

                    
                    
    </div>
        <?php 

// $church = $_SESSION['church'];

$date = date('F j, Y', strtotime('sunday last week'));
$monday = date('F j, Y', strtotime('monday this week'));
$tuesday = date('F j, Y', strtotime('tuesday this week'));

$query_user = base64_decode($_GET['user']);
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE ID = :ID ");
    $stmt->execute(['ID' => $query_user]);
    $row = $stmt->fetchColumn();
    
if(!empty($row['fullname'])) {
   $name = $row['fullname'];
}else{
   $name = ""; 
}
if(!empty($row['department'])) {
$Department = $row['department'];    
}else{
$Department = "";    
}


$user   = base64_decode($_GET['user']);
$sunday = "Sunday";
$saturday = 'Saturday';


$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE status_day != :status_sun AND status_day != :status_sat  AND userid != :userid ");
    $stmt->execute(['status_sun' => $sunday,
                    'status_sat' => $saturday,
                    'userid' => $user
    ]);
    $Scount = $stmt->fetchColumn();
        
$year = date('Y'); // Change this to the desired year
$date = date('Y-m-d');

$startDate = new DateTime("$year-01-01"); // Create a DateTime object for January 1st of the year
$endDate = new DateTime("$date"); // Create a DateTime object for December 31st of the year
$interval = new DateInterval('P1D'); // Create a DateInterval object representing one day
$period = new DatePeriod($startDate, $interval, $endDate); // Create a DatePeriod object representing all days in the year

$weekdays = 0;

foreach ($period as $date) {
  
  $dayOfWeek = $date->format('w'); // Get the day of the week (0: Sunday, 6: Saturday)
 
  if ($dayOfWeek != 0 && $dayOfWeek != 6) { // If it's a Sunday
    $weekdays++; // Increment the counter
  }
}


        ?>

      
        <!-- date('l', strtotime('sunday last week')); -->


        <div style="text-align: center; color: white; font-size: 24px"><span><?php echo ucwords($name) ?></span></div>
                    <table class="table table-border table-striped custom-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Department</th>
                                        <th></th>
                                        <th>No Of Days Absent</th>
                                        <th></th> 
                                        <th>Date</th>
                                        <!-- <th>Cell Leader's Name</th> -->
                                        <!-- <th class="text-right">Action</th> -->
                                    </tr>
                                </thead>


                                 <tbody>
                                    <tr>
            
                                <td><?php echo ucwords($Department); ?></td>
                                
                                    <td><a href='?'></a></td>
                                    <td> <span> <?php echo $Scount ?></span><span style="font-size: 10px"> Out of </span><?php echo $weekdays . '<span style="font-size: 13px"> Working Days This Year </span>' ?></td>     
                                    <td> </td>  

                                    <td><a href="list?user=<?php echo base64_encode($user); ?>&service=<?php echo base64_encode('Sunday Service'); ?>"><?php echo date('Y');  ?></a></td>                         
                                               
                                    </tr>


                                </tbody> 

                            </table>




                        </div>

                        </form>



            </div>



      


    <div class="sidebar-overlay" data-reff=""></div>
    <script type="text/javascript">
$(document).ready(function(){

jQuery('#export-to-excel').bind('click', function(){

var target = $(this).attr('id');
// alert(target);
switch(target){
    case  'export-to-excel' :
    $('#hidden-type').val(target);
    $('#export-form').submit();
    break;
}

});
    });

</script>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- <script src="assets/js/jquery.dataTables.min.js"></script> -->
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>

</html>



 