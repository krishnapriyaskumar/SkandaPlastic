<?php
header('Content-Type: application/json');

// Include DB connection
include 'backend/db.php';

// Sanitize and collect POST data
$date = $_POST['date'] ?? '';
$invoiceNumber = $_POST['invoiceNumber'] ?? '';
$customerCategory = $_POST['customerCategory'] ?? '';
$name = $_POST['name'] ?? '';
$contact = $_POST['contact'] ?? '';
$email = $_POST['email'] ?? '';
$gstNumber = $_POST['gstNumber'] ?? '';
$address = $_POST['address'] ?? '';
$totalAmount = $_POST['totalAmount'] ?? '';
$products = json_decode($_POST['products'] ?? '[]', true);

// Basic validation
if (!$date || !$invoiceNumber || !$name || !$contact || empty($products)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

// Insert into `invoices` table
$stmt = $conn->prepare("INSERT INTO invoices (invoice_number, date, customer_category, name, contact, email, gst_number, address, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssd", $invoiceNumber, $date, $customerCategory, $name, $contact, $email, $gstNumber, $address, $totalAmount);
if (!$stmt->execute()) {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    exit;
}
// 🧠 Updated error handling
if (!$stmt->execute()) {
    echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . $stmt->error]);
    exit;
}
$invoiceId = $stmt->insert_id;
$stmt->close();

// Insert each product into `invoice_items` table
$itemStmt = $conn->prepare("INSERT INTO invoice_items (invoice_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
foreach ($products as $product) {
    $itemStmt->bind_param("isid", $invoiceId, $product['name'], $product['qty'], $product['price']);
    if (!$itemStmt->execute()) {
        echo json_encode(['status' => 'error', 'message' => $itemStmt->error]);
        exit;
    }
}
$itemStmt->close();
$conn->close();

// All good
echo json_encode(['status' => 'success']);
?>
