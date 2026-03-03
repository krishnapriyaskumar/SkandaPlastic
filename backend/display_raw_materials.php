<?php
include 'db.php';

$sql = "SELECT * FROM raw_materials";
$result = $conn->query($sql);
$counter = 1;

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $counter++ . "</td>";
    echo "<td>" . htmlspecialchars($row['category']) . "</td>";
    echo "<td>" . htmlspecialchars($row['subcategory']) . "</td>";
    echo "<td>" . htmlspecialchars($row['material_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['supplier']) . "</td>";
    echo '<td>
            <button class="btn btn-sm btn-warning editRaw">Edit</button>
            <button class="btn btn-sm btn-danger deleteRaw">Delete</button>
          </td>';
    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='6' class='text-center'>No raw materials found.</td></tr>";
}

$conn->close();
?>
