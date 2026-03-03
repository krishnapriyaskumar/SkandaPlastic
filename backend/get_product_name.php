<?php
include 'db.php'; // If this is inside 'backend/', make sure this file is inside 'backend' too

if (isset($_GET['product_code'])) {
    $code = $_GET['product_code'];

    $stmt = $conn->prepare("SELECT product_name FROM products WHERE product_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $stmt->bind_result($product_name);
    if ($stmt->fetch()) {
        echo $product_name;
    } else {
        echo "Product not found";
    }
    $stmt->close();
}
$conn->close();
?>
