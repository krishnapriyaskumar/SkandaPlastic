<?php
include 'backend/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type']; // 'raw' or 'product'

    if ($type === 'raw') {
        $date = $_POST['date'];
        $raw_code = $_POST['code'];
        $raw_name = $_POST['name'];
        $quantity = intval($_POST['quantity']);
        $issued_to = $_POST['issuedTo'];

        $stmt = $conn->prepare("INSERT INTO raw_stockout (date, raw_code, raw_material, quantity, issued_to) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $date, $raw_code, $raw_name, $quantity, $issued_to);
    } elseif ($type === 'product') {
        $date = $_POST['date'];
        $product_code = $_POST['code'];
        $product_name = $_POST['name'];
        $quantity = intval($_POST['quantity']);
        $issued_to = $_POST['issuedTo'];

        $stmt = $conn->prepare("INSERT INTO product_stockout (date, product_code, product_name, quantity, issued_to) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $date, $product_code, $product_name, $quantity, $issued_to);
    } else {
        echo "Invalid type";
        exit;
    }

    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "DB Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
