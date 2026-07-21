<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once("../resources/Config.php");

// require_once('../config/db.php');
require_once('../models/Customer.php');
require_once('../models/User.php');

$user = new User();
 ?>
<!-- if isset show let session display church -->



<style type="text/css">
	/*body{
		background: #e1e2e7;
	}*/

	body .col-md-8{
		border: 1px solid #6d6d6d;
		padding: 20px;
		margin-top: 10%;
	}

	.form-control{
		background: #d4cdcd;
		border: 1px solid #6d6d6d!important;
	}

	#submit-btn{
		background: #283944;
		border: none;
	}

	#response{
		color: #fff;
	}
</style>
<?php $page = 'BulkSms'; include(TEMPLATE_FRONT . DS . "admin_header.php") ?>

<body>

	<?php 
require __DIR__ . '/vendors/autoload.php';

use Twilio\Rest\Client;

if (isset($_POST['submit'])) {

	$mobile = $_POST['mobile'];
	$message = $_POST['message'];
	// $mobileNumbers  = implode(',', $mobile);

// print_r($mobile);





// twilio passworld
// loveworldsat@360 
// tonytechonology@gmail.com


foreach ($mobile as $value) {

$number = '+234'.$value;
// $sid = 'AC3dc460407d2959b9fa83e1e38d4db2ea';
$twilio_sid = getenv('TWILIO_SID');
// $token = 'ba05c5faa8c646766e8b0aa21421adc1';
$token = '';

$client = new Twilio\Rest\Client($sid, $token);
// $serviceSid = "ISXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX";

	$message = $client->messages->create(
    // the number you'd like to send the message to
    $number,
    [
        // A Twilio phone number you purchased at twilio.com/console
        'from' => '+18506696046',
        // the body of the text message you'd like to send
        'body' => $message
    ]
);




}





if ($message) {
	echo "Message Sent";
}else{
	echo "Error";
}


	
}

	?>

	<div class="container">

		<div class="row">
			<div class="col"></div>

			<div class="col-md-8">

				<!-- <img src="" style="width: 200px;"> -->
				
				<div id="response"></div>
				<form action="" method="post" enctype="multipart/form-data">

						<small style="color: red">Your Twilio Account is currently suspended due to a lack of funds</small>
					<div class="row mb-3">
						
						<div class="col">

							<textarea placeholder="Message" id="message" name="message" class="form-control" rows="5" col="6"></textarea>
							
						</div>
				<table class="table table-bordered table-white">
							<tbody>
								<thead class="thead-dark">
								<tr>
									<th><input type="checkbox" id="checkbox" class="checkbox"></th>
									<th>NAME</th>
									<th>MOBILE</th>
								</tr>
								<thead>
							

							<?php 
						$companyName = $_SESSION['companyName'];

						// $query = mysqli_query($connection, "SELECT * FROM users WHERE companyName = '{$companyName}'");
						// if (mysqli_num_rows($query) > 0) {
						$Admin = "Admin";

				// 		if ($user->CountNotAdmin($companyName,$Admin) > 0) {
								// while($row = mysqli_fetch_array($query)) {
								$rows = $user->GetAllusers($companyName,$Admin);
								foreach ($rows as $row) {
									$firstname = $row['firstname'] . ' ' . $row['lastname'];
									$mobile = $row['phoneNO'];


														
							?>	
							<tr>	
								<td>
							<input type="checkbox" class="checkbox" name="mobile[]" value=<?php echo $mobile; ?>>		
		
								</td>

								<td><?php echo $firstname; ?></td>
								<td><?php echo $mobile; ?></td>

					<?php 
					}

				// 	}

					?>			

							</tr>	

							</tbody>		

						</table>
					</div>
					

					<div class="row mb-3">
						<div class="d-grid gap-2">
							<input class="btn btn-primary btn-lg" name="submit" type="submit" id="submit-btn" value="Send Now" onclick="start_sending();">
							
						</div>
						
					</div>

				</form>
			</div>
			
		</div>
		

	</div>

	<script type="text/javascript">
		
	function start_sending()
{
$('#response').html("please wait sending...");



}	

                      $(document).ready(function(){

                            $('#checkbox').click(function(event){
    
                         if(this.checked){
        
        
                            $('.checkbox').each(function(){
    
    
                                        this.checked = true;  
    
                            });       
        
        
                                     }else{
        
            
                            $('.checkbox').each(function(){
    
    
                                    this.checked = false;  
    
                                    });       
     
        
        
                                     }
    
                                        });
    

                                                }); 

	</script>
<?php #include(TEMPLATE_FRONT . DS . "footer.php") ?>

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