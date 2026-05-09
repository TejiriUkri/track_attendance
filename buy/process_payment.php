<?php
// require_once('config/db.php');
require_once('lib/pdo_db.php');
require_once('models/Customer.php');
include('paystack_config.php');


// NEED TO VALIDATE OUR POST METHOD

$email = $_POST['email'];
$plan = $_POST['plan_type'];

$_SESSION['plan_type'] = $plan;
$subcriber_plan = "";
$customer = new Customer();


$getcust = $customer->Getcustomer($email);
  foreach ($getcust as $c){
    $subcriber_plan = $c->plan;
}

if($plan == 'monthly' ) {
  $amount = "2400"; 
$amount = $amount. '00';

}

if($plan == 'annually'){
$amount = "19500"; 
$amount = $amount. '00';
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
    "Authorization:  Bearer $paystack_secret_key",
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
//
  $data = json_decode($response);
  $plan_code = $data->data->plan_code; 
  $id = $data->data->id; 
  include_once("initializes.php");

}

?>