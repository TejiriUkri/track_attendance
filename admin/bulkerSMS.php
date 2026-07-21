<?php require_once("../../resources/config.php"); ?>
<!-- if isset show let session display church -->
<?php #protectUrl($_SESSION['church'], 'church1'); ?> 
<?php $page = 'cell-members'; include(TEMPLATE_FRONT . DS . "admin_header.php") ?>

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

	<?php 	
require __DIR__ . '/vendors/autoload.php';

use Twilio\Rest\Client;

if (isset($_POST['submit'])) {

	// $mobile = $_POST['mobile'];
	$message = $_POST['message'];
	// $mobileNumbers  = implode(',', $mobile);

// print_r($mobile);







foreach ($_SESSION['checkBoxArray'] as $value) {

$number = '+234'.$value;
$sid = 'AC3dc460407d2959b9fa83e1e38d4db2ea';
$token = 'ba05c5faa8c646766e8b0aa21421adc1';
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

// header("Location: Sunday-service");

	
}

	?>


		<div class="container">

		<div class="row">
			<div class="col"></div>

			<div class="col-md-8">

				<!-- <img src="" style="width: 200px;"> -->
				
				<div id="response"></div>
				<form action="" method="post" enctype="multipart/form-data">

						
					<div class="row mb-3">
						
						<div class="col">

							<textarea placeholder="Message" id="message" name="message" class="form-control" rows="5" col="6"></textarea>
							
						</div>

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