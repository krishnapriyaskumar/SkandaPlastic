<?php
include 'db.php';

$sql = "SELECT * FROM suppliers";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['supplier_id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['business_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['address']) . "</td>";
    echo "<td>" . htmlspecialchars($row['contact_no']) . "</td>";
    echo "<td>" . htmlspecialchars($row['state_code']) . "</td>";
    echo "<td>" . htmlspecialchars($row['gst_no']) . "</td>";
    echo '<td>
            <button class="btn btn-sm btn-warning editSupplier">Edit</button>
            <button class="btn btn-sm btn-danger deleteSupplier">Delete</button>
          </td>';
    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='8' class='text-center'>No suppliers found.</td></tr>";
}

$conn->close();
?>
