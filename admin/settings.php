
<?php require_once("../resources/Config.php"); ?>

<?php $page = 'settings'; include(TEMPLATE_FRONT . DS . "admin_header.php") ?>
    <div class="main-wrapper">

        <div class="page-wrapper">
            <div class="content">

<?php  

$todir = 'assets/logo/';


if (isset($_POST['Submit'])) {
    
 
$logo = $_FILES['file']['name'];
$newFileName = $_SESSION['companyName'] . '.' . pathinfo($logo, PATHINFO_EXTENSION);
$tempname = $_FILES['file']['tmp_name'];
move_uploaded_file($tempname, $todir . $newFileName);
$_SESSION['logo'] = $newFileName;
header("Location: settings");

}

if (isset($_POST['delete'])) {
       $path = "assets/logo/".$companylogo.".png";
        unlink($path);
        header("Location: settings");
}
?>


<form action="" method="post" enctype="multipart/form-data">

 <div class="form-group row">
    <label class="col-lg-4 col-form-label" style="color: #fff;">Add Company Logo:</label>
    <div class="col-lg-9">
        <input type="file" name="file" class="form-control" >
         <small id="emailHelp" style="color: orange;" class="form-text "><span>Note: </span> company Logo should be in png format.</small>
    </div>


      <div class="text-right">
         <button type="submit" name="Submit" class="btn btn-primary">UPLOAD</button>
      </div>
</div>

 <div class="form-group row">
    <button type="submit" name="delete" class="btn btn-danger" >Delete Logo</button>
 </div>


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