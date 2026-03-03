<?php
// Database connection details
$host = "localhost";
$user = "root";
$password = "";
$dbname = "skanda_plastics"; // ✅ Change this to your actual DB name

// Connect to database
$conn = new mysqli($host, $user, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve and sanitize form data
$category_code = $_POST['category_code'] ?? '';
$category_name = $_POST['category_name'] ?? '';
$subcategory_code = $_POST['subcategory_code'] ?? '';
$subcategory_name = $_POST['subcategory_name'] ?? '';

// Basic validation
if (empty($category_code) || empty($category_name)) {
    die("Category Code and Category Name are required.");
}

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO material_categories (category_code, category_name, subcategory_code, subcategory_name) VALUES (?, ?, ?, ?)");

$stmt->bind_param("ssss", $category_code, $category_name, $subcategory_code, $subcategory_name);

// Execute the query
if ($stmt->execute()) {
    echo "Material category saved successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
header("Location: Production.php?success=1");
exit;
?>
