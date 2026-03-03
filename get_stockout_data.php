<?php
include 'backend/db.php'; // use your actual DB connection path

header('Content-Type: application/json');

// Fetch Raw Material Stock Out
$raw = [];
$rawResult = $conn->query("SELECT * FROM raw_stockout ORDER BY date DESC");
while ($row = $rawResult->fetch_assoc()) {
    $raw[] = $row;
}

// Fetch Product Stock Out
$product = [];
$productResult = $conn->query("SELECT * FROM product_stockout ORDER BY date DESC");
while ($row = $productResult->fetch_assoc()) {
    $product[] = $row;
}

echo json_encode([
    'raw_stockout' => $raw,
    'product_stockout' => $product
]);

$conn->close();
?>
