<?php
include 'db.php';

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
$counter = 1;

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $counter++ . "</td>";
    echo "<td>" . htmlspecialchars($row['category']) . "</td>";
    echo "<td>" . htmlspecialchars($row['subcategory']) . "</td>";
    echo "<td>" . htmlspecialchars($row['product_code']) . "</td>";
    echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
    echo '<td>
            
  <button class="btn btn-sm btn-warning editProduct"
    data-category="' . htmlspecialchars($row['category'], ENT_QUOTES) . '"
    data-subcategory="' . htmlspecialchars($row['subcategory'], ENT_QUOTES) . '"
    data-code="' . htmlspecialchars($row['product_code'], ENT_QUOTES) . '"
    data-name="' . htmlspecialchars($row['product_name'], ENT_QUOTES) . '"
  >Edit</button>
  

           <button class="btn btn-sm btn-danger deleteProduct" data-code="' . htmlspecialchars($row['product_code']) . '">Delete</button>
      
          </td>';
    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='6' class='text-center'>No products found.</td></tr>";
}

$conn->close();
?>
