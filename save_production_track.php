<?php
include 'backend/db.php';
header('Content-Type: application/json');

$date = $_POST['date'];
$product_code = $_POST['product_code'];
$product_name = $_POST['product_name'];
$quantity = $_POST['quantity'];
$status = $_POST['status'];
$issue = $_POST['issue'];

$sql = "INSERT INTO production_track (date, product_code, product_name, quantity, status, issue)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssiss", $date, $product_code, $product_name, $quantity, $status, $issue);

if ($stmt->execute()) {
  echo json_encode([
    "success" => true,
    "record" => [
      "date" => $date,
      "product_code" => $product_code,
      "product_name" => $product_name,
      "quantity" => $quantity,
      "status" => $status,
      "issue" => $issue
    ]
  ]);
} else {
  echo json_encode(["success" => false]);
}
$conn->close();
header("Location: Production_track.php?success=1");
exit;
?>
