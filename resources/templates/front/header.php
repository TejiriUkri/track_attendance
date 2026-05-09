<?php 
    #if(!isset($_SESSION['name'])){redirect('../login.php'); }
    // if ($_SESSION['role'] == 'pastor'){redirect("./admin");}
    #if (is_pastor($_SESSION['email'])) {
     # redirect("./admin/index.php");
    #}
?>
<?php
   ini_set("error_reporting", 1);
   header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
   header("Cache-Control: pre-check=0, post-check=0", false);
   header("Pragma: no-cache");

   if ( $_GET["rel"]!="page") {
?>
<!DOCTYPE htmls>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    
    <title>Attendance Track Qrcode Generator</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script> -->

    <script src='assets/ass/jquery-3.0.0.js' type='text/javascript'></script>
    <link href="assets/ass/cropper.css" rel="stylesheet"/>
    
    <script src="assets/ass/cropper.js"></script>


    <!--[if lt IE 9]>
        <script src="assets/js/html5shiv.min.js"></script>
        <script src="assets/js/respond.min.js"></script>
    <![endif]-->
</head>


                <?php #include(TEMPLATE_FRONT . DS . "sidebar.php") ?>

 

  <div class="content" id="load">
<?php }?>
<?php 
Todaysbirthday(); 

?>

<script type="text/javascript">

function notif(view){
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        document.getElementById("count").innerHTML = this.responseText;
      }
    };
    xmlhttp.open("GET", "fetch_notif.php?q=" + view, true);
    xmlhttp.send();
  

  }
</script>