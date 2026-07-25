<?php 
       date_default_timezone_set('Africa/Lagos');
     
            // require_once('config/db.php');
            require_once('lib/pdo_db.php');
            require_once('models/Customer.php');
            require_once('models/Transaction.php');

if (isset($_GET['trxref'])){?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    
    <title>Success</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <!--[if lt IE 9]>
		<script src="assets/js/html5shiv.min.js"></script>
		<script src="assets/js/respond.min.js"></script>
	<![endif]-->
</head>
<style>
.btn-active-subscription {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: #ffffff;
    padding: 14px 28px;
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 50px; /* Gives it a nice pill shape */
    box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

/* Hover Effect: Lifts the button slightly and increases the shadow */
.btn-active-subscription:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(46, 204, 113, 0.6);
    color: #ffffff;
    text-decoration: none;
}

.btn-active-subscription i {
    font-size: 18px;
}

.btn-active-subscription a {
    color: #fff;
}
</style>

<body>
    <div class="main-wrapper error-wrapper">
        <div class="error-box">

<?php 
            $customer = new Customer();
            $transaction = new Transaction();
              if (isset($_GET['tranx'])) {
                
      // 1. Gather all variables from the session
                $companyName = $_SESSION['company'];
                $reference = $_SESSION['reference'] ?? null;
                $subcriber_id = $_SESSION['subcriber_id'] ?? null;
                $access_code = $_SESSION['access_code'] ?? null;
                $currentTimeStamp = date('Y-m-d H:i:s', time());
                $amount = $_SESSION['amount'] ?? 0;
                $subcriber = $_SESSION['subcriber'] ?? 'New Member';
                $customer_email = $_SESSION['email'] ?? null;
                $subcriber_plan = $_SESSION['plan_type'] ?? null;
                $sub_plan  = $_SESSION['sub_plan'];
                $_SESSION['currentTimeStamp'] = date('F d, Y', time());   
   

            // 👉 NEW CUSTOMER: Match all array keys expected by addCustomer()
        $customerData = [
            'subcriber' => $companyName,
            'subcriber_email' => $customer_email,
            'access_code' => $access_code,
            'reference' => $reference,
            'amount' => $amount,
            'plan' => $subcriber_plan,
            'setup' => '1',
            'start' => '8:00:00',
            'close' => '17:00:00',
            'updated_at' => $currentTimeStamp,     
            'sub_plan' => $sub_plan
        ];

      //        Add Customer to Database ONLY after successful mail delivery
        $customer->addCustomer($customerData); 
                
      $alert = $_SESSION['alert'];             
        echo '<h3><i class="fa fa-success"></i> Mail sent successfully! Set up your Admin Profile... </h3>
        <p><small><a href="download_transaction.php">CLICK HERE</a></small> To Download Transaction.</p>
                      <small class="btn-active-subscription" ><a href="../login">Return to login</a></small>';
            
                    exit;
                                              
            }
    
    
            if (isset($_GET['trxref'])) {

                // 1. Gather all variables from the session
                $reference = $_SESSION['reference'] ?? null;
                $subcriber_id = $_SESSION['subcriber_id'] ?? null;
                $access_code = $_SESSION['access_code'] ?? null;
                $currentTimeStamp = date('Y-m-d H:i:s', time());
                $amount = $_SESSION['amount'] ?? 0;
                $subcriber = $_SESSION['subcriber'] ?? 'New Member';
                $customer_email = $_SESSION['customer_email'] ?? null;
                $subcriber_plan = $_SESSION['plan_type'] ?? null;
                $sub_plan  = $_SESSION['sub_plan'];
                $_SESSION['currentTimeStamp'] = date('F d, Y', time());    

                $transactionData = [
                    'id' => $subcriber_id,
                    'subcriber' => $subcriber,
                    'subcriber_email' => $customer_email,
                    'access_code' => $access_code,
                    'reference' => $reference,
                    'amount' => $amount,
                    'plan' => $subcriber_plan
                ];

                    // 2. THE TRANSACTION UPSERT LOGIC
                    if ($transaction->confirm_transaction($subcriber_id) >= 1) {
                        // 👉 TRANSACTION EXISTS: Update it
                        $transaction->updatetransaction($transactionData);

                    } else {
                        // 👉 NEW TRANSACTION: Insert it
//                        $transaction->addtransaction($transactionData);
                    }     

                // 3. THE UPSERT LOGIC: Check if customer exists in the database
                if ($customer->customer_count($customer_email) >= 1) {
                    $update_acct = base64_decode($_GET['trxref']);    
                        if($update_acct == 'UPDATED ACCOUNT'){
                         echo '<h3><i class="fa fa-success"></i> Update Subscription...</h3>
                      <small class="btn-active-subscription"><a href="upgrade_sub?mx=' . $customer_email . '">Update '.$subcriber_plan.'</a>                        
                        </small>';
                        exit;
                        }
                    // 👉 CUSTOMER EXISTS: Run your update subscription method
                    $customer->subcription($subcriber_id, $access_code, $reference, $amount, $subcriber_plan, $currentTimeStamp, $sub_plan); 
                    echo '<h3><i class="fa fa-success"></i> Your Subscription Has Been Updated!</h3>
                      <p><small><a href="download_transaction.php">CLICK HERE</a></small> To Download Transaction.</p>
                      <small class="btn-active-subscription"><a href="../login">Return to login</a></small>';

                
                } else {
                        // 👉 NEW CUSTOMER: Match all array keys expected by addCustomer()
       
//                        $customer->addCustomer($customerData); 
                      echo '<h3><i class="fa fa-success"></i> Create Customer Profile...</h3>
                      <small class="btn-active-subscription"><a href="../setup.php?trxref=' . $reference . '&trxacc=' . $access_code . '&cid=' . $subcriber_id . '&amt=' . $amount . '&pln=' . $subcriber_plan . '">Now Setup Admin Account...</a></small>';
                    exit;
                    }        
           
            } else {
                header("Location: index.php");
                exit;
            }
                // $query = http_build_query($transactionData);

            ?>
    
    


            <!-- <a href="logout" class="btn btn-primary go-home">Go to Login Page</a> -->
        </div>
    </div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>

</html>
 <?php } ?>

<?php if (isset($_GET['msg'])){?>
<?php $msg = base64_decode($_GET['msg']); 




?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    
    <title>Active Subscription</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <!--[if lt IE 9]>
        <script src="assets/js/html5shiv.min.js"></script>
        <script src="assets/js/respond.min.js"></script>
    <![endif]-->
</head>

<body>
    <div class="main-wrapper error-wrapper">
        <div class="error-box">
    <?php 
    $customer_email = $_SESSION['customer_email'];
    if($msg == 'annually'){
    $msg = base64_encode('annually');

    ?> 
     <h3><i class="fa fa-success"></i> YOU HAVE AN ACTIVE YEARLY SUBSCRIPTION!</h3>
     <small class="btn-active-subscription"><a href="index.php">RETURN TO HOME PAGE</a></small>
<small>| |  <a href="upgrade_sub.php?mx=<?php echo $customer_email; ?>&msg=<?php echo $msg; ?>">UPGRADE SUBSCRIPTION</a></small>    <?php } ?>
    <?php if($msg == 'monthly'){
    $msg = base64_encode('monthly');

    ?> 
     <h3><i class="fa fa-success"></i> YOU HAVE AN ACTIVE MONTHLY SUBSCRIPTION!</h3>
          <small class="btn-active-subscription"><a href="index.php">RETURN TO HOME PAGE</a></small>
     <small class="btn-active-subscription">| |  <a href="upgrade_sub.php?mx=<?php echo $customer_email; ?>&msg=<?php echo $msg; ?>">UPGRADE SUBSCRIPTION</a></small> 

    <?php } ?>   
     
            <!-- <p><small><a href="download_transaction.php">CLICK HERE</a></small> To Download Transaction.</p> -->
            <!-- <a href="logout" class="btn btn-primary go-home">Go to Login Page</a> -->
        </div>
    </div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>

</html>

<?php } ?>  

<?php if (isset($_GET['acct'])){?>
<?php $acct = base64_decode($_GET['acct']); ?>
<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    
    <title>Invalid Account</title>
    
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <!--[if lt IE 9]>
        <script src="assets/js/html5shiv.min.js"></script>
        <script src="assets/js/respond.min.js"></script>
    <![endif]-->
<!-- </head> -->

<!-- <body> -->
    <!-- <div class="main-wrapper error-wrapper">
        <div class="error-box">
  -->
    <?php #if($acct == 'SETUP ACCOUNT'){ ?> 
     <!-- <h3><i class="fa fa-success"></i> YOU'VE NOT YET CREATED AN ACCOUNT WITH US</h3> -->
        <?php 
                // $reference = base64_encode($_SESSION['reference']); 
                // $access_code = base64_encode($_SESSION['access_code']);
                // $subcriber_id = base64_encode($_SESSION['subcriber_id']);
                // $amount = base64_encode($_SESSION['amount']);
                // $plan = base64_encode($_SESSION['plan_type']);   
        ?>
<!-- <small><a href="../setup.php?trxref=<?php #echo $reference; ?>&trxacc=<?php #echo $access_code; ?>&cid=<?php #echo $subcriber_id; ?>&amt=<?php #echo $amount; ?>&pln=<?php #echo $plan; ?>">SETUP NOW</a></small>  -->

    <?php } ?>
     
            <!-- <p><small><a href="download_transaction.php">CLICK HERE</a></small> To Download Transaction.</p> -->
            <!-- <a href="logout" class="btn btn-primary go-home">Go to Login Page</a> -->
        <!-- </div>
    </div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>

</html> -->

<?php #} ?>  
