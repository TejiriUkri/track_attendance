<?php 
require_once("../resources/Config.php");

// require_once('../config/db.php');
require_once('../models/Customer.php');
require_once('../models/User.php');

$user = new User;
$customer = new Customer;
// Fetch the user's current plan level from the database
$db = new Database();
$pdo = $db->getConnection();

$stmt = $pdo->prepare("SELECT sub_plan FROM customer WHERE subcriber_email = ?");
$stmt->execute([$_SESSION['email']]);
$user = $stmt->fetch();
$current_plan = $user ? $user['sub_plan'] : 'basic'; // 'free', 'basic', or 'premium'


if(isset($_SESSION['companyName'])){

?>
  
<!DOCTYPE html>
<html>
<head>
      <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    
    <title>Attendance Track Scanner</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>
<body>

<div style="margin-left: 20%; margin-top:7%; width: 50%;">

<script src="Qr.js"></script>
<style>
  .result{
    background-color: green;
    color:#fff;
    padding:20px;
  }
  .row{
    display:flex;
  }

 .scan-mobile{
  width: 600px;
 } 

@media screen and (max-width: 768px) {
.scan-mobile{
width: 350px;
height: 400px;
}
}
@media screen and (min-width: 769px) and (max-width: 1024px) {
    /* CSS for tablet screens */
}
@media screen and (min-width: 1025px) {
    /* CSS for desktop screens */
}
</style>

<div class="col" >

   <form action="">
  <!-- display welcome message -->
       <h2> <span id="txtHint"></span></h2>
     <input type="text" name="start" class="input" id="result" onkeyup="showHint(this.value)" placeholder="result here" readonly="" / hidden></form>
  </div>
    
    
    
<div style="color: #fff;"> <?php 
  
// ASSUMING WE PARSE DATA WITH URL USUNG $_GET['gt'] Method

// $customer = new Customer();

$company = $_SESSION['companyName']; 
$Adminemail = $_SESSION['email'];
$users = $customer->Getcustomer($Adminemail);

  if (!$users) {
      header("Location: QrcodeScanner");
  }

  foreach ($users as $row) {
  $gt = $row['subcriber'];
  $time = $row['updated_at'];
  $plan = base64_encode($row['plan']);
  }


  $time = strtotime($time);
$currentTime = strtotime("now"); // Assuming you have a target date

// Calculate the timestamp for one month ahead from the current date
$oneMonthAhead = strtotime('+1 month', $time);
$oneyearAhead = strtotime('+12 month', $time); 

if($currentTime > $oneMonthAhead &&  base64_decode($plan) == 'monthly'){
  // CURRENT TIME IS GREATER THAN EXPIRING DATE ||  THE CURRENT TIME HAS REACHED EXPIRING DATE || YOU HAVE EXCEEDED ONE YEAR SUBSCRIPTION.  
    header("Location: ../status_sub?pid=".$plan);
      exit;
}elseif($currentTime > $oneyearAhead && base64_decode($plan) == 'annually') {
    header("Location: ../status_sub?pid=".$plan);
          exit;

}
echo  $gt .' : ';
?></div>
    
    
<!-- <div style="float: right; margin-top: -25px; padding-right: 80px;"><a href="logout">Logout</a></div> -->
<p id="facial-recognition-nav"><a style="float: right; margin-top: -25px; padding-right: 80px; color: #fff;" href="face/index.php">Facial Recognition</a></p>

<div class="row">
  <div class="col">
    <div class="scan-mobile" id="reader"></div>
  </div><audio id="myAudio1">
  <source src="success.mp3" type="audio/ogg">
</audio>
<audio id="myAudio2">
  <source src="failes.mp3" type="audio/ogg">
</audio>
<script>
var x = document.getElementById("myAudio1");
var x2 = document.getElementById("myAudio2");      
function showHint(str) {
  if (str.length == 0) {
    document.getElementById("txtHint").innerHTML = "";
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        document.getElementById("txtHint").innerHTML = this.responseText;
      }
    };
    xmlhttp.open("GET", "update_status.php?q=" + str, true);
    xmlhttp.send();
  }
}

function playAudio() { 
  x.play(); 
} 


  </script>

</div>
<script type="text/javascript">
// Pass the plan string cleanly from PHP to JavaScript
const currentPlan = "<?php echo $current_plan; ?>";

document.getElementById('facial-recognition-nav').addEventListener('click', function(e) {
    if (currentPlan !== 'premium') {
        e.preventDefault(); // Stop navigation/toggle
        
        alert("🔒 Premium Feature: Please upgrade from your " + currentPlan.toUpperCase() + " plan to Premium to use Facial Recognition!");
        Optional: window.location.href = 'upgrade.php';
    }
});

function onScanSuccess(qrCodeMessage) {
    document.getElementById("result").value = qrCodeMessage;
    showHint(qrCodeMessage);
playAudio();

}
function onScanError(errorMessage) {
  //handle scan error
}
var html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", { fps: 10, qrbox: 400 });
html5QrcodeScanner.render(onScanSuccess, onScanError);

</script>  

</div>



<!-- $_GET['gt']-->
<?php }elseif(!isset($_SESSION['companyName'])){ ?>
<?php header("Location: error-404"); } ?>

</body>
</html>
