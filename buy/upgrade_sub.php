<?php
// require_once('config/db.php');
require_once('lib/pdo_db.php');
require_once('models/Customer.php');
include('paystack_config.php');

$email = $_GET['mx'];
$plan = $_SESSION['plan_type'];



$customer = new Customer();
$subcriber_plan = "";


// Determine plan amount
if($plan == 'monthly') {
    $amount = 2400; // Paystack expects amount in kobo (₦8,000 * 100)
    $amount = $amount. '00';

    $interval = 'monthly';
} 
if($plan == 'annually') {
    $amount = 19500; // ₦96,000 * 100
    $amount = $amount. '00';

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
    'callback_url' => 'https://attendanthr.net.ng/buy/message.php' // Change this to your callback URL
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
    $subcriber_plan = $c->plan;
    $subcriber = $c->subcriber;
    $time = $c->updated_at;    
}

if (!$tranx['status']) {
    die("Transaction initialization failed: " . $tranx['message']);
}
$access_code = $tranx['data']['access_code'];
$reference = $tranx['data']['reference'];    


// Step 3: Redirect to Paystack payment page
header('Location: ' . $tranx['data']['authorization_url']);
exit();
?>
