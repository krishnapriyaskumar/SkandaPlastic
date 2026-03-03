<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "skanda_plastics"; // <- Change this to your actual DB name

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product info
$product_code = $_POST['product_code'] ?? '';
$product_name = $_POST['product_name'] ?? '';
$sell_price = $_POST['sell_price'] ?? 0;
$remarks = $_POST['remarks'] ?? '';

// Get arrays
$material_codes = $_POST['raw_material_codes'] ?? [];
$material_names = $_POST['raw_material_names'] ?? [];
$quantities = $_POST['quantities'] ?? [];

// Validate that arrays have the same length
if (count($material_codes) !== count($material_names) || count($material_codes) !== count($quantities)) {
    die("Mismatch in raw material array lengths.");
}

// Prepare statement
$stmt = $conn->prepare("INSERT INTO product_material_usage 
    (product_code, product_name, material_code, material_name, quantity, sell_price, remarks) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters (must bind by reference in the loop)
$stmt->bind_param("ssssdds", $product_code, $product_name, $material_code, $material_name, $quantity, $sell_price, $remarks);

// Loop and execute
for ($i = 0; $i < count($material_codes); $i++) {
    $material_code = trim($material_codes[$i]);
    $material_name = trim($material_names[$i]);
    $quantity = floatval($quantities[$i]);

    // Skip empty rows
    if (empty($material_code) && empty($material_name)) {
        continue;
    }

    if (!$stmt->execute()) {
        echo "Error inserting row $i: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();

header("Location: Production.php?success=1");
exit;
?>
