<?php
include 'backend/db.php'; // Your DB connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // RAW MATERIAL STOCK IN
    if (isset($_POST['stockType']) && $_POST['stockType'] === 'raw') {
        $date = $_POST['date'];
        $code = $_POST['code'];
        $material = $_POST['material'];
        $qty = $_POST['quantity'];
        $supplier = $_POST['supplier'];

        $stmt = $conn->prepare("INSERT INTO raw_stockin (date, raw_code, raw_material, quantity, supplier) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $date, $code, $material, $qty, $supplier);
        if ($stmt->execute()) {
            echo "Raw material stock saved.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();

    // PRODUCT STOCK IN
    } elseif (isset($_POST['stockType']) && $_POST['stockType'] === 'product') {
        $date = $_POST['date'];
        $code = $_POST['code'];
        $name = $_POST['name'];
        $qty = $_POST['quantity'];
        $batch = $_POST['batch'];

        $stmt = $conn->prepare("INSERT INTO product_stockin (date, product_code, product_name, quantity, batch) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $date, $code, $name, $qty, $batch);
        if ($stmt->execute()) {
            echo "Product stock saved.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>
