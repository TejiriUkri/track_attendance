<?php require_once("../resources/Config.php"); ?>

 <?php #protectUrl($_SESSION['church'], 'church1'); ?> 

<?php include(TEMPLATE_FRONT . DS . "admin_header.php") ?>

<?php 
$user = base64_decode($_GET['user']);
$Media = 'Media';
$Choir = 'Choir';
$Usher = 'Usher';
$query = $pdo->prepare("SELECT * FROM users WHERE ID = :userid ");
$query->execute(['userid' => $user]);
$row = $query->fetch(PDO::FETCH_ASSOC);

$new_image = $row['image'];

// $arrayName = array('assistant' => 'Assistant Cell Leader', 'assistant' => 'Venue Manager');

 $sql_exec = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = :media ");
 $sql_exec->execute(['media' => $Media]);
 $media_count = $sql_exec->fetchColumn();

 $sql_exec = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = :Choir ");
 $sql_exec->execute(['Choir' => $Choir]);
 $choir_count = $sql_exec->fetchColumn();
 

 $sql_exec = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = :Usher ");
 $sql_exec->execute(['Usher' => $Usher]);
 $usher_count = $sql_exec->fetchColumn();

$total = $media_count + $choir_count + $usher_count;



$firstname = escape_string($row['firstname']); 
$lastname = escape_string($row['lastname']); 
$birthday = escape_string($row['birthday']); 
$gender = escape_string($row['gender']); 
$address = escape_string($row['address']);
$email = escape_string($row['email']); 
$role = escape_string($row['role']); 
// $password = escape_string($row['password']);
$phoneNo = escape_string($row['phoneNO']); 
$companyName = escape_string($row['companyName']); 
$department = escape_string($row['department']); 






if(isset($_POST['submit'])){
    
$new_image = $_FILES['file']['name'];
$todir = 'image/';

if(empty($new_image)) {
            
     $query  = $pdo->prepare("SELECT * FROM users WHERE ID = :userid ");
     $query->execute(['userid' => $user]);  
      while($row = $query->fetch(PDO::FETCH_ASSOC)){              
              $new_image = $row['image'];
        }    
    
    }


    // delete previous Image when edited        
        $query = $pdo->prepare("SELECT * FROM users WHERE ID = :userid ");
        $row = $query->fetch(PDO::FETCH_ASSOC);             
        $db_image = $row['image'];
           

        $path = './image/'.$db_image;
        // unlink($path);

// $username = escape_string($_POST['username']);
$firstname = escape_string($_POST['firstname']); 
$lastname = escape_string($_POST['lastname']); 
$birthday = escape_string($_POST['birthday']); 
$gender = escape_string($_POST['gender']); 
$address = escape_string($_POST['address']);
$department = escape_string($_POST['department']);
$email = escape_string($_POST['email']); 
$role = escape_string($_POST['role']); 
// $password = escape_string($_POST['password']);
$phoneNo = escape_string($_POST['phoneNo']); 




    
move_uploaded_file($_FILES['file']['tmp_name'], $todir . basename($new_image)); 

$query = "UPDATE users SET ";
$query .= "image       =   '{$new_image}'    ,";
$query .= "firstname   =   '{$firstname}'   ,";
$query .= "lastname    =   '{$lastname}'    ,";
$query .= "birthday    =   '{$birthday}'    ,";
$query .= "gender      =   '{$gender}'      ,";
$query .= "address     =   '{$address}'     ,";
$query .= "email       =   '{$email}'       ,";
$query .= "role        =   '{$role}'        ,";
$query .= "department  =   '{$department}'  ,";
// $query .= "password    =   '{$password}'    ,";
$query .= "phoneNo     =   '{$phoneNo}'     ";

$query .= "WHERE ID=" . escape_string(base64_decode($_GET['user'])). " ";  

$update_query = mysqli_query($connection,$query);
confirm($update_query);


 

}

$day = date('F j', strtotime($birthday));
                    

?>


        <div class="page-wrapper">
            <div class="content">
                <div class="row">
                    <div class="col-sm-7 col-6">
                        <h4 class="page-title">My Profile</h4>
                    </div>

                    <!-- <div class="col-sm-5 col-6 text-right m-b-30">
                        <a href="edit-profile" class="btn btn-primary btn-rounded"><i class="fa fa-plus"></i> Edit Profile</a>
                    </div> -->
                </div>
                <div class="card-box profile-header">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="profile-view">
                                <div class="profile-img-wrap">
                                    <div class="profile-img">
                                        <a href="#"><img class="avatar" src="<?php echo './image/'.$new_image.' '; ?>" alt=""></a>
                                    </div>
                                </div>
                                <div class="profile-basic">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="profile-info-left">


    <h3 class="user-name m-t-0 mb-0"><?php echo ucfirst($firstname) . ' ' . ucfirst($lastname) ?></h3>

                                                <div style="margin-top: 10px;">

                                                <small class="text-muted"><?php echo ucfirst($companyName)  . ': ' . ucfirst('Administrator'); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <ul class="personal-info">
                                                <li>
                                                    <span class="title">Phone:</span>
                                                    <span class="text"><a href=""><?php echo $phoneNo; ?></a></span>
                                                </li>
                                                <li>
                                                    <span class="title">Email:</span>
                                                    <span class="text"><a href=""><?php echo $email; ?></a></span>
                                                </li>
                                                <li>
                                                    <span class="title">Birthday:</span>
                                                    <span class="text"><?php echo $day ?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Address:</span>
                                                    <span class="text"><?php echo ucfirst($address); ?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Gender:</span>
                                                    <span class="text"><?php echo ucfirst($gender); ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>                        
                        </div>
                    </div>
                </div>
				<div class="profile-tabs">
					<ul class="nav nav-tabs nav-tabs-bottom">
						<!-- <li class="nav-item"><a class="nav-link active" href="#about-cont" data-toggle="tab">About</a></li> -->
						<!-- <li class="nav-item"><a class="nav-link" href="#bottom-tab2" data-toggle="tab">Edit Profile</a></li> -->
						<!-- <li class="nav-item"><a class="nav-link" href="#bottom-tab3" data-toggle="tab">Messages</a></li> -->
					</ul>

					<!-- <div class="tab-content"> -->
					

						<div class="tab-pane" id="bottom-tab2">
						
 <form action="" method="post" enctype="multipart/form-data">

                    <div class="card-box"> 
                        <h3 class="card-title">Basic Informations</h3>
                        <div class="row">
                            <div class="col-md-12">


                          <div class="profile-img-wrap">
                                    <img class="inline-block" src="<?php echo './image/'.$new_image.' '; ?>" alt="user">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" name="file" type="file">
                                    </div>
                                </div>   
                                <div class="profile-basic">
                                    <div class="row">
                              <!--           <div class="col-md-6">
                                         <label class="focus-label">Username:</label>   
                                            <div class="form-group form-focus">
                                                
                                                <input type="text" name="username" class="form-control floating" value="<?php #echo $username; ?>">
                                            </div>
                                        </div> -->

                                        <div class="col-md-6">
                                                <label class="focus-label">First Name:</label>
                                            <div class="form-group form-focus">

                                                <input type="text" name="firstname" class="form-control floating" value="<?php echo $firstname ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                                <label class="focus-label">Last Name:</label>
                                            <div class="form-group form-focus">
                                        
                                                <input type="text" name="lastname" class="form-control floating" value="<?php echo $lastname ?>">
                                            </div>
                                        </div>
                                   <div class="col-md-6">
                                         <label class="focus-label">Birth Date:</label>
                                            <div class="form-group form-focus">
                                                <div class="cal-icon">
                                                    <input class="form-control  datetimepicker" id="datetimepicker" name="birthday" type="text" value="<?php echo $birthday; ?>">
                                                </div>
                                            </div>
                                        </div> 
                                         <div class="col-md-6">
                                            <label class="focus-label">Gendar:</label>
                                            <div class="form-group form-focus select-focus">
                                                <select name="gender"  class="form-control floating">
                                                    <option value="<?php echo $row['gender']; ?>"><?php echo $gender ?></option>
                                                     <?php 
                                                       echo '<option value="female">female</option>';
                                                       echo '<option value="male">male</option>';     
                                                    ?> 
                                                    

                                                </select>
                                            </div>
                                        </div>

                
                                      </div>
                                </div>
                            </div>
                        </div>
                    </div>  



                     <div class="card-box">
                        <h3 class="card-title">Admin Information</h3>
                        <div class="row">  
 
                          <div class="col-md-12">
                                <label class="focus-label">Address:</label>
                                <div class="form-group form-focus">
                                    <input type="text" name="address" class="form-control floating" value="<?php echo $address; ?>">
                                </div>
                                </div>

                                <div class="col-md-6">
                             <label class="focus-label">Email:</label>
                                <div class="form-group form-focus">
                                    <input type="email" name="email" class="form-control floating" value="<?php echo $email;  ?>">
                                </div>
                            </div>
    
                      <div class="col-md-6">
                            <label class="focus-label">Role:</label>
                                <div class="form-group form-focus">
                                    <select class="form-control" name="role" value="<?php echo $role; ?>">
                                        <option value="<?php echo $role; ?>"><?php echo $role; ?></option>
                                    </select>
                                </div>
                            </div>  
                   <!--          <div class="col-md-6">
                           <label class="focus-label">PassWord:</label>
                                <div class="form-group form-focus">
                                    <input type="password" name="password" class="form-control floating" value="<?php #echo $password; ?>">
                                </div>
                            </div> -->


                           <div class="col-md-6">
                             <label class="focus-label">Department:</label>
                                <div class="form-group form-focus">
                                    <input type="text" name="department" class="form-control floating" value="<?php echo $department;  ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                            <label class="focus-label">Phone Number:</label>
                                <div class="form-group form-focus">
                                    <input type="text" name="phoneNo" class="form-control floating" value="<?php echo $phoneNo; ?>">
                                </div>
                            </div>

                          </div>
                    </div> 
 
                    <div class="text-center m-t-20">
                        <button class="btn btn-primary submit-btn" name="submit" type="submit">Save</button>
                    </div>
                </form> 

						</div>
					<!-- 	<div class="tab-pane" id="bottom-tab3">
							Tab content 3
						</div> -->
					<!-- </div> -->
				</div>
            </div>
            
                </div>
            </div>
        </div>
<?php #include(TEMPLATE_FRONT . DS . "footer.php") ?>
<script type="text/javascript">
$(function () {
    $('#datetimepicker').datetimepicker({
        format: 'YYYY/MM/DD'
    });
});
</script>
    <div class="sidebar-overlay" data-reff=""></div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- <script src="assets/js/jquery.dataTables.min.js"></script> -->
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/app.js"></script>
</body>

</html>