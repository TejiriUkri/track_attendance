<?php require_once("../../resources/Config.php"); ?>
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
$date = date('F j, Y', strtotime('sunday last week'));

$wdate = date('F j, Y', strtotime('wednesday this week'));


$query = mysqli_query($connection, "SELECT * FROM schedule");
$row = fetch_array($query);
$spec_service = ucwords($row['service_name']);
$day = ucwords($row['service_date']);

$day = date('l', strtotime($day));

$sdate = date('F j, Y', strtotime($day));

        $dept = base64_decode($_GET['dept']);
        $service = base64_decode($_GET['service']);

   if ($service == 'Sunday Service') {
        if ($dept == 'Choir'){
        $result = mysqli_query($connection, "SELECT * FROM present WHERE role = '{$dept}' AND status_day = 'Sunday' AND status_date = '{$date}' ");  
        echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>';
        echo '<a href="export-sunday-choir-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';

        }
        if($dept == 'Media'){
        $result = mysqli_query($connection, "SELECT * FROM present WHERE role = '{$dept}' AND status_day = 'Sunday' AND status_date = '{$date}' ");  
        echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>';   
        echo '<a href="export-sunday-media-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';

        }   
        if($dept == 'Usher'){
        $result = mysqli_query($connection, "SELECT * FROM present WHERE role = '{$dept}' AND status_day = 'Sunday' AND status_date = '{$date}' ");  
        echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>';
        echo '<a href="export-sunday-usher-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';

            
        }   

    }elseif($service == 'Mid-Week Service') {

        if ($dept == 'Choir'){
        $result = mysqli_query($connection, "SELECT * FROM present WHERE role = '{$dept}' AND status_day = 'Wednesday' AND status_date = '{$wdate}' ");  
        echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>';
        echo '<a href="export-midweek-choir-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';

        }
        if($dept == 'Media'){
        $result = mysqli_query($connection, "SELECT * FROM present WHERE role = '{$dept}' AND status_day = 'Wednesday' AND status_date = '{$wdate}' ");  
        echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>'; 
        echo '<a href="export-midweek-media-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';  
  
        }   
        if($dept == 'Usher'){
        $result = mysqli_query($connection, "SELECT * FROM present WHERE role = '{$dept}' AND status_day = 'Wednesday' AND status_date = '{$wdate}' ");  
        echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>';
         echo '<a href="export-midweek-usher-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';

            
        }   


    }elseif ($service == $spec_service) {
    if ($dept == 'Choir'){
    $result = mysqli_query($connection, "SELECT * FROM absent WHERE role = '{$dept}' AND status_date = '{$sdate}' AND program = '{$service}' ");    echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.'</span></div>';
            echo '<a href="export-spec-choir-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';

    }
    if($dept == 'Media'){
    $result = mysqli_query($connection, "SELECT * FROM absent WHERE role = '{$dept}' AND status_date = '{$sdate}' AND program = '{$service}' "); 
    echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>';
            echo '<a href="export-spec-media-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';
     
    }   
    if($dept == 'Usher'){   
    $result = mysqli_query($connection, "SELECT * FROM absent WHERE role = '{$dept}' AND status_date = '{$sdate}' AND program = '{$service}'  ");echo '<div style="text-align: center; color: white; font-size: 24px"><span> '.$dept.' </span></div>';
        echo '<a href="export-spec-usher-report-xpresent" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>';

            
        }   
    }






        ?>
                    <table class="table table-border table-striped custom-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th></th>
                                        <th></th>
                                        <th></th> 
                                        <th>Date</th>
                                    </tr>
                                </thead>

        <?php while ($rows = fetch_array($result)) { ?>
            
                                 <tbody>
                                    <tr>
            
                                <td><?php echo ucwords($rows['username']) ?></td>
                                
                                    <td><a href=''></a></td>
                                    <td></td>     
                                    <td> </td>  

                                    <td><?php echo $rows['status_date'];  ?></a></td>                         
                                               
                                    </tr>
                                
                                </tbody> 
        <?php } ?>
                        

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



 