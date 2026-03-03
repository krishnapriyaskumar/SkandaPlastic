<?php
// Database connection settings
$host = "localhost";
$user = "root";
$password = "";
$dbname = "skanda_plastics"; // 🔁 Replace with your actual database name

// Create DB connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get and sanitize POST data
$production_date = $_POST['date'] ?? null;
$product_code = $_POST['product_code'] ?? '';
$product_name = $_POST['product_name'] ?? '';
$quantity = $_POST['quantity'] ?? 0;
$status = $_POST['status'] ?? '';
$issue = $_POST['issue'] ?? '';

// Validate required fields
if (empty($production_date) || empty($product_code) || empty($product_name) || empty($quantity) || empty($status)) {
    die("All fields except 'Issue' are required.");
}

// Prepare and bind SQL insert
$stmt = $conn->prepare("INSERT INTO product_production (production_date, product_code, product_name, quantity, status, issue) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssiss", $production_date, $product_code, $product_name, $quantity, $status, $issue);

// Execute and check result
if ($stmt->execute()) {
    echo "Production data saved successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
header("Location: Production_track.php?success=1");
exit;
?>
