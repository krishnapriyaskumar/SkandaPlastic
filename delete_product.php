<?php
include 'backend/db.php';

if (isset($_GET['code'])) {
  $code = $_GET['code'];
  $stmt = $conn->prepare("DELETE FROM products WHERE product_code = ?");
  $stmt->bind_param("s", $code);

  if ($stmt->execute()) {
    echo "Product deleted successfully.";
  } else {
    echo "Failed to delete product.";
  }

  $stmt->close();
} else {
  echo "No product code provided.";
}

$conn->close();
?>
