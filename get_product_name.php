<?php
include 'backend/db.php';
$code = $_GET['code'] ?? '';
$type = $_GET['type'] ?? '';

if ($type === 'product') {
  $stmt = $conn->prepare("SELECT product_name FROM product_stockin WHERE product_code = ?");
} else {
  $stmt = $conn->prepare("SELECT raw_material FROM raw_stockin WHERE raw_code = ?");
}
$stmt->bind_param("s", $code);
$stmt->execute();
$stmt->bind_result($name);
$stmt->fetch();
echo $name ?? '';
$stmt->close();
$conn->close();
