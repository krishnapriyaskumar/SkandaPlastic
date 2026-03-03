<?php
// Database connection settings
$host = "localhost";
$user = "root";
$password = "";
$dbname = "skanda_plastics"; // ✅ Change this to your database name

// Create DB connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$category_code = $_POST['category_code'] ?? '';
$category_name = $_POST['category_name'] ?? '';
$subcategory_code = $_POST['subcategory_code'] ?? '';
$subcategory_name = $_POST['subcategory_name'] ?? '';

// Basic validation
if (empty($category_code) || empty($category_name)) {
    die("Category Code and Category Name are required.");
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO product_category (category_code, category_name, subcategory_code, subcategory_name) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $category_code, $category_name, $subcategory_code, $subcategory_name);

// Execute
if ($stmt->execute()) {
    echo "Product category saved successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
header("Location: Production.php?success=1");
exit;
?>
