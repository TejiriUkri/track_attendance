<?php
require_once('lib/pdo_db.php');
require_once('models/Customer.php');
include('paystack_config.php');

// 1. Capture and Sanitize Inputs
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$plan = $_POST['plan_type'];

$_SESSION['plan_type'] = $plan;
$_SESSION['email'] = $email;

$customer = new Customer();

// 2. Set Amount (Paystack expects amount in KOBO)
if ($plan == 'basic') {
    $amount = (int)407523;
    $plan = "monthly";
    $_SESSION['plan_type'] = $plan;
    $sub_plan = "basic";
} elseif ($plan == 'monthly') {
    $amount = (int)679205;
    $sub_plan = "premium";
} elseif ($plan == 'annually') {
    $amount = (int)3432750;
    $sub_plan = "premium";

} else {
    die("Invalid plan selected.");
}

// 3. Initialize Paystack Plan (Optional: Better to use static Plan Codes from Dashboard)
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.paystack.co/plan",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => json_encode([
        "name" => $plan . " member",
        "interval" => $plan,
        "amount" => $amount
    ]),
    CURLOPT_HTTPHEADER => array(
        "Authorization: Bearer $paystack_secret_key",
        "Content-Type: application/json",
        "Cache-Control: no-cache"
    ),
));

$response = curl_exec($curl);
$data = json_decode($response);

// If plan creation fails (e.g., plan already exists), we try to proceed or handle error
$plan_code = $data->data->plan_code ?? null;
curl_close($curl);

// 4. Initialize Transaction
$url = "https://api.paystack.co/transaction/initialize";
$fields = [
    'email' => $email,
    'amount' => $amount,
    'plan' => $plan_code,
    'callback_url' => 'http://localhost/track_attendance/buy/message.php'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($fields));
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer $paystack_secret_key",
    "Cache-Control: no-cache",
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);
$initialize_data = json_decode($result);
curl_close($ch);

// CHECK IF INITIALIZATION WAS SUCCESSFUL
if (!$initialize_data || !isset($initialize_data->status) || $initialize_data->status == false) {
    die("Paystack Error: " . ($initialize_data->message ?? "Connection Failed"));
}

$initialization_url = $initialize_data->data->authorization_url;
$access_code = $initialize_data->data->access_code;
$reference = $initialize_data->data->reference;

// 5. Database Logic
if ($customer->customer_count($email) >= 1) {
    // EXISTING CUSTOMER
    $getcust = $customer->Getcustomer($email);
    foreach ($getcust as $c) {
        $subcriber_id = $c->id;
        $subcriber_plan = $c->plan;
        $time = $c->updated_at;
    }

    $_SESSION['subcriber_id'] = $subcriber_id;
    $_SESSION['access_code'] = $access_code;
    $_SESSION['reference'] = $reference;
    $_SESSION['customer_email'] = $email;

    $db_time = strtotime($time);
    $currentTime = time();
    $expiry_period = ($subcriber_plan == 'monthly') ? '+1 month' : '+12 month';
    $expiry_date = strtotime($expiry_period, $db_time);

    if ($currentTime > $expiry_date) {
        // Subscription expired - redirect to pay
        // $customer->subcription($subcriber_id, $access_code, $reference,$subcriber_plan,$sub_plan,$time);
//        header("Location: " . $initialization_url);
        $_SESSION['subcriber_id']   = $subcriber_id; // Or generate a temporary unique ID
        $_SESSION['reference']      = $reference;
        $_SESSION['access_code']    = $access_code;
        $_SESSION['amount']         = $amount;
        $_SESSION['subcriber']      = ""; // Leave blank or capture name from a form field
        $_SESSION['customer_email'] = $email;
        $_SESSION['plan_type']      = $plan; // Ensure this matches what message.php expects
        $_SESSION['sub_plan']      = $sub_plan; 
        session_write_close();
        $update_acct = base64_encode('UPDATED ACCOUNT'); 
        header("Location: message.php?trxref=" . $update_acct);
        exit;
    } else {
        // Still active
        $msg = base64_encode($subcriber_plan);
        header("Location: message.php?msg=" . $msg);
        exit;
    }
} else {
    // NEW CUSTOMER
    if ($customer->confirm_subscribers("", $email) == 0) {
        // Here you would typically redirect to payment first, then save on callback
        $_SESSION['subcriber_id']   = $subcriber_id; // Or generate a temporary unique ID
        $_SESSION['reference']      = $reference;
        $_SESSION['access_code']    = $access_code;
        $_SESSION['amount']         = $amount;
        $_SESSION['subcriber']      = ""; // Leave blank or capture name from a form field
        $_SESSION['customer_email'] = $email;
        $_SESSION['plan_type']      = $plan; // Ensure this matches what message.php expects
        $_SESSION['sub_plan']      = $sub_plan;       
        // 2. Explicitly close and write the session data to disk
        session_write_close();
//        header("Location: " . $initialization_url);
        header("Location: message.php?trxref='. $reference .'&reference='. $reference .'");

        exit;
    } else {
        echo "<small style='color:red;'>Email already exists in system.</small>";
    }
}