<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);    

    if(!isset($_SESSION['name'])){ redirect('../login.php'); }
//   if (is_admin($_SESSION['email'])) {
//           redirect('error-500');
//         // two users can not login in same broswer  

//     }
    

?>
<!DOCTYPE htmls>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    
    <title>Attendance Track</title>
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
<style type="text/css">
    .pager {
  padding-left: 0;
  margin: 20px 0;
  text-align: center;
  list-style: none;
}
.pager li {
  display: inline;
}
.pager li > a,
.pager li > span {
  display: inline-block;
  padding: 5px 14px;
  background-color: #fff;
  border: 1px solid #ddd;
  border-radius: 15px;
}
.pager li > a:hover,
.pager li > a:focus {
  text-decoration: none;
  background-color: #eee;
}
.pager .next > a,
.pager .next > span {
  float: right;
}
.pager .previous > a,
.pager .previous > span {
  float: left;
}
.pager .disabled > a,
.pager .disabled > a:hover,
.pager .disabled > a:focus,
.pager .disabled > span {
  color: #777;
  cursor: not-allowed;
  background-color: #fff;
}

.pager li .active_link{
    
background-color: #eee !important;   
    
}
</style>
<body>
    <div class="main-wrapper">


       <div class="header">
			<div class="header-left">
				<a href="index" class="logo">
					<?php
           $companylogo = "";
           if (isset($_SESSION['companyName'])) {
           $companylogo = $_SESSION['companyName'];          
             }
           echo '<img src="assets/logo/'.$companylogo.'.png" width="35" height="35" alt="logo">' ?> <span>Office Attendance </span>
				</a>
			</div>


            <a id="toggle_btn" href="javascript:void(0);"><i class="fa fa-bars"></i></a>
            <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fa fa-bars"></i></a>
            <ul class="nav user-menu float-right">
                  

            <li class="<?php if($page ==''){ echo 'active';}?>">
                <a href="QrcodeScanner"> <span>Qrcode Scanner</span><i class="fa fa-qrcode"></i></a>
            </li>
                <li class="nav-item dropdown has-arrow">
                    <a href="#" class="dropdown-toggle nav-link user-link" data-toggle="dropdown">
                        <span class="user-img">
							<img class="rounded-circle" src="assets/img/user.jpg" width="24" alt="Admin">
							<span class="status online"></span>
						</span>
						<span><?php echo $_SESSION['email'];?></span>
                </a>
					<div class="dropdown-menu">
            <a class="dropdown-item" href="profile?user=<?php echo base64_encode($_SESSION['ID']); ?>">My Profile</a>
            <a class="dropdown-item" href="change-password?user=<?php echo base64_encode($_SESSION['ID']); ?>">Change Password</a>
						<a class="dropdown-item" href="logout">Logout</a>
					</div>
                </li>
            </ul>
            <div class="dropdown mobile-user-menu float-right">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="QrcodeScanner"> <span>Qrcode Scanner</span><i class="fa fa-qrcode"></i></a>
                    <a class="dropdown-item" href="change-password?user=<?php echo base64_encode($_SESSION['ID']); ?>">Change Password</a>
                    <a class="dropdown-item" href="profile?user=<?php echo base64_encode($_SESSION['ID']); ?>">My Profile</a>
                    <a class="dropdown-item" href="logout">Logout</a>
                </div>
            </div>
        </div>

        <?php include(TEMPLATE_FRONT . DS . "admin_sidebar.php") ?>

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