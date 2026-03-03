<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $category = $_POST['productCategory'];
  $subcategory = $_POST['productSubcategory'];
  $code = $_POST['productCode'];
  $name = $_POST['productName'];

  // Check if the product code already exists
  $check = $conn->prepare("SELECT product_code FROM products WHERE product_code = ?");
  $check->bind_param("s", $code);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    // Update existing product
    $sql = "UPDATE products SET category = ?, subcategory = ?, product_name = ? WHERE product_code = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $category, $subcategory, $name, $code);
  } else {
    // Insert new product
    $sql = "INSERT INTO products (category, subcategory, product_code, product_name) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $category, $subcategory, $code, $name);
  }

  if ($stmt->execute()) {
    header("Location: ../inventory.php?success=product");
    exit();
  } else {
    echo "Error: " . $conn->error;
  }

  $stmt->close();
  $check->close();
  $conn->close();
}
?>
