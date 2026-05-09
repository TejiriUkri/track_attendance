<?php require_once("../resources/Config.php"); ?>
<?php #protectUrl($_SESSION['church'], 'church1'); ?> 

 
<?php $page = 'chapel'; include(TEMPLATE_FRONT . DS . "chapel_header.php") ?>

<style type="text/css">
 
 

</style>
    <div class="main-wrapper">

        <div class="page-wrapper">
            <div class="content">

 <a href="export-chapel" id="export-to-excel" class="btn btn-primary btn-rounded"><i class="fa fa-upload"></i> Export Database</a>                    
            

<form action="" method="post">
<div class="table-responsive">  

  
                   
    <div class="col-xs-4">
                    

                    
                    
    </div>
<?php $date = date('F j, Y', strtotime('sunday last week')); ?>
<div style="text-align: center; color: white; font-size: 24px"><span><?php echo 'Chapel  Attendance'?></span></div>
                    <table class="table table-border table-striped custom-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Full Name</th> 
                                        <th></th>
                                        <th>Department</th>
                                        <th></th>
                                        <th>Time Clock In</th> 
                                        <th></th>
                                        <th>Day</th>
                                        <th></th>
                                        <th>Date</th>

                                    </tr>
                                </thead>

    <input type="text" name="searchKeyword" placeholder="Enter your search keyword" id="search">
    <div class="tilting"></div>
                                 <tbody id="output">
                                    <tr>


<!-- HTML form for the search bar -->


<?php $result = mysqli_query($connection, "SELECT * FROM chapel"); 
$rows = mysqli_num_rows($result);
if ($rows <= 0) {
$limit = pagination(1);  
}else{
$limit = pagination($rows);  
}

$result = mysqli_query($connection, "SELECT * FROM chapel LIMIT " . $limit . " "); 

while ($row = mysqli_fetch_array($result)) {   
$fullname = ucwords($row['fullname']);
$department= ucwords($row['department']);
$time_clock_in = $row['time_clock_in'];
$status_day = $row['status_day'];
$status_date = $row['status_date'];
?>
   
                                <td><a href='present-lists?dept=<?php echo base64_encode($department); ?>&service=<?php echo base64_encode('Sunday Service'); ?>'><?php echo $fullname ?></a></td>
                                
                                    <td><a href='?'></a></td>
                                         <!-- style="margin-left: 28px;" -->
                                 <td> <span > <?php echo $department ?></span></td>

                                    <td></td>                            
                                    <td><span > <?php echo $time_clock_in ?></span></td>                            
                                    <td></td>                                                       
                                    <td><span > <?php echo $status_day ?></span></td>                            
                                    <td></td>                            


                                <td><?php echo $status_date ?></td>
                      
                                    </tr>
                 <?php } ?>       

                             
                                
                                </tbody> 

                            </table>




                        </div>

                        </form>

            <?php if(isset($_SESSION['page'])){echo $_SESSION['page'];} ?>
               

            </div>



      


    <div class="sidebar-overlay" data-reff=""></div>

<!-- JavaScript/jQuery code for AJAX request -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>


  $(document).ready(function(){
    $("#search").keypress(function(){
        var search = $("#search").val();
      $.ajax({
        type:'POST',
        url:'search_chapel.php',
        data:{
          name:$("#search").val(),

        },
        success:function(data){
          $("#output").html(data);
          $(".tilting").html('<a href="export_chapel?data='+ encodeURIComponent(search) +'" class="btn btn-primary"><i class="fa fa-upload"></i> Export Searched Query</a>');
          // $(".tilting").html("http://localhost/Office-Attendance/public/admin/export" + data);


        }
      });
    });
  });

</script>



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



 