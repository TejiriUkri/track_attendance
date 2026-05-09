<?php
// Include configuration file
require_once("../resources/Config.php");

// Fetch user ID from GET
$userid = $_GET['id'];

// Queries for earnings and deductions
$query = "SELECT * FROM earnings WHERE user_id = '$userid'";
$dec_query = "SELECT * FROM deductions WHERE user_id = '$userid'";

// Perform queries
$result = $connection->query($query);
$dec_result = $connection->query($dec_query);

// CSV file path
$csvFilePath = "exported_data.csv";
$csvFile = fopen($csvFilePath, 'w');

// First header row for earnings
$headerRow1 = ["Basic Salary", "House Rent Allowance", "Conveyance", "Other Allowance", "Total Allowance", "Date Of Payment"];
fputcsv($csvFile, $headerRow1);

// Write earnings data
while ($row = $result->fetch_assoc()) {
    if (is_numeric($row['Basic_Salary'])) {
        $totalAllowance = $row['Basic_Salary'] + $row['House_Rent_Allowance'] + $row['Conveyance'] + $row['Other_Allowance'];
        fputcsv($csvFile, ['N' . $row['Basic_Salary'], 'N' . $row['House_Rent_Allowance'], 'N' . $row['Conveyance'], 'N' . $row['Other_Allowance'], 'N' . $totalAllowance, ' ' . $row['allowance_date']]);
    }
}

// Separator row
fputcsv($csvFile, []);

// Second header row for deductions
$headerRow2 = ["Personal_Income_Tax", "Loan_Repayments", "Pension_Contributions", "National_Health_Insurance_Scheme", "Other_Deductions", "Total Deductions", "Date Of Deduction"];
fputcsv($csvFile, $headerRow2);

// Write deductions data
while ($row = $dec_result->fetch_assoc()) {
    if (is_numeric($row['Personal_Income_Tax'])) {
        $totalDeduction = $row['Personal_Income_Tax'] + $row['Loan_Repayments'] + $row['Pension_Contributions'] + $row['National_Health_Insurance_Scheme'] + $row['Other_Deductions'];
        fputcsv($csvFile, ['N' . $row['Personal_Income_Tax'], 'N' . $row['Loan_Repayments'], 'N' . $row['Pension_Contributions'], 'N' . $row['National_Health_Insurance_Scheme'], 'N' . $row['Other_Deductions'], 'N' . $totalDeduction, ' ' . $row['deduction_date']]);
    }
}

// Close file and connection
fclose($csvFile);
$connection->close();

// Download headers
header('Content-Type: application/csv');
header('Content-Disposition: attachment; filename="' . $csvFilePath . '"');
readfile($csvFilePath);
?>