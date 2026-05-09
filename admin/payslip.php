
<?php require_once("../resources/Config.php"); ?>
<?php #protectUrl($_SESSION['church'], 'church1'); 

// require_once('../config/db.php');
require_once('../models/Customer.php');
require_once('../models/User.php');

?> 
<style type="text/css">
     /* Define the container for the hover item */
        .hover-container {
            position: relative; /* Set the container to a relative position */
            display: inline-block; /* Display the container inline */
        }

        /* Style the content inside the container */
        .hover-content {
            display: none; /* Hide the content by default */
            position: absolute; /* Position the content absolutely */
            top: -30px; /* Adjust the distance from the top as needed */
            right: 10%; /* Center horizontally */
            background-color: #333; /* Background color for the notification */
            color: #fff; /* Text color */
            padding: 5px 10px; /* Add padding for better visibility */
            border-radius: 5px; /* Round the corners */
            white-space: nowrap; /* Prevent line breaks */
        }

        /* Define the hover behavior */
        .hover-container:hover .hover-content {
            display: block; /* Display the content on hover */
        }
</style>
<?php
function numberToWords($number) {
    $words = array(
        0 => 'Zero',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );


    if ($number < 21) {
        return $words[$number];
    }

    if ($number < 100) {
        $tens = $words[10 * floor($number / 10)];
        $remainder = $number % 10;
        if ($remainder > 0) {
            return $tens . '-' . $words[$remainder];
        } else {
            return $tens;
        }
    }

    if ($number < 1000) {
        $hundreds = $words[floor($number / 100)] . ' Hundred';
        $remainder = $number % 100;
        if ($remainder > 0) {
            return $hundreds . ' and ' . numberToWords($remainder);
        } else {
            return $hundreds;
        }
    }

if ($number < 1000000) {
        $thousands = numberToWords(floor($number / 1000)) . ' Thousand';
        $remainder = $number % 1000;
        if ($remainder > 0) {
            return $thousands . ' ' . numberToWords($remainder);
        } else {
            return $thousands;
        }
    }

    if ($number < 100000000) {
        $millions = numberToWords(floor($number / 1000000)) . ' Million';
        $remainder = $number % 1000000;
        if ($remainder > 0) {
            return $millions . ' ' . numberToWords($remainder);
        } else {
            return $millions;
        }
    }


    // You can extend this function to handle larger numbers if needed.

    return 'Number out of range';
}

?>



 
 
<?php $page = 'Payroll'; include(TEMPLATE_FRONT . DS . "admin_header.php");



       
         date_default_timezone_set('Africa/Lagos');
    $current_timezone = date_default_timezone_get();

    $current_date = date("F j, Y");
    $current_time = date("g:i a");
    $current_day = date("l");
        $current_month =  date("F", strtotime('last month'));
        $date = base64_decode($_GET['date']);
        $ID = base64_decode($_GET['ft']); 
        $sunday = 'Sunday';
        $saturday = 'Saturday';
        
$query = $pdo->prepare("SELECT * FROM users WHERE ID = :ID ");
$query->execute(['ID' => $ID]);
$row = $query->fetch(PDO::FETCH_ASSOC);
$month = date('F', strtotime($row['salary_date'])); 
$companyName = $row['companyName']; 



// DEDUCTIONS

if (isset($_POST['edit_tax'])) {
$edit_tax = $_POST['edit_tax'];
  $stmt = $pdo->prepare("UPDATE deductions SET  Personal_Income_Tax = :edit_tax  WHERE user_id = :id "); 
  $stmt->execute(['edit_tax' => $edit_tax,
                  'id' => $ID]); 
}
if( isset($_POST['edit_loan'])) {
  $edit_loan = $_POST['edit_loan'];
  $stmt = $pdo->prepare("UPDATE deductions SET  Loan_Repayments = :edit_loan WHERE user_id = :user_id "); 
  $stmt->execute([
        'edit_loan' => $edit_loan,
        'user_id' => $ID
  ]);

}
if ( isset($_POST['edit_pesion'])) {
  $edit_pesion = $_POST['edit_pesion'];
  $stmt = $pdo->prepare("UPDATE deductions SET  Pension_Contributions = :edit_pesion WHERE user_id = :id ");
  $stmt->execute([
    'edit_pesion' => $edit_pesion,
    'id' => $ID
]);

}
if (isset($_POST['edit_health'])) {
  $edit_health = $_POST['edit_health'];
  $stmt = $pdo->prepare("UPDATE deductions SET  National_Health_Insurance_Scheme = :edit_health WHERE user_id = :id ");
  $stmt->execute([
    'edit_health' => $edit_health,
    'id' => $ID
]);

}
if ( isset($_POST['edit_deduction'])) {
  $edit_deduction = $_POST['edit_deduction'];
  $stmt = $pdo->prepare("UPDATE deductions SET Other_Deductions = :edit_deduction WHERE user_id = :id ");  
  $stmt->execute([
    'edit_deduction' => $edit_deduction,
    'id' => $ID
]);    
   
       
}

// Earnings

if (isset($_POST['edit_salaryBasic'])) {
$edit_salaryBasic = $_POST['edit_salaryBasic'];
  $stmt = $pdo->prepare("UPDATE earnings SET  Basic_Salary = :edit_salaryBasic WHERE user_id = :id "); 
  $stmt->execute([
    'edit_salaryBasic' => $edit_salaryBasic,
    'id' => $ID
]);
 
}
if( isset($_POST['edit_House_Rent_Allowance'])) {
  $edit_House_Rent_Allowance = $_POST['edit_House_Rent_Allowance'];
  $stmt = $pdo->prepare("UPDATE earnings SET  House_Rent_Allowance = :edit_House_Rent_Allowance WHERE user_id = :id ");
  $stmt->execute([
    'edit_House_Rent_Allowance' => $edit_House_Rent_Allowance,
    'id' => $ID
]);

}
if ( isset($_POST['edit_Conveyance'])) {
  $edit_Conveyance = $_POST['edit_Conveyance'];
  $stmt = $pdo->prepare("UPDATE earnings SET  Conveyance = :edit_Conveyance WHERE user_id = :id "); 
  $stmt->execute([
    'edit_Conveyance' => $edit_Conveyance,
    'id' => $ID
]);

}
if (isset($_POST['edit_OtherAllowance'])) {
  $edit_OtherAllowance = $_POST['edit_OtherAllowance'];
  $stmt = $pdo->prepare("UPDATE earnings SET  Other_Allowance = :edit_OtherAllowance WHERE user_id = :id ");  
  $stmt->execute([
    'edit_OtherAllowance' => $edit_OtherAllowance,
    'id' => $ID
]);    

}


// office adrress
if (isset($_POST['office_address'])){
  $office_address = $_POST['office_address'];
  $stmt = $pdo->prepare("UPDATE customer SET company_address = :office_address WHERE subcriber = :companyName ");
  $stmt->execute([
    'office_address' => $office_address,
    'companyName' => $companyName
]);

}



 $query = $pdo->prepare("SELECT * FROM customer WHERE subcriber = :subcriber");  
$query->execute(['subcriber' => $companyName]);
$res = $query->fetch(PDO::FETCH_ASSOC);
$location = $res['company_address'];



if (isset($_POST['submit'])) {
  

   $tax = $_POST['tax'];
   $loan = $_POST['loan'];
   $pension = $_POST['pension'];
   $health_insurance = $_POST['health_insurance'];
   $other_deduction = $_POST['other_deduction'];
//   $result = $_POST['result'];


// if (userID_exists($ID,$date)) {
// }else{
   $stmt = $pdo->prepare("
    INSERT INTO deductions (
        user_id,
        Personal_Income_Tax,
        Loan_Repayments,
        Pension_Contributions,
        National_Health_Insurance_Scheme,
        Other_Deductions,
        deduction_date
    ) VALUES (
        :user_id,
        :tax,
        :loan,
        :pension,
        :health_insurance,
        :other_deduction,
        :deduction_date
    )
");

$stmt->execute([
    'user_id' => $ID,
    'tax' => $tax,
    'loan' => $loan,
    'pension' => $pension,
    'health_insurance' => $health_insurance,
    'other_deduction' => $other_deduction,
    'deduction_date' => $date
]);
if ($stmt->rowCount() > 0) {
    echo "✅ Deduction record inserted successfully.";
} else {
    echo "⚠️ Insert failed or no data affected.";
}


// }

}



 $que = $pdo->prepare("SELECT * FROM deductions WHERE user_id = :userid");  
$que->execute(['userid' => $ID]);
$results = $que->fetch(PDO::FETCH_ASSOC);

if(!empty($results)){
  
  $Personal_Income_Tax = $results['Personal_Income_Tax']; 
  $Loan_Repayments = $results['Loan_Repayments']; 
  $Pension_Contributions = $results['Pension_Contributions']; 
  $National_Health_Insurance_Scheme = $results['National_Health_Insurance_Scheme']; 
  $Other_Deductions = $results['Other_Deductions']; 

$total_deduction = $Personal_Income_Tax + $Loan_Repayments + $Pension_Contributions + $National_Health_Insurance_Scheme + $Other_Deductions;

}

if(isset($_POST['earnings'])){
   $salary = $_POST['salary'];
   $HRA = $_POST['HRA'];
   $conveyance = $_POST['conveyance'];
   $other_allowance = $_POST['other_allowance'];
 
    
     $stmt = $pdo->prepare("
    INSERT INTO earnings (
        user_id,
        Basic_Salary,
        House_Rent_Allowance,
        Conveyance,
        Other_Allowance,
        allowance_date
    ) VALUES (
        :user_id,
        :salary,
        :HRA,
        :conveyance,
        :other_allowance,
        :other_deduction,
        :deduction_date
    )
");

$stmt->execute([
    'user_id' => $ID,
    'salary' => $salary,
    'HRA' => $HRA,
    'conveyance' => $conveyance,
    'other_allowance' => $other_allowance,
    'allowance_date' => $date
]);
if ($stmt->rowCount() > 0) {
    echo "✅ Deduction record inserted successfully.";
} else {
    echo "⚠️ Insert failed or no data affected.";
}

}

 $query = $pdo->prepare("SELECT * FROM earnings WHERE user_id =  :user_id");  
$query->execute(['user_id' => $ID]);
$result = $query->fetch(PDO::FETCH_ASSOC);

  if(!empty($result)){
  $Basic_Salary = $result['Basic_Salary']; 
  $House_Rent_Allowance = $result['House_Rent_Allowance']; 
  $Conveyance = $result['Conveyance']; 
  $Other_Allowance = $result['Other_Allowance']; 

  $total_earnings = $Basic_Salary + $House_Rent_Allowance + $Conveyance + $Other_Allowance;
}     
               
 $dayweek = $pdo->prepare("SELECT Count(*) FROM attendance WHERE status_day != :status_sun AND status_day != :status_sat AND status_month = :status_month AND updated = '1' AND userid = :userid "); 
  $dayweek->execute(['status_sun' => $sunday,
                    'status_sat' => $saturday,
                    'status_month' => $month, 
                    'userid' => $ID ]);
$Scount = $dayweek->fetchColumn();                    


$previous_month = date('Y-m-d', strtotime('first day of last month'));
$year = date('Y'); // Change this to the desired year
$date = date('Y-m-d',strtotime('last day of last month'));
$startDate = new DateTime("$previous_month"); // Create a DateTime object for January 1st of the year
$endDate = new DateTime("$date"); // Create a DateTime object for December 31st of the year
$interval = new DateInterval('P1D'); // Create a DateInterval object representing one day
$period = new DatePeriod($startDate, $interval, $endDate); // Create a DatePeriod object representing all days in the year

$weekdays = 0;

foreach ($period as $date) {
  
  $dayOfWeek = $date->format('w'); // Get the day of the week (0: Sunday, 6: Saturday)
 
  if ($dayOfWeek != 0 && $dayOfWeek != 6) { // If it's a Sunday
    $weekdays++; // Increment the counter
  }
}
 ?>


  <div class="page-wrapper">
            <div class="content">
                <div class="row">

                    <div class="col-sm-5 col-4">
                        <h4 class="page-title" >Payslip</h4>
                    </div>
                    <div class="col-sm-7 col-8 text-right m-b-30">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-white">
                            <a href="payslipExport?id=<?php echo $ID; ?>" id="export-to-excel">CSV</a></button>
                            <a href="payslipPDF?id=<?php echo $ID; ?>" id="export-to-excel"><button class="btn btn-white">PDF</a></button>
                            <button class="btn btn-white" onclick="printPage()"><i class="fa fa-print fa-lg"></i> Print</button>
                        </div>
                    </div>
                </div>
                <div class="row">

                    <div class="col-md-12">
                        <div class="card-box">
                                                
                            <h4 class="payslip-title">Payslip for the month  
                            
                            <?php
                            
                            if(!empty($row['salary_date'])){
                            $dates = 'of' . " " . date('F, Y', strtotime($row['salary_date']));  echo $dates; } ?>   
                                
                             </h4>
                            <div class="row">
                                <div class="col-sm-6 m-b-20 ">
                                  <a data-toggle="modal" class="hover-container" data-target="#address" href="" >
                                    <img src="assets/img/logo-dark.png" class="inv-logo" alt="">
                                    <ul class="list-unstyled mb-0">
                                        <li><?php echo $companyName; ?></li>
                                        <li><?php
                                        $words = explode(' ', $location);
                                        $midpoint = ceil(count($words) / 2);
                                        $row1 = array_slice($words, 0, $midpoint);
                                        $row2 = array_slice($words, $midpoint);

                                        $row1_text = implode(' ', $row1);
                                        $row2_text = implode(' ', $row2);

                                         echo $row1_text.','; ?></li>
                                        <li><?php echo $row2_text . '.';
                                         ?></li>
                                                  </ul>
                              <div class="hover-content">
                                  Click To Edit Office Address
                              </div>
                              </a>
                                </div>

          

                                <div class="col-sm-6 m-b-20">
                                    <div class="invoice-details">
                                        <h3 class="text-uppercase">Payslip #49029 </h3>
                                        <ul class="list-unstyled">
                                            <li>Salary Month: <span><?php if(!empty($dates)){ echo $dates; }  ?></span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>




                            <div class="row">
                                <div class="col-lg-12 m-b-20">
                                    <ul class="list-unstyled">
                                        <li>
            
                                            <h5 class="mb-0"><strong><?php 
                                              echo ucwords($row['firstname'] . ' ' . $row['lastname']);
                                            ?></strong></h5></li>
                                        <li><span><?php echo ucwords($row['role']); ?></span></li>
                                        <li><?php echo "FT-000". $row['ID']; ?></li>
                                        <li>Number Of Days Present: <?php echo $Scount ?> <small>Out Of</small> <?php echo $weekdays . '<span style="font-size: 13px"> Working Days </span>' ?></li>
                                            <?php $date = date('F j, Y', strtotime($row['salary_date'])); ?>   
                                        <li>Salary Date: <?php if($date != "January 1, 1970"){echo $date;} ?></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div>
                            <a href="" data-toggle="modal" data-target="#Earnings" class=" float-right "><i class="fa fa-plus"></i> Add Slip</a>
                                        <h4 class="m-b-10"><strong>Earnings</strong></h4>
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td><strong>Basic Salary</strong> <span class="hover-container float-right"><a data-toggle="modal" data-target="#salaryBasic" href="">&#8358;<?php 
                                                      $_SESSION['edited'] = 'Basic Salary';


                                                 
                                                   if (isset($result['user_id'])) {                                                   
                                                     if(empty($Basic_Salary))
                                                     {
                                                      echo "0";
                                                    }else{
                                                      echo $Basic_Salary;
                                                    } 
                                                    ?></a>
                                                      <div class="hover-content">
                                                        Click To Edit Basic Salary
                                                      </div>
                                                    <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit Basic Salary
                                                      </div>
                                                  <?php } ?>
                                                  </span>
                                                </td>

                                                </tr>
<div class="modal fade" id="salaryBasic" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_salaryBasic" class="form-control" placeholder="&#8358;<?php  if(!empty($Basic_Salary)){echo $Basic_Salary;} ?>" value="" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>

            </div>
            </form>

          </div>
        </div>
      </div>
                                                <tr>
                                                    <td><strong>House Rent Allowance (H.R.A.)</strong> <span class="hover-container float-right"><a data-toggle="modal" data-target="#House_Rent_Allowance" href="">&#8358;
                    <?php 
                    $_SESSION['edited'] = 'House Rent Allowance (H.R.A.)';
                if (isset($row['ID'])){if(!empty($House_Rent_Allowance)){
                    echo $House_Rent_Allowance;}else{echo "0";} ?></a>
                            <div class="hover-content">
                                Click To Edit (H.R.A.)
                            </div>
                                <?php  }else{
                                    echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit  (H.R.A.)
                                                      </div>
                                                  <?php } ?>
                                                  </span></td>
                                                </tr>
<div class="modal fade" id="House_Rent_Allowance" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_House_Rent_Allowance" class="form-control" placeholder="&#8358;<?php   if(!empty($House_Rent_Allowance)){ echo $House_Rent_Allowance;} ?>" value="" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>

            </div>
            </form>
      
          </div>
        </div>
      </div>
                                                <tr>
                                                    <td><strong>Conveyance</strong> <span class="hover-container float-right"><a data-toggle="modal" data-target="#Conveyance" href="">&#8358;<?php 
                                                      $_SESSION['edited'] = 'Conveyance';
                                                    if(isset($row['ID'])){
                                                      if(empty($Conveyance))
                                                     {
                                                      echo "0";
                                                    }else{
                                                      echo $Conveyance;
                                                    } ?></a>
                                                            <div class="hover-content">
                                                              Click To Edit Conveyance
                                                            </div>
                                                       <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit Conveyance
                                                      </div>
                                                  <?php } ?>         

                                                  </span></td>
                                                </tr>

<div class="modal fade" id="Conveyance" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_Conveyance" class="form-control" placeholder="&#8358;<?php   if(!empty($Conveyance)){ echo $Conveyance;} ?>" value="" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>

            </div>
            </form>
      
          </div>
        </div>
      </div>
                                                <tr>
                                                    <td><strong>Other Allowance</strong> <span class="hover-container float-right"><a data-toggle="modal" data-target="#OtherAllowance" href="">&#8358;<?php 
                                                      $_SESSION['edited'] = 'Other Allowance';
                                                    if(isset($row['ID'])){
                                                      if(empty($Other_Allowance))
                                                     {
                                                      echo "0";
                                                    }else{
                                                      echo $Other_Allowance;
                                                    } ?></a>
                                                            <div class="hover-content">
                                                              Click To Edit Other Allowance
                                                            </div>
                                                        <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit Other Allowance
                                                      </div>
                                                  <?php } ?>          
                                                  </span></td>
                                                </tr>


<div class="modal fade" id="OtherAllowance" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_OtherAllowance" class="form-control" placeholder="&#8358;<?php   if(!empty($Other_Allowance)){ echo $Other_Allowance; } ?>" value="" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>

            </div>
            </form>
      
          </div>
        </div>
      </div>
      <tr>
          <td><strong>Total Earnings:</strong> <span class="float-right" style="text-decoration: underline;">&#8358;<?php 
          if (isset($total_earnings)) {
            echo $total_earnings;
          }else{
            echo "0";
          }
           ?>
          
        </span></td>
      </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

      <div class="modal fade" id="Earnings" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Enter Earnings</b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
                    <label>Basic Salary:</label>
                    <input type="number" name="salary" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                <div class="form-group">
                    <label>House Rent Allowance (H.R.A.):</label>
                    <input type="number" name="HRA" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                <div class="form-group">
                    <label>Conveyance:</label>
                    <input type="number" name="conveyance" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                <div class="form-group">
                    <label>Other Allowance:</label>
                    <input type="number" name="other_allowance" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="earnings" class="btn btn-primary" value="Submit">
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
                                <div class="col-sm-6">
                                    <div>

                            <a href="" data-toggle="modal" data-target="#Deduct" class=" float-right "><i class="fa fa-plus"></i> Add Slip</a>

                                        <h4 class="m-b-10"><strong>Deductions</strong></h4>

                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td><strong>Personal Income Tax (PAYE)</strong>  

                                                      <span  class="hover-container float-right"><a data-toggle="modal" data-target="#Tax" href="">&#8358;<?php 
                                                      $_SESSION['edited'] = 'Personal Income Tax (PAYE)';
                                                    if(isset($results['user_id'])){
                                                      if(empty($Personal_Income_Tax))
                                                     {
                                                      echo "0";
                                                    }else{
                                                      echo $Personal_Income_Tax;
                                                    } ?></a>
                                                            <div class="hover-content">
                                                              Click To Edit (PAYE)
                                                            </div>
                                                       <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit (PAYE)
                                                      </div>
                                                  <?php } ?>                  
                                                  </span></td>
                                                </tr>

      <div class="modal fade" id="Tax" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_tax" class="form-control" placeholder="&#8358;<?php  if(!empty($Personal_Income_Tax)){ echo $Personal_Income_Tax;} ?>" value="" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>
              

            </div>
            </form>      
          </div>
        </div>
      </div>

                                                <tr>
                                                    <td><strong>Loan Repayments</strong> <span class="hover-container float-right"> <a data-toggle="modal" data-target="#Loan" href=""> &#8358;<?php 
                                                    $_SESSION['edited'] = 'Loan Repayments';
                                                  if(isset($row['ID'])){
                                                    if(empty($Loan_Repayments))
                                                     {
                                                      echo "0";
                                                    }else{
                                                      echo $Loan_Repayments;
                                                    } ?></a>
                                                            <div class="hover-content">
                                                              Click To Edit (Loan Repayments)
                                                            </div>
                                                           <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit (Loan Repayments)
                                                      </div>
                                                  <?php } ?>        

                                                  </span></td>
                                                </tr>


      <div class="modal fade" id="Loan" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_loan" class="form-control" placeholder="&#8358;<?php if(!empty($Loan_Repayments)){ echo $Loan_Repayments;} ?>" value="<?php ?>" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>
              

            </div>
            </form>      
          </div>
        </div>
      </div>
                                                <tr>
                                                    <td><strong>Pension Contributions</strong> <span class="hover-container float-right"><a data-toggle="modal" data-target="#Pension" href="">&#8358;<?php
                                                    $_SESSION['edited'] = 'Pension Contributions';
                                                  if(isset($row['ID'])){
                                                     if(empty($Pension_Contributions))
                                                     {
                                                      echo "0";
                                                    }else{
                                                      echo $Pension_Contributions;
                                                    } ?></a>
                                                            <div class="hover-content">
                                                              Click To Edit (Pension Contributions)
                                                            </div>
                                                  <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit (Pension Contributions)
                                                      </div>
                                                  <?php } ?>        

                                                  </span></td>
                                                </tr>

<div class="modal fade" id="Pension" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_pesion" class="form-control" placeholder="&#8358;<?php if(!empty($Pension_Contributions)){ echo  $Pension_Contributions;} ?>" value="<?php ?>" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>
              

            </div>
            </form>      
          </div>
        </div>
      </div>
                                                <tr>
                                                    <td><strong>National Health Insurance Scheme (NHIS)</strong> <span class="hover-container float-right"><a data-toggle="modal" data-target="#National" href="">&#8358;<?php 
                                                    $_SESSION['edited'] = 'National Health Insurance Scheme (NHIS)';
                                                if(isset($row['ID'])){
                                                    if(empty($National_Health_Insurance_Scheme))
                                                     {
                                                      echo "0";
                                                    }else{
                                                      echo $National_Health_Insurance_Scheme;
                                                    } ?></a>
                                                            <div class="hover-content">
                                                              Click To Edit (NHIS)
                                                            </div>
                                                  <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit (NHIS)
                                                      </div>
                                                  <?php } ?> 
                                                  </span></td>
                                                </tr>  

<div class="modal fade" id="National" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_health" class="form-control" placeholder="&#8358;<?php if(!empty($National_Health_Insurance_Scheme)){ echo  $National_Health_Insurance_Scheme;} ?>" value="<?php ?>" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>
              

            </div>
            </form>      
          </div>
        </div>
      </div>
                                                <tr>
                                                    <td><strong>Other Deductions</strong> <span class="hover-container float-right"><a data-toggle="modal" data-target="#Deductions" href="">&#8358;<?php 
                                                    $_SESSION['edited'] = 'Other Deductions';
                                                if(isset($row['ID'])){
                                                    if(empty($Other_Deductions))
                                                     {
                                                      
                                                      echo "0";
                                                    }else{
                                                      echo $Other_Deductions;
                                                    } ?>
                                                      </a>
                                                            <div class="hover-content">
                                                              Click To Edit (Other Deductions)
                                                            </div>
                                                 <?php  }else{
                                                     echo "0";?>
                                                        <div class="hover-content">
                                                        Add Slip To Edit (Other Deductions)
                                                      </div>
                                                  <?php } ?> 
                                                    </span></td>
                                                </tr>
<div class="modal fade" id="Deductions" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo $_SESSION['edited'];?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo $_SESSION['edited'];  ?>:</label>
                    <input type="number" name="edit_deduction" class="form-control" placeholder="&#8358;<?php   if(!empty($Other_Deductions)){ echo $Other_Deductions;} ?>" value="<?php ?>" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>
             

            </div>
             </form>      
          </div>
        </div>
      </div>
                                                <tr>
                                                    <td><strong>Total Deductions:</strong> <span class="float-right" style="text-decoration: underline;"><strong>&#8358;<?php
                                                    if (isset($total_deduction)) {
                                                     echo $total_deduction;
                                                    }else{
                                                     echo "0"; 
                                                      }

                                                      ?></strong></span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <p><strong>Net Salary: &#8358;<?php 
                                    if(!isset($total_earnings)) {
                                     $total_earnings = 0; 
                                    }
                                    if (!isset($total_deduction)) {
                                     $total_deduction = 0; 
                                    }
                      $NetSalary = $total_earnings - $total_deduction;
                      if (isset($NetSalary)) {
                      $stmt = $pdo->prepare("UPDATE users SET salary = :salary WHERE ID = :id");
                            $stmt->execute(['salary' => $NetSalary,
                                        'id' => $ID]);}

                                    echo $NetSalary; ?></strong> 
                                    <?php if($NetSalary < 0) {
                                    }else{?>
                                    <?php $numbers = numberToWords($NetSalary); echo '('.$numbers .' ' . 'Naira Only'. ')';  ?> </p>
                                    <?php $_SESSION['numbers'] = $numbers;} ?>
                                </div> 
                             </div>
                        </div>
                    </div>
                </div>
            </div>




</div>


      <div class="modal fade" id="Deduct" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Enter Deductions</b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
                    <label>Personal Income Tax (PAYE):</label>
                    <input type="number" name="tax" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                <div class="form-group">
                    <label>Loan Repayments:</label>
                    <input type="number" name="loan" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                <div class="form-group">
                    <label>Pension Contributions:</label>
                    <input type="number" name="pension" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                <div class="form-group">
                    <label>National Health Insurance Scheme (NHIS):</label>
                    <input type="number" name="health_insurance" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

              <div class="form-group">
                    <label>Other Deductions:</label>
                    <input type="number" name="other_deduction" class="form-control" placeholder="&#8358;" value="<?php ?>" required="required">
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>



      <div class="modal fade" id="address" role="dialog">
        <div class="modal-dialog modal-sm">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header" style="padding:20px 50px;">
              <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
              <h3 align="center"><big><b>Edit <?php echo 'Office Address';?></b></big> </h3>
            </div>
            <div class="modal-body" style="padding:40px 50px;">

              <form class="form-horizontal" action="" name="form" method="post">
                <div class="form-group">
            
              <div class="form-group">
                    <label><?php echo 'Office Address';  ?>:</label>
                    <textarea type="text" name="office_address" class="form-control" required="required"></textarea>
                </div>

                
                
                <div class="form-group">
                    <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                </div>
              

            </div>
            </form>      
          </div>
        </div>
      </div>






    <div class="sidebar-overlay" data-reff=""></div>

<!-- JavaScript/jQuery code for AJAX request -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>


  $(document).ready(function(){
    $("#search").keypress(function(){
        var search = $("#search").val();
      $.ajax({
        type:'POST',
        url:'search.php',
        data:{
          name:$("#search").val(),

        },
        success:function(data){
          $("#output").html(data);
          $(".tilting").html('<a href="export?data='+ encodeURIComponent(search) +'" class="btn btn-primary"><i class="fa fa-upload"></i> Export Searched Query</a>');
          // $(".tilting").html("http://localhost/Office-Attendance/public/admin/export" + data);


        }
      });
    });
  });

</script>



    <script type="text/javascript">
$(document).ready(function(){

jQuery('#export-to-excel').bind('click', function(){

var target = $(this).attr('id');
// alert(target);
switch(target){
    case  'export-to-excel' :
    $('#hidden-type').val(target);
    $('#export-form').submit();
    break;
}

});
    });

</script>

    <script>
        function printPage() {
            window.print(); // This JavaScript function triggers the print action in the browser
        }
    </script>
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



