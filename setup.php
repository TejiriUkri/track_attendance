<?php 

if (!isset($_GET['trxref']) && !isset($_GET['trxacc']) && !isset($_GET['cid']) && !isset($_GET['amt']) && !isset($_GET['pln'])) {
header("Location: error-500");

}

if (isset($_GET['trxref']) && isset($_GET['trxacc']) && isset($_GET['cid']) && isset($_GET['amt']) && isset($_GET['pln'])) {

$reference = base64_decode($_GET['trxref']);
$access_code = base64_decode($_GET['trxacc']);
$id = base64_decode($_GET['cid']);
$amt = base64_decode($_GET['amt']);
$pln = base64_decode($_GET['pln']);

}


?>


<!DOCTYPE html>
<html>
<head>
      <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">    
    <title>Setup Attendance Track</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">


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
    <?php if(isset($_SESSION['alert'])){ echo $_SESSION['alert']; }?>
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
require_once("config/db.php");
require_once('models/Customer.php');
require_once('models/User.php');
include('paystack_config.php');
            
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
  

$plan = $_SESSION['plan_type'];

$_SESSION['email'] = $email;

$customer = new Customer();
$subcriber_plan = "";


// Determine plan amount
if($plan == 'monthly') {
      $amount = "2400"; 
$amount = $amount. '00'; // Paystack expects amount in kobo (₦8,000 * 100)
    $interval = 'monthly';
} 
if($plan == 'annually') {
    $amount = "19500"; 
$amount = $amount. '00'; // ₦96,000 * 100
    $interval = 'annually';
} 

// Step 1: Create plan on Paystack
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.paystack.co/plan",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => http_build_query([
      "name" => ucfirst($plan) . " Member",
      "interval" => $interval,
      "amount" => $amount
  ]),
  CURLOPT_HTTPHEADER => array(
    "Authorization: Bearer $paystack_secret_key",
    "Cache-Control: no-cache"
  ),
));

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    die("cURL Error: $err");
}

$data = json_decode($response, true);

if (!isset($data['data']['plan_code'])) {
    die("Error creating plan: " . $data['message']);
}

$plan_code = $data['data']['plan_code'];


// Step 2: Initialize transaction for redirection
$initialize_url = "https://api.paystack.co/transaction/initialize";

$fields = [
    'email' => $email,
    'amount' => $amount,
    'plan' => $plan_code,
    'callback_url' => 'https://attendanthr.net.ng/buy/success.php' // Change this to your callback URL
];

$fields_string = http_build_query($fields);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $initialize_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer $paystack_secret_key",
    "Cache-Control: no-cache"
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    die("Transaction Init Error: $err");
}

$tranx = json_decode($result, true);

$getcust = $customer->Getcustomer($email);
  foreach ($getcust as $c){
    $subcriber_id = $c->id; 
}
    
    

if (!$tranx['status']) {
    die("Transaction initialization failed: " . $tranx['message']);
}
$access_code = $tranx['data']['access_code'];
$reference = $tranx['data']['reference']; 
$Cusid = $tranx['data']['id']; 
$currentTimeStamp = date('Y-m-d h:i:s a', time());
    

$token = bin2hex(random_bytes(50));

if($customer->confirm_subscribers($companyName,$email) == 0) {
$customerData = [
'id' => $id,
'subcriber' => $companyName,
'subcriber_email' => $email,
'access_code' => $access_code,
'reference' => $reference,
'amount' => $amt,
'plan' => $pln,
'setup' => '1',
'start' => '8:00:00',
'close' => '17:00:00'
];


$subject = ""; 
$subject .= '<p>Please click on the following link to create admin password.</p>';
 $subject .= '<p><a href="https://attendanthr.net.ng/create-password?token='.$token.'" </p>';
 $subject .= wordwrap($subject,70);

require 'vendor/autoload.php';
// //Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);
try {
if (!$email || empty($email)) {   
  echo "<p class='alert alert-danger alert-dismissible' style='width: 50%; font-size:14px;'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a><small> Invalid email address enter a valid email address!</small></p>";
  exit;
  }elseif($user->users_count($email) == 0){
     $Usersdata = [
        'email' => $email,
        'companyName' => $companyName
     ];

    // $user->addUser($Usersdata);
  }else{
    echo "<p class='alert alert-danger alert-dismissible' style='width: 50%; font-size:14px;'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a><small>Admin Email Already Exist</small></p>";
    exit;     
  }

  // Create Token
$user->create_password($email, $token);
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'mail.attendanthr.net.ng';                       //Set the SMTP server to send through
    $mail->SMTPAuth   =  true;                                   //Enable SMTP authentication
    $mail->Username   = 'admin@attendanthr.net.ng';            //SMTP username
    $mail->Password   = 'vTvrXF#r4*zX';                     //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    //Recipients
    $mail->setFrom('admin@attendanthr.net.ng', 'Attendance Track');
    $mail->addAddress($email, $username);     //Add a recipient
    $mail->addReplyTo("admin@attendanthr.net.ng", "Attendance Track");

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Create Admin Password';
    $mail->Body    = $subject;
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
    $mail->SMTPDebug = 0; // or 3 for more detail
    $mail->Debugoutput = 'html';


    if($mail->send()) {
      // Add Customer To DB
$customer->addCustomer($customerData);    
    $_SESSION['alert'] = "<p class='alert alert-success alert-dismissible' style='width: 50%; font-size:14px;'> <a href='' class='close' data-dismiss='alert' aria-label='close'>&times;</a><small>Mail sent successfully! Create your Admin Profile</small></p>";
        header("Location: Mailent.php");
    }
}catch (Exception $e) {
    $_SESSION['alert'] =  "<small class='bg bg-danger' style='color:white; font-size:14px;'> Message could not be sent. Mailer Error: {$mail->ErrorInfo}</small>";
    header("Location: Mailent.php");

  }

}else{
echo "<small class='bg bg-danger' style='color:white; font-size:14px;'>Email Already Exist</small>";
}    
     
// Step 3: Redirect to Paystack payment page
header('Location: ' . $tranx['data']['authorization_url']);
exit();

}
           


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

 