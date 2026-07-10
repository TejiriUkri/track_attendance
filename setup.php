<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


//if (!isset($_GET['trxref']) && !isset($_GET['trxacc']) && !isset($_GET['cid']) && !isset($_GET['amt']) && !isset($_GET['pln'])) {
//header("Location: error-500");
//
//}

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


//$result = "";
//$username = "";

// instantiate customer
$customer = new Customer();
$user = new User();


if (isset($_POST['submit'])) {
    $_SESSION['company'] = $_POST['companyName'];
}
if (isset($_POST['final'])) {
    
    // VALIDATE POST METHODS
    $companyName = $_SESSION['company'] ?? '';
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $email = filter_var($email, FILTER_VALIDATE_EMAIL);
      
    $plan = $_SESSION['plan_type'] ?? 'monthly';
    $_SESSION['email'] = $email;

    $customer = new Customer();
    $subcriber_plan = $plan;
    
    
    // Determine plan amount
    if($plan == 'monthly') {
        $amount = "240000"; // Paystack expects amount in kobo
        $interval = 'monthly';
    }else{
        $amount = "1950000"; 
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
    
    $tranx = base64_encode('Tranx'); 
    // Step 2: Initialize transaction
    $initialize_url = "https://api.paystack.co/transaction/initialize";
    $fields = [
        'email' => $email,
        'amount' => $amount,
        'plan' => $plan_code,
        'callback_url' => 'http://localhost/track_attendance/buy/message.php?tranx='.$tranx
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

    if (!$tranx['status']) {
        die("Transaction initialization failed: " . $tranx['message']);
    }

    $subcriber_id = null;
    $getcust = $customer->Getcustomer($email);
    if ($getcust) {
        foreach ($getcust as $c){
            $subcriber_id = $c->id; 
        }
    }
        
    $access_code = $tranx['data']['access_code'];
    $reference = $tranx['data']['reference']; 
    $token = bin2hex(random_bytes(50));
    
    if($customer->confirm_subscribers($companyName,$email) == 0) {
        

        $transactionData = [
            'id' => $subcriber_id,
            'subcriber' => $companyName, // Fixed undefined variable
            'subcriber_email' => $email,   // Fixed undefined variable
            'access_code' => $access_code,
            'reference' => $reference,
            'amount' => $amount,
            'plan' => $subcriber_plan
        ];    
//        
        // Formulate Clean HTML Body Email
        $mail_body = '<p>Please click on the following link to create admin password.</p>';
        $mail_body .= '<p><a href="http://localhost/track_attendance/create-password?token='.$token.'">Create Password Here</a></p>';
     
        
        require 'vendor/autoload.php';
        
        $localhostMail = new PHPMailer(true);
        
        try {
            if (empty($email)) {   
                echo "<p class='alert alert-danger'>Invalid email address!</p>";
                exit;
            } elseif ($user->users_count($email) == 0) {
                $Usersdata = [
                    'email' => $email,
                    'companyName' => $companyName
                ];
            } else {
                echo "<p class='alert alert-danger'>Admin Email Already Exists</p>";
                exit;     
            }

            // Create Token
            $user->create_password($email, $token);

            // Server settings
            $localhostMail->isSMTP();                                            
            $localhostMail->Host       = 'smtp.gmail.com';                        
            $localhostMail->SMTPAuth   = true;                                   
            $localhostMail->Username   = 'tonytechonology@gmail.com';            
            $localhostMail->Password   = 'rmydwyxeivrokote';                     
            $localhostMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            
            $localhostMail->Port       = 587;                          
            
            $localhostMail->SMTPOptions = array(
            'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

                  
            // Recipients
            $localhostMail->setFrom('tonytechonology@gmail.com', 'Attendance Track');
            $localhostMail->addAddress($email);     
            $localhostMail->addReplyTo("tonytechonology@gmail.com", "Attendance Track");

            // Content
            $localhostMail->isHTML(true);                                  
            $localhostMail->Subject = 'Create Admin Password';
            $localhostMail->Body    = $mail_body; // Using the clean layout body string
            $localhostMail->AltBody = 'Please click the link to create your password: http://localhost/track_attendance/create-password?token='.$token;

          
            if($localhostMail->send()) {
 
                // Ensure $transaction matches your instantiated class name if needed
//                $transaction->addtransaction($transactionData); 
                $_SESSION['alert'] = "<p class='alert alert-success'>Mail sent successfully! Setting up your Admin Profile...</p>";
                
                // Step 3: FINALLY redirect to Paystack out of the app
                header('Location: ' . $tranx['data']['authorization_url']);
                exit();
            }
        }catch (Exception $e) {
            $_SESSION['alert'] =  "<small class='bg bg-danger' style='color:white;'> Message could not be sent. Mailer Error: {$localhostMail->ErrorInfo}</small>";
            echo "<h3>".$_SESSION['alert']."/h3>";
//            header("Location: Mailent.php");
            exit();
        }
    } else {
        echo "<small class='bg bg-danger' style='color:white;'>Email Already Exist</small>";
    }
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

 