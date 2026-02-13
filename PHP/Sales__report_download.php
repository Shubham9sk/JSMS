<?php
include "config.php";

$type = $_GET['type'] ?? '';
if (!in_array($type, ['csv', 'pdf'])) {
    die("Invalid file type.");
}

$query = "SELECT id, customer_name, payment_method, subtotal, tax, grand_total, created_at FROM invoices ORDER BY created_at DESC";
$result = $conn->query($query);

if ($type === 'csv') {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=sales_report.csv");
    $output = fopen("php://output", "w");
    fputcsv($output, ['Invoice ID', 'Customer', 'Payment', 'Subtotal', 'Tax', 'Grand Total', 'Date']);
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

if ($type === 'pdf') {
    require('../fpdf/fpdf.php'); // Make sure you have fpdf library

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(190, 10, 'Sales Report - Jewellery', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(20, 10, 'ID', 1);
    $pdf->Cell(40, 10, 'Customer', 1);
    $pdf->Cell(25, 10, 'Payment', 1);
    $pdf->Cell(25, 10, 'Subtotal', 1);
    $pdf->Cell(20, 10, 'Tax', 1);
    $pdf->Cell(30, 10, 'Grand Total', 1);
    $pdf->Cell(30, 10, 'Date', 1);
    $pdf->Ln();

    $pdf->SetFont('Arial', '', 9);
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(20, 8, $row['id'], 1);
        $pdf->Cell(40, 8, $row['customer_name'], 1);
        $pdf->Cell(25, 8, $row['payment_method'], 1);
        $pdf->Cell(25, 8, $row['subtotal'], 1);
        $pdf->Cell(20, 8, $row['tax'], 1);
        $pdf->Cell(30, 8, $row['grand_total'], 1);
        $pdf->Cell(30, 8, date('d-m-Y', strtotime($row['created_at'])), 1);
        $pdf->Ln();
    }

    $pdf->Output();
    exit;
}
?>
