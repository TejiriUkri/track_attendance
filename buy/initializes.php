<?php
  $url = "https://api.paystack.co/transaction/initialize";


  $fields = [
    'email' => $email,
    'amount' => $amount,
    'plan' => $plan_code,
    'callback_url' => 'https://attendanthr.net.ng/buy/message.php'
  ];

  $fields_string = http_build_query($fields);

  //open connection
  $ch = curl_init();
  
  //set the url, number of POST vars, POST data
  curl_setopt($ch,CURLOPT_URL, $url);
  curl_setopt($ch,CURLOPT_POST, true); 
  curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
  curl_setopt($ch, CURLOPT_HTTPHEADER, array( 
    "Authorization: Bearer $paystack_secret_key",
    "Cache-Control: no-cache",
  ));
  
  //So that curl_exec returns the contents of the cURL; rather than echoing it
  curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
  
  //execute post
  $result = curl_exec($ch);

  $initialize_data = json_decode($result);
  $initialization_url = $initialize_data->data->authorization_url;
  $companyName = "";

  if($result){
$_SESSION['id'] = $id;
//
  
$email = $_SESSION['email'];
// check if customer is alreadly in our database 
$count = $customer->customer_count($email);
if($count >= 1){

$getcust = $customer->Getcustomer($email);
  foreach ($getcust as $c){
    $subcriber_id = $c->id;
    $subcriber_plan = $c->plan;
    $subcriber = $c->subcriber;
    $time = $c->updated_at;
    $access_code = $initialize_data->data->access_code;
    $reference = $initialize_data->data->reference;    
}
  
      
$_SESSION['subcriber_id'] = $subcriber_id;       
$_SESSION['amount'] = $amount;
$_SESSION['subcriber'] = $subcriber;
$_SESSION['customer_email'] = $email;
$_SESSION['subcriber_plan'] = $subcriber_plan;
$_SESSION['access_code'] = $initialize_data->data->access_code;
$_SESSION['reference'] = $initialize_data->data->reference;      
    
if($subcriber_plan == 'monthly'){    
$time = strtotime($time);
$currentTime = strtotime("now"); // Assuming you have a target date

// Calculate the timestamp for one month ahead from the current date
$oneMonthAhead = strtotime('+1 month', $time);
if($currentTime > $oneMonthAhead){
  // CURRENT TIME IS GREATER THAN EXPIRING DATE ||  THE CURRENT TIME HAS REACHED EXPIRING DATE || YOU HAVE EXCEEDED ONE YEAR SUBSCRIPTION.
    $customer->subcription($access_code,$reference,$time,$subcriber_id);     
    header("Location: ".$initialization_url);
      exit;
}else{
  // echo "<small> YOU HAVE AN ACTIVE MONTHLY SUBSCRIPTION. </small>" . date("F j, Y", $currentTime) . '-> CURRENT TIME IS NOT GREATER THAN EXPIRING DATE || THE CURRENT TIME HAS NOT REACHED EXPIRING DATE ->' . date("F j, Y", $oneMonthAhead);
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
    $customer->subcription($access_code,$reference,$time,$subcriber_id);     
      echo "<small> YOU HAVE EXCEEDED ONE YEAR SUBSCRIPTION. <small>" . date("F j, Y", $currentTime) . '-> CURRENT TIME IS GREATER THAN EXPIRING DATE ->' . date("F j, Y", $oneyearAhead);
      header("Location: ".$initialization_url);

      exit;

        }else{
      // echo "<small> YOU HAVE AN ACTIVE YEARLY SUBSCRIPTION. </small>" . date("F j, Y", $currentTime) . '-> CURRENT TIME IS NOT GREATER THAN EXPIRING DATE ->' . date("F j, Y", $oneyearAhead); 
  $msg = base64_encode($subcriber_plan); 
  header("Location: message.php?msg=".$msg);
      exit;    
          
           
          }
      }    

   #   }


  
}else{


if($customer->confirm_subscribers($companyName,$email) == 0){

$reference = $initialize_data->data->reference;
$access_code = $initialize_data->data->access_code; 
$subcriber_id = $id; 
$plan =  $_SESSION['plan_type'];
//    
//$customerData = [
//'id' => $id,
//'subcriber' => $companyName,
//'subcriber_email' => $email,
//'access_code' => $initialize_data->data->access_code,
//'reference' => $initialize_data->data->reference,
//'amount' => $amount,
//'plan' => $_SESSION['plan_type'],
//'setup' => '1',
//'start' => '8:00:00',
//'close' => '17:00:00'
//];



//$customer->addCustomer($customerData);
//
//  $msg = base64_encode('SETUP ACCOUNT'); 
//  header("Location: ../public/setup.php?trxref=".$reference."&trxacc=".$access_code."&cid=".$subcriber_id."&amt=".$amount."&pln=".$plan);
//    exit;
    
      $msg = base64_encode('SETUP ACCOUNT'); 
  header("Location: message.php?acct=".$msg);

    exit;



}else{
echo "<small class='bg bg-danger' style='color:white; font-size:14px;'>Email Already Exist</small>";
} 

}
 
}   

?>