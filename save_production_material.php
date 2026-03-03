<?php
include 'db.php'; // DB connection

header('Content-Type: application/json');

// Get values from the form
$product_code = $_POST['product_code'];
$product_name = $_POST['product_name'];
$raw_codes = $_POST['raw_material_codes']; // array
$raw_names = $_POST['raw_material_names']; // array
$quantities = $_POST['quantities'];        // array
$sell_price = $_POST['sell_price'];
$remarks = $_POST['remarks'];

// Convert arrays to comma-separated strings
$raw_codes_str = implode(',', $raw_codes);
$raw_names_str = implode(',', $raw_names);
$quantities_str = implode(',', $quantities);

// SQL query
$sql = "INSERT INTO production_material_usage 
        (product_code, product_name, raw_material_codes, raw_material_names, quantities, sell_price, remarks)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

// Prepare statement
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("sssssss", 
        $product_code, 
        $product_name, 
        $raw_codes_str, 
        $raw_names_str, 
        $quantities_str, 
        $sell_price, 
        $remarks
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Production material usage saved successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Execution failed: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Statement preparation failed: " . $conn->error]);
}

$conn->close();
?>
