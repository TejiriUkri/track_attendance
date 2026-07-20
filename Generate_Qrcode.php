
<?php require_once("./resources/Config.php");
require_once('models/Customer.php');
require_once('models/User.php');

$user = new User();
$customer = new Customer();

$db = new Database();
$pdo = $db->getConnection();

 ?>

 <?php $page = 'Generate_Qrcode'; 
 include(TEMPLATE_FRONT . DS . "header.php") ?>
 
        <div class="page-wrapper">
            <div class="content">
                <div class="row">
                    <div class="col-sm-12">
                        <h4 class="page-title" style="text-align: center">Generate QRCode</h4>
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
                                            <input class="form-control" type="text" placeholder="Enter Your Company Name..." name="company">
                                        </div>
                                    </div>
                                    

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">Email:</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="email"  placeholder="Enter Your Offical Email..." name="email">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label"></label>
                                        <div class="col-lg-9">
                                            <input class="btn btn-primary" type="submit"  name="generate" value="Generate">
                                            <!-- NEW: Visitor Link added right next to the submit button -->
                                            <a href="visitor-qrcode.php" class="btn btn-outline-info ml-2">Create Visitor QR Code</a>
                                        </div>
                                    </div>
                                </form>
                                <?php
                                    include "phpqrcode/qrlib.php";
                                    $PNG_TEMP_DIR = 'temp/';
                                    if (!file_exists($PNG_TEMP_DIR))
                                        mkdir($PNG_TEMP_DIR);

                                    $filename = $PNG_TEMP_DIR . 'test.png';

                                    if (isset($_POST["generate"])) {

                                $codeString = htmlspecialchars($_POST['email']);     
                                $company = htmlspecialchars($_POST['company']);
          
                                    $Query = $user->getQrcode($codeString, $company);
                                    
                                 try {

                                 $stmt = $pdo->prepare("SELECT email FROM users WHERE email = :codeString AND companyName = :companyName");
                                    $stmt->execute([
                                        'codeString' => $codeString,
                                        'companyName' => $company
                                        ]);
                                    $result = $stmt->fetchColumn();

                                    if ($result){
                                    $filename = $PNG_TEMP_DIR . 'test' . md5($codeString) . '.png';
                                    QRcode::png($codeString, $filename);

                                    echo '<img src="' . $PNG_TEMP_DIR . basename($filename) . '" /><hr/>';
                                    echo '<a href="'. $PNG_TEMP_DIR . basename($filename) .'" download="'. $PNG_TEMP_DIR . basename($filename) .'" class="download">Dowload</a>';                            
                                    }else{
                                
                                        echo "<div class='alert alert-danger mt-3'>User Not Found in the system.</div>";
                                    }                                  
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
            </div>
        </div>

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
</body>

</html>