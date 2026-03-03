<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['supplierID'];
  $name = $_POST['supplierName'];
  $business = $_POST['supplierBusiness'];
  $address = $_POST['supplierAddress'];
  $contact = $_POST['supplierContact'];
  $stateCode = $_POST['supplierStateCode'];
  $gstNo = $_POST['supplierGSTNo'];

  $sql = "INSERT INTO suppliers (supplier_id, name, business_name, address, contact_no, state_code, gst_no)
          VALUES (?, ?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssssss", $id, $name, $business, $address, $contact, $stateCode, $gstNo);

  if ($stmt->execute()) {
    header("Location: ../inventory.php?success=supplier");
  } else {
    echo "Error: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}
?>
