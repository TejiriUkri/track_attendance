<?php 
require_once("./resources/Config.php");
require_once('models/Customer.php');
require_once('models/User.php');

// Initialize models and database connection
$user = new User();
$customer = new Customer();
$db = new Database();
$pdo = $db->getConnection();
?>

<?php 
$page = 'Generate_Qrcode'; 
include(TEMPLATE_FRONT . DS . "header.php"); 
?>
 
<div class="page-wrapper">
    <div class="content">
        <div class="row">
            <div class="col-sm-12">
                <h4 class="page-title" style="text-align: center">Generate Vistors QRCode</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12"> 
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <!-- form user info -->
                        <div class="card card-outline-secondary">
                            <div class="card-header">
                                <h3 class="mb-0">User Information</h3>
                            </div>
                            
                            <div class="card-body">
                                <form action="" method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">Company: </label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="text" placeholder="Enter Your Company Name..." name="company" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">Vistor's Name:</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="text" placeholder="Vistor's Name..." name="visitor_name" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label"></label>
                                        <div class="col-lg-9">
                                            <!-- Main Generate Button -->
                                            <input class="btn btn-primary" type="submit" name="generate" value="Generate">
                                        
                                        </div>
                                    </div>
                                </form>

                                <?php
                                include "phpqrcode/qrlib.php";
                                $PNG_TEMP_DIR = 'temp/';
                                
                                if (!file_exists($PNG_TEMP_DIR)) {
                                    mkdir($PNG_TEMP_DIR);
                                }

                                if (isset($_POST["generate"])) {
                                    $visitorName = $_POST['visitor_name'];
                                    $hostCompany = $_POST['company'];
                                    $timestamp = time();
                                
                                    try 
                                    {
                                        // Create a tight, minified array of data
                                            $qrDataArray = [
                                                'n' => $visitorName,   // 'n' for Name
                                                'c' => $hostCompany,   // 'c' for Company
                                                't' => $timestamp      // 't' for creation Time
                                            ];

                                            // Encode it to a JSON string and generate the QR code
                                            $codeString = json_encode($qrDataArray);
                                            $filename = $PNG_TEMP_DIR . 'visitor_' . time() . '.png';
                                            QRcode::png($codeString, $filename);

                                            echo '<div class="text-center mt-4">';
                                            echo '<img src="' . $PNG_TEMP_DIR . basename($filename) . '" class="img-fluid" /><hr/>';
                                            echo '<a href="'. $PNG_TEMP_DIR . basename($filename) .'" download="qrcode_'. htmlspecialchars($company) .'.png" class="btn btn-success btn-sm">Download QR Code</a>';                            
                                            
                                            echo '<div class="input-group mt-2">';
                                            echo '<input type="text" id="visitorLink" class="form-control text-center" value="' . htmlspecialchars($fullImageUrl) . '" readonly>';
                                            echo '<div class="input-group-append">';
                                            echo '<button class="btn btn-secondary" type="button" onclick="copyLink()" title="Copy to Clipboard"><i class="fa fa-copy"></i> Copy</button>';
                                            echo '<button class="btn btn-info" type="button" onclick="shareLink()" title="Share Link"><i class="fa fa-share-alt"></i> Share</button>';
                                            echo '</div>';
                                            echo '</div>';
                                            echo '<small class="text-success mt-2 d-block font-weight-bold" id="copyFeedback" style="display:none !important;">Link copied successfully!</small>';
                                            
                                            
                                            echo '</div>';

                                          
                                
                                    } catch (PDOException $e) {
                                        echo "<div class='alert alert-danger mt-3'>Database verification error.</div>";
                                    }
                                }
                                ?>
                            </div>
                        </div><!-- /form user info -->
                    </div>
                </div>
            </div><!--/col-->
        </div><!--/row-->
    </div>
</div>

<?php #include(TEMPLATE_FRONT . DS . "footer.php") ?>
<script src="assets/js/jquery-3.2.1.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/js/jquery.slimscroll.js"></script>
<script src="assets/js/select2.min.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/js/bootstrap-datetimepicker.min.js"></script>
<script src="assets/js/app.js"></script>

<script>
    function copyLink() {
        var copyText = document.getElementById("visitorLink");
        
        // Modern Clipboard API approach
        navigator.clipboard.writeText(copyText.value).then(function() {
            // Show feedback text temporarily
            var feedback = document.getElementById("copyFeedback");
            feedback.style.setProperty('display', 'block', 'important');
            setTimeout(function() {
                feedback.style.setProperty('display', 'none', 'important');
            }, 3000);
        }).catch(function(err) {
            // Fallback for older browsers
            copyText.select();
            copyText.setSelectionRange(0, 99999); 
            document.execCommand("copy");
            alert("Link copied to clipboard!");
        });
    }

    function shareLink() {
        var shareUrl = document.getElementById("visitorLink").value;
        
        // Uses the native mobile OS sharing menu (WhatsApp, SMS, etc.) if available
        if (navigator.share) {
            navigator.share({
                title: 'Visitor QR Code',
                text: 'Here is your generated QR Code for access.',
                url: shareUrl
            }).catch(function(error) {
                console.log('Error sharing', error);
            });
        } else {
            // Fallback for desktop users
            copyLink();
            alert("Share menu is only available on mobile devices. The link has been copied to your clipboard instead.");
        }
    }
</script>


</body>
</html>