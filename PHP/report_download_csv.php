<?php
include 'config.php';

// Apply filters for CSV too
$where = "1";
if (!empty($_GET['from']) && !empty($_GET['to'])) {
    $from = $_GET['from'];
    $to = $_GET['to'];
    $where .= " AND DATE(created_at) BETWEEN '$from' AND '$to'";
}
if (!empty($_GET['payment'])) {
    $payment = $_GET['payment'];
    $where .= " AND payment_method = '$payment'";
}

$query = "SELECT * FROM invoices WHERE $where ORDER BY id DESC";
$result = $conn->query($query);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Billing_invoices_report.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Date', 'Customer Name', 'Payment Method', 'Grand Total']);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['created_at'] ?? $row['date'],
            $row['customer_name'],
            $row['payment_method'],
            $row['grand_total']
        ]);
    }
}
fclose($output);
exit;
?>
