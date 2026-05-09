<?php
// Include configuration file
require_once("../resources/Config.php");

// Fetch user ID from GET
$userid = $_GET['id'];

// Fetch user data
$userQuery = $connection->query("SELECT * FROM users WHERE ID = '$userid'");
$userRow = $userQuery->fetch_assoc();
$companyName = $userRow['companyName'];
$name = $userRow['firstname'] . ' ' . $userRow['lastname'];
$role = $userRow['role'];
$month = date('F', strtotime($userRow['salary_date']));

// Fetch earnings data
$earningsQuery = $connection->query("SELECT * FROM earnings WHERE user_id = '$userid'");
$earningsRow = $earningsQuery->fetch_assoc();

// Fetch deductions data
$deductionsQuery = $connection->query("SELECT * FROM deductions WHERE user_id = '$userid'");
$deductionsRow = $deductionsQuery->fetch_assoc();

// Fetch customer data
$customerQuery = $connection->query("SELECT * FROM customer WHERE subcriber = '$companyName'");
$customerRow = $customerQuery->fetch_assoc();
$location = $customerRow['company_address'];

// Split location into two rows
$words = explode(' ', $location);
$midpoint = ceil(count($words) / 2);
$row1 = array_slice($words, 0, $midpoint);
$row2 = array_slice($words, $midpoint);
$row1_text = implode(' ', $row1);
$row2_text = implode(' ', $row2);

// Count weekdays in the previous month
$previous_month = date('Y-m-d', strtotime('first day of last month'));
$date = date('Y-m-d', strtotime('last day of last month'));
$startDate = new DateTime($previous_month);
$endDate = new DateTime($date);
$interval = new DateInterval('P1D');
$period = new DatePeriod($startDate, $interval, $endDate->modify('+1 day'));
$weekdays = 0;
foreach ($period as $dt) {
    $dayOfWeek = $dt->format('N');
    if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
        $weekdays++;
    }
}

// Fetch attendance count for the month
$dayweek = mysqli_query($connection, "SELECT * FROM attendance WHERE status_day != 'Sunday' AND status_day != 'Saturday' AND status_month = '$month' AND updated = '1' AND userid = '$userid'");
$Scount = mysqli_num_rows($dayweek);

// Require FPDF library
require('fpdf.php');

// Create PDF object
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Set font and add content
$pdf->SetFont('Arial', 'B', 18);
$pdf->Text(12, 20, $companyName);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Text(12, 30, $row1_text);
$pdf->Text(12, 40, $row2_text);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Text(12, 60, 'Payslip for the month of ' . $month . ', ' . date('Y'));
$pdf->SetFont('Arial', '', 12);
$pdf->Text(12, 80, 'Employee Name: ' . $name);
$pdf->Text(12, 90, 'Designation: ' . $role);
$pdf->Text(12, 100, 'Days Worked: ' . $Scount . ' / ' . $weekdays);

// Earnings and Deductions Table
$pdf->SetY(110);
$pdf->SetX(12);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(90, 11, 'Earnings', 1);
$pdf->SetX(110);
$pdf->Cell(90, 11, 'Deductions', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
$pdf->SetY(121);
$pdf->SetX(12);
$pdf->Cell(90, 11, 'Basic Salary', 1);
$pdf->Text(84, 128.4, 'N' . $earningsRow["Basic_Salary"]);
$pdf->SetX(110);
$pdf->Cell(90, 11, 'Personal Income Tax', 1);
$pdf->Text(183, 128.4, 'N' . $deductionsRow["Personal_Income_Tax"]);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
$pdf->SetY(132);
$pdf->SetX(12);
$pdf->Cell(90, 11, 'House Rent Allowance', 1);
$pdf->Text(84, 138.4, 'N' . $earningsRow["House_Rent_Allowance"]);
$pdf->SetX(110);
$pdf->Cell(90, 11, 'Loan Repayments', 1);
$pdf->Text(183, 138.4, 'N' . $deductionsRow["Loan_Repayments"]);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
$pdf->SetY(143);
$pdf->SetX(12);
$pdf->Cell(90, 11, 'Conveyance', 1);
$pdf->Text(84, 150, 'N' . $earningsRow["Conveyance"]);
$pdf->SetX(110);
$pdf->Cell(90, 11, 'Pension Contributions', 1);
$pdf->Text(183, 150, 'N' . $deductionsRow["Pension_Contributions"]);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
$pdf->SetY(154);
$pdf->SetX(12);
$pdf->Cell(90, 11, 'Other Allowance', 1);
$pdf->Text(84, 161, 'N' . $earningsRow["Other_Allowance"]);
$pdf->SetX(110);
$pdf->Cell(90, 11, 'National Health Insurance Scheme', 1);
$pdf->Text(183, 161, 'N' . $deductionsRow["National_Health_Insurance_Scheme"]);
$pdf->Ln();

$Totalallowance = $earningsRow["Basic_Salary"] + $earningsRow["House_Rent_Allowance"] + $earningsRow["Conveyance"] + $earningsRow["Other_Allowance"];
$Totaldeduction = $deductionsRow["Personal_Income_Tax"] + $deductionsRow["Loan_Repayments"] + $deductionsRow["Pension_Contributions"] + $deductionsRow["National_Health_Insurance_Scheme"] + $deductionsRow["Other_Deductions"];
$pdf->SetFont('Arial', '', 12);
$pdf->SetY(165);
$pdf->SetX(12);
$pdf->Cell(90, 11, 'Total', 1);
$pdf->Text(84, 172, 'N' . $Totalallowance);
$pdf->SetX(110);
$pdf->Cell(90, 11, 'Other Deductions', 1);
$pdf->Text(183, 172, 'N' . $deductionsRow["Other_Deductions"]);
$pdf->SetY(176);
$pdf->SetX(110);
$pdf->Cell(90, 11, 'Total', 1);
$pdf->Text(183, 183, 'N' . $Totaldeduction);
$pdf->Ln();

$total = $Totalallowance - $Totaldeduction;
$pdf->SetFont('Arial', 'B', 12);
$pdf->Text(12, 210, 'Net Salary: ' . $total . ' (' . $_SESSION['numbers'] . ')');

// Output PDF
$pdf->Output('D', 'Payslip.pdf');
?>