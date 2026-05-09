<?php
session_start();

require_once('fpdf/fpdf.php');


$subcriber_id = $_SESSION['subcriber_id'];
$customer = $_SESSION['subcriber'];
$amount = $_SESSION['amount'];
$currentTimeStamp = $_SESSION['currentTimeStamp'];

$pdf = new FPDF();

    // Set document information
$pdf->SetCreator('Paystack');
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Paystack Transactions');
$pdf->SetSubject('Transactions');
$pdf->SetKeywords('Paystack, transactions');

    // Add a page
    $pdf->AddPage();

    // Example: Populate the PDF with transaction details
    $pdf->SetFont('helvetica', '', 15);
    $pdf->Cell(0, 20, "Transaction ID: " . $subcriber_id, 0, 2);
    $pdf->Cell(0, 20, "Amount: " . ($amount / 100) . " " . 'NGN', 0, 2);
    $pdf->Cell(0, 20, "Customer: " . $customer, 0, 2);
    $pdf->Cell(0, 20, "Date: " . $currentTimeStamp, 0, 2);
    // Add more transaction details as needed

    // Close and output the PDF
    $pdf->Output('payment_receipt.pdf', 'D');


