<?php require_once("../resources/Config.php"); ?>
<?php #protectUrl($_SESSION['church'], 'church1'); 

// require_once('../config/db.php');
require_once('../models/Customer.php');
require_once('../models/User.php');

$user = new User();


?> 

 
<?php $page = 'work'; include(TEMPLATE_FRONT . DS . "admin_header.php") ?>
<style type="text/css">
    
      .box {
        width: 120px;
        height: 30px;
        border: 1px solid #999;
        font-size: 16px;
        color: #1c87c9;
        background-color: #eee;
        border-radius: 5px;
        box-shadow: 2px 2px #ccc;
      }

input{
  background-color: #eee;
  border: none;
  color: #1c87c9;
  /*padding: 13px 32px;*/
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
}
.content{
    text-align: center;
    margin-top: 50px;
}
.text{
    color: #fff;
    font-size: 18px;
    padding-bottom: 10px;   
}
</style>  


  <div class="main-wrapper">

        <div class="page-wrapper">
            <div class="content">

   <div class="text">Set Work Hour</div>  
<?php 
$starts = ['6:30:00', '7:00:00', '7:30:00', '8:00:00', '8:30:00', '9:00:00', '9:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00', '12:00:00'];
$closes = ['13:00:00', '13:30:00', '14:00:00', '14:30:00', '15:00:00', '15:30:00', '16:00:00', '16:30:00', '17:00:00', '17:30:00', '18:00:00', '18:30:00'];

if (isset($_POST['submit'])) {
    $start = $_POST['start'];
    $close = $_POST['close'];

$email = $_SESSION['email'];
$companyName = $_SESSION['companyName'];
 // $query = mysqli_query($connection, "UPDATE customer SET start='{$start}', close='{$close}' WHERE subcriber='{$companyName}' AND subcriber_email='{$email}'");
$query = $user->updateWorkHour($start,$close,$companyName,$email);
if (!$query) {
    die("Insertion failed: " . mysqli_error($connection));
}
  
}
 ?>            
<form action="" method="post">

  <select class="box" name="start">
    <?php  foreach ($starts as $start) { ?>
      <option><?php echo $start; ?></option>
    <?php } ?>  
    </select>

  <select class="box" name="close">
    <?php  foreach ($closes as $close) { ?>
      <option><?php echo $close; ?></option>
    <?php } ?>  
    </select>
  
  <input type="submit" name="submit" value="Submit">


</form>



            </div>


</div>
</div>
      


    <div class="sidebar-overlay" data-reff=""></div>

<!-- JavaScript/jQuery code for AJAX request -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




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



 