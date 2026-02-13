<?php
include "config.php";

$result = $conn->query("SELECT category, COUNT(*) as count FROM products GROUP BY category");

$labels = [];
$counts = [];
while ($row = $result->fetch_assoc()) {
    $labels[] = $row['category'];
    $counts[] = $row['count'];
}

echo json_encode(["labels" => $labels, "counts" => $counts]);
?>
