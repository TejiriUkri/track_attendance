<?php
require_once('config/db.php');
require_once('lib/pdo_db.php');
require_once('models/Customer.php');
include('paystack_config.php');


$customer = new Customer();

$email = $_POST['email'];
$amount = $_POST['plan_type']; // in kobo
$_SESSION['email'] = $email;
$plan_code = "PLN_xxxxxxxxxxxxx"; 

$count = $customer->customer_count($email);
if($count >= 1){
$getcust = $customer->Getcustomer($email);
  foreach ($getcust as $c){
    $subcriber_plan = $c->plan;
    $plan_code = $c->access_code;
}
    

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => json_encode([
    'email' => $email,
    'plan' => $plan_code,  
    'amount' => $amount,
    'callback_url' => 'http://localhost/Office-Attendance/landing-page/success.php'
  ]),
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer $paystack_secret_key",
    "Content-Type: application/json"
  ],
));

$response = curl_exec($curl);
$err = curl_error($curl);

if ($err) {
  die("Curl returned an error: " . $err);
}

$tranx = json_decode($response);
$plan_code = $tranx->data->access_code; 
$id = $tranx->data->id; 

if (!$tranx['status']){
  die("API Error: " . $tranx['message']);
}  
    
if($subcriber_plan == 'monthly'){    
$time = strtotime($time);
$currentTime = strtotime("now"); // Assuming you have a target date

// Calculate the timestamp for one month ahead from the current date
$oneMonthAhead = strtotime('+1 month', $time);
if($currentTime > $oneMonthAhead){
  // YOU HAVE EXCEEDED ONE YEAR SUBSCRIPTION.
$customer->subcription($plan_code,$subcriber_id);     
header('Location: ' . $tranx['data']['authorization_url']);
exit;
}else{
  //  THE CURRENT TIME HAS NOT REACHED EXPIRING DATE ->' . date("F j, Y", $oneMonthAhead);
$msg = base64_encode($subcriber_plan); 
header("Location: message.php?msg=".$msg);
       exit;
   
}
    

}elseif($subcriber_plan == 'annually'){

$time = strtotime($time);
$currentTime = strtotime("now"); // Assuming you have a target date

// Calculate the timestamp for one month ahead from the current date
$oneyearAhead = strtotime('+12 month', $time); 

    if($currentTime > $oneyearAhead) {
          
// YOU HAVE EXCEEDED ONE YEAR SUBSCRIPTION;
       // update access_code
      $customer->subcription($plan_code,$subcriber_id); 
      header("Location: ".$initialization_url);

      exit;

        }else{
  $msg = base64_encode($subcriber_plan); 
  header("Location: message.php?msg=".$msg);
      exit;    
          
           
          }
      } 

}else{


if($customer->confirm_subscribers($companyName,$email) == 0){


$customerData = [
'id' => $id,
'subcriber' => $companyName,
'subcriber_email' => $email,
'access_code' => $initialize_data->data->access_code,
'reference' => $initialize_data->data->reference,
'amount' => $amount,
'plan' => $plan,
'setup' => '1',
'start' => '8:00:00',
'close' => '17:00:00'
];



$customer->addCustomer($customerData);

}

}

// Redirect to Paystack payment page
header('Location: ' . $tranx['data']['authorization_url']);




