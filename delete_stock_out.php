<?php
include 'backend/db.php';

$type = $_POST['type'] ?? '';
$id = $_POST['id'] ?? '';

if (!$type || !$id) {
    echo 'Invalid request.';
    exit;
}

$table = $type === 'raw' ? 'raw_stockout' : 'product_stockout';

$stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Deleted";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
