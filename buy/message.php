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

<body>
    <div class="main-wrapper error-wrapper">
        <div class="error-box">

            <?php 

            $customer = new Customer();
            $transaction = new Transaction();

            if (isset($_GET['trxref'])) {


                $reference = $_SESSION['reference'];
                $subcriber_id = $_SESSION['subcriber_id'];
                $access_code = $_SESSION['access_code'];
                $currentTimeStamp = date('Y-m-d h:i:s a', time());
                $amount = $_SESSION['amount'];
                $subcriber = $_SESSION['subcriber'];
                $customer_email = $_SESSION['customer_email'];
                $subcriber_plan = $_SESSION['plan_type'];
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

              if ($transaction->confirm_transaction($subcriber_id) == 0) {
                $transaction->addtransaction($transactionData);
                }      
            $customer->subcription($subcriber_id,$access_code,$reference,$amount,$subcriber_plan,$currentTimeStamp); 


            }else{
                header("Location: index.php");
            }
            // $query = http_build_query($transactionData);
            ?>
            <h3><i class="fa fa-success"></i> Your Subscription Has Been Updated!</h3>
            <p><small><a href="download_transaction.php">CLICK HERE</a></small> To Download Transaction.
            </p>
            <small><a href="../login">Return to login</a></small>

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
     <small><a href="index.php">RETURN TO HOME PAGE</a></small>
<small>| |  <a href="upgrade_sub.php?mx=<?php echo $customer_email; ?>&msg=<?php echo $msg; ?>">UPGRADE SUBSCRIPTION</a></small>    <?php } ?>
    <?php if($msg == 'monthly'){
    $msg = base64_encode('monthly');

    ?> 
     <h3><i class="fa fa-success"></i> YOU HAVE AN ACTIVE MONTHLY SUBSCRIPTION!</h3>
          <small><a href="index.php">RETURN TO HOME PAGE</a></small>
     <small>| |  <a href="upgrade_sub.php?mx=<?php echo $customer_email; ?>&msg=<?php echo $msg; ?>">UPGRADE SUBSCRIPTION</a></small> 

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
<!DOCTYPE html>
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
</head>

<body>
    <div class="main-wrapper error-wrapper">
        <div class="error-box">
 
    <?php if($acct == 'SETUP ACCOUNT'){ ?> 
     <h3><i class="fa fa-success"></i> YOU'VE NOT YET CREATED AN ACCOUNT WITH US</h3>
        <?php 
                $reference = base64_encode($_SESSION['reference']); 
                $access_code = base64_encode($_SESSION['access_code']);
                $subcriber_id = base64_encode($_SESSION['id']);
                $amount = base64_encode($_SESSION['amount']);
                $plan = base64_encode($_SESSION['plan_type']);   
        ?>
<small><a href="../setup.php?trxref=<?php echo $reference; ?>&trxacc=<?php echo $access_code; ?>&cid=<?php echo $subcriber_id; ?>&amt=<?php echo $amount; ?>&pln=<?php echo $plan; ?>">SETUP NOW</a></small> 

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