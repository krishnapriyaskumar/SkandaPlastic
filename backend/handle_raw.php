<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $category = $_POST['rawCategory'];
  $subcategory = $_POST['rawSubcategory'];
  $name = $_POST['rawMaterialName'];
  $supplier = $_POST['rawSupplier'];

  $sql = "INSERT INTO raw_materials (category, subcategory, material_name, supplier)
          VALUES (?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssss", $category, $subcategory, $name, $supplier);

  if ($stmt->execute()) {
    header("Location: ../inventory.php?success=raw");
  } else {
    echo "Error: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}
?>
