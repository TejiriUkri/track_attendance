<?php 

if (!isset($_GET['id']) && !isset($_GET['plan'])) {
header("Location: error-500");

}

// if (isset($_GET['trxref']) && isset($_GET['trxacc']) && isset($_GET['cid']) && isset($_GET['amt']) && isset($_GET['pln'])) {

// $reference = base64_decode($_GET['trxref']);
// $access_code = base64_decode($_GET['trxacc']);
// $id = base64_decode($_GET['cid']);
// $amt = base64_decode($_GET['amt']);
// $pln = base64_decode($_GET['pln']);

// }


?>


<!DOCTYPE html>
<html>
<head>
      <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">    
    <title>Setup Attendance Track</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css">


<script>
function disableSubmit() {
document.getElementById("submit").disabled = true;
}
function activateButton(element) {

      if(element.checked) {
        document.getElementById("submit").disabled = false;
       }
       else  {
        document.getElementById("submit").disabled = true;
      }
}

</script>

</head>
<body>

    <div class="main-wrapper">

        <div class="page-wrapper">
            <div class="content">

            
<form action="" method="post">
 <?php if (!isset($_POST['submit'])) { ?>
   
  <div class="form-group" style="margin-right:50%;">
    <label for="exampleInputEmail1" style="color: #fff">Company Name</label>
    <input type="text" class="form-control" id="exampleInputEmail1" name="companyName" placeholder="Enter Company Name" required>
    <small id="emailHelp" style="color: orange;" class="form-text "><span>Please note: </span> Company name should be labeled in accordance with its official registered name.</small>

  </div>
<button type="submit" name="submit" class="btn btn-primary">Next</button>
<?php } ?>

<?php if (isset($_POST['submit'])) { ?>
   <div class="form-group" style="margin-right:50%;">
    <label for="exampleInputEmail1" style="color: #fff">Company Email</label>
    <input type="email" class="form-control" id="exampleInputEmail1" name="email" placeholder="Enter system admin email..." required>
    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
  </div>


  <body onload="disableSubmit()">
 <input type="checkbox" name="terms" id="terms" onchange="activateButton(this)">  <small style="font-size: 13px; color: #fff;">I Agree to Terms & Conditions</small>
<br><br>
  <button type="submit" name="final" class="btn btn-primary" id="submit">Setup</button>

</body>


<?php } ?>
</form>

            </div>



      <?php     

// require_once('config/db.php');
require_once('lib/pdo_db.php');
require_once('models/Customer.php');
require_once('models/Transaction.php');
require_once('models/User.php');

      
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$result = "";
$username = "";

// instantiate customer
$customer = new Customer();
$user = new User();


if (isset($_POST['submit'])) {
    $_SESSION['company'] = $_POST['companyName'];
}
if (isset($_POST['final'])) {
 

 // VALIDATE POST METHODS

$companyName = $_SESSION['company'];
$email = $_POST['email'];



$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$email = filter_var($email, FILTER_VALIDATE_EMAIL);
  

$amount =  base64_decode($_GET['id']); 
$plan =  base64_decode($_GET['plan']);
$amount = $amount*789; 
$amount = $amount.'00';






$subject = ""; 
$token = bin2hex(random_bytes(50));


$subject .= '<p>Please click on the following link to create admin password.</p>';
 $subject .= '<p><a href="http://localhost/Office-Attendance/public/create-password?token='.$token.'" </p>';
 $subject .= wordwrap($subject,70);


require 'vendor/autoload.php';

// //Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);
// $mail = new PHPMailer\PHPMailer\PHPMailer();

try {


if (!$email || empty($email)) {   
  echo "<p class='alert alert-danger alert-dismissible' style='width: 50%; font-size:14px;'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a><small> Invalid email address enter a valid email address!</small></p>";
  exit;
  }else{


  if ($user->users_count($email) == 0){
     $Usersdata = [
        'email' => $email,
        'companyName' => $companyName
     ];

    $user->addUser($Usersdata);
  }else{
    echo "<p class='alert alert-danger alert-dismissible' style='width: 50%; font-size:14px;'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a><small>Admin Email Already Exist</small></p>"; 
    exit;     
  }

  }


  // Add Customer To DB


  // Create Token

$user->create_password($email, $token);

    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                       //Set the SMTP server to send through
    $mail->SMTPAuth   =  true;                                   //Enable SMTP authentication
    $mail->Username   = 'tonytechonology@gmail.com';            //SMTP username
    $mail->Password   = 'frdghoziwmnwolvx';                     //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('tonytechonology@gmail.com', 'Attendance Track');
    $mail->addAddress($email, $username);     //Add a recipient
    $mail->addReplyTo("tonytechonology@gmail.com", "Attendance Track");

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Create Admin Password';
    $mail->Body    = $subject;
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
    $mail->SMTPDebug = 0;

    if($mail->send()) {
    echo "<p class='alert alert-success alert-dismissible' style='width: 50%; font-size:14px;'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a><small>Mail sent successfully! Create your Admin Profile</small></p>"; 
    }
}catch (Exception $e) {
    echo "<small class='bg bg-danger' style='color:white; font-size:14px;'> Message could not be sent. Mailer Error: {$mail->ErrorInfo}</small>";
 
  }


$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.paystack.co/plan",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => $request = [
    "name" => $plan . " member",
    "interval" => $plan,
    "amount" => $amount
  ],
  CURLOPT_HTTPHEADER => array(
    "Authorization: Bearer sk_test_afa3bb19a39006d28b55bfb1453568eb90478779",
    "Cache-Control: no-cache"
  ),
)
);

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  echo "cURL Error #:" . $err;
} else {
  // echo $response;

  $data = json_decode($response);
  $plan_code = $data->data->plan_code; 
  $id = $data->data->id; 
  include_once("initializes.php");


}




              

}

// }              


// }


      ?>

 
    <div class="sidebar-overlay" data-reff=""></div>

<!-- JavaScript/jQuery code for AJAX request -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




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

 