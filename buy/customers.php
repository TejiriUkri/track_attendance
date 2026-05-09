<?php
require_once('config/db.php');
require_once('lib/pdo_db.php');
require_once('models/Customer.php');

$email =  'tejirdfiukri1@gmail.com';
$access_code = '';
// 
$id	= '860301';
// vq2vhb6x35

// $transactionData = [
// 'subcriber_email' => $email
// ];

// instantiate customer
    $customer = new Customer();

    // Add Customer To DB
    $customers = $customer->customer_count($email);
if($customers >= 1){


	// update access_code
	// $customer->subcription($access_code,$id);
	// $getcust = $customer->Getcustomer($email);
	// print_r($getcust);
	// print_r($getcust->amount);


		
}else{
	echo "Nothing";
}
    // echo $customers;
exit;
