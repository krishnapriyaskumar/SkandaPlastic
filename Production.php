<?php include 'backend/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Production - Skanda Plastics</title>
  <meta content="" name="description">
  <meta content="" name="keywords">


  <!-- Favicons -->
  <link href="assets/img/logo.jpg" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<body>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="assets/img/logo.jpg" alt="">
        <span class="d-none d-lg-block">Skanda Plastics</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div>
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li>
        <!-- End Search Icon-->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number">4</span>
          </a><!-- End Notification Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              You have 4 new notifications
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-exclamation-circle text-warning"></i>
              <div>
                <h4>Lorem Ipsum</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>30 min. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-x-circle text-danger"></i>
              <div>
                <h4>Atque rerum nesciunt</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>1 hr. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-check-circle text-success"></i>
              <div>
                <h4>Sit rerum fuga</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>2 hrs. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-info-circle text-primary"></i>
              <div>
                <h4>Dicta reprehenderit</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>4 hrs. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>
            <li class="dropdown-footer">
              <a href="#">Show all notifications</a>
            </li>

          </ul><!-- End Notification Dropdown Items -->

        </li><!-- End Notification Nav -->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number">3</span>
          </a><!-- End Messages Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
            <li class="dropdown-header">
              You have 3 new messages
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="assets/img/messages-1.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>Maria Hudson</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>4 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="assets/img/messages-2.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>Anna Nelson</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>6 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="assets/img/messages-3.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>David Muldon</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>8 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="dropdown-footer">
              <a href="#">Show all messages</a>
            </li>

          </ul><!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/avatar.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">K. Anderson</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Kevin Anderson</h6>
              <span>Web Designer</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-login.html">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="index.html">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="inventory.php">
          <i class="bi bi-box"></i>
          <span>Inventory</span>
        </a>
      </li><!-- End Inventory Nav -->

      <li class="nav-item">
        <a class="nav-link active" href="Production.php">
          <i class="bi bi-gear"></i>
          <span>Production</span>
        </a>
      </li><!-- End Production Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="Production_track.php">
          <i class="bi bi-speedometer2"></i>
          <span>Production Track</span>
        </a>
      </li><!-- End Production Track Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="stock.php">
          <i class="bi bi-box-seam"></i>
          <span>Stocks</span>
        </a>
      </li><!-- End Stock Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="purchase.html">
          <i class="bi bi-cart4"></i>
          <span>Purchase</span>
        </a>
      </li><!-- End Purchase Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="Salary.html">
          <i class="bi bi-currency-rupee"></i>
          <span>Salary</span>
        </a>
      </li><!-- End Salary Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="Employees.html">
          <i class="bi bi-people"></i>
          <span>Employees</span>
        </a>
      </li><!-- End Employees Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="PreOrder.html">
          <i class="bi bi-cart-plus"></i>
          <span>Orders</span>
        </a>
      </li><!-- End PreOrders Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="Delivery.html">
          <i class="bi bi-truck"></i>
          <span>Delivery</span>
        </a>
      </li><!-- End Delivery Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="Invoice.html">
          <i class="bi bi-receipt"></i>
          <span>Invoice</span>
        </a>
      </li><!-- End Invoice Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="Credit.html">
          <i class="bi bi-credit-card"></i>
          <span>Credit</span>
        </a>
      </li><!-- End Credit Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="Debit.html">
          <i class="bi bi-cash-coin"></i>
          <span>Debit</span>
        </a>
      </li><!-- End Debit Nav -->

      <li class="nav-item ">
        <a class="nav-link collapsed" href="accounts.html">
          <i class="bi bi-wallet2"></i>
          <span>Accounts</span>
        </a>
      </li><!-- End Accounts Nav -->

      <li class="nav-item ">
        <a class="nav-link collapsed" href="reports.html">
          <i class="bi bi-journal-text"></i>
          <span>Reports</span>
        </a>
      </li><!-- End Reports Nav -->
    </ul>

  </aside><!-- End Sidebar-->

  <!-- ======= Main ======= -->
  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Production</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Production</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->


    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="px-4 pt-4">

            <!-- Nav Tabs -->
            <ul class="nav nav-tabs mb-5" id="inventoryTabs" role="tablist">
              <li class="nav-item mx-2" role="presentation">
                <button class="nav-link active px-4 py-2 rounded-top" id="product-tab" data-bs-toggle="tab"
                  data-bs-target="#product" type="button" role="tab">
                  Product Details
                </button>
              </li>
              <li class="nav-item mx-2" role="presentation">
                <button class="nav-link px-4 py-2 rounded-top" id="raw-tab" data-bs-toggle="tab" data-bs-target="#raw"
                  type="button" role="tab">
                  Categories
                </button>
              </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="pills-tabContent">

              <!-- Product Details Tab -->
              <div class="tab-pane fade show active" id="product" role="tabpanel">
                <div class="p-1">
                  <div class="card mb-4">
                    <div class="card-body">
                      <h5 class="card-title">Product Material Usage</h5>                   
 <form id="materialForm" method="POST" action="store_usage.php">
  <div class="row g-4 align-items-end" id="materialUsageRows">
    <div class="col-md-8">
      <label class="form-label fw-bold">Product Code</label>
     <select class="form-control" name="product_code" id="product_code" required>

  <option value="">Select Product Code</option>
  <?php
    $result = $conn->query("SELECT product_code FROM products");
    while($row = $result->fetch_assoc()) {
        echo "<option value='{$row['product_code']}'>{$row['product_code']}</option>";
    }
  ?>
</select>
</div>

    <div class="col-md-4">
      <label class="form-label fw-bold">Product Name</label>
<br>

      <input type="text" class="form-control" name="product_name" id="product_name" placeholder="Product Name" readonly required>

    </div>

    <!-- Raw Material Row Group Start -->
    <div class="col-md-2">
      <label class="form-label fw-bold">Material Code</label>
      <input type="text" class="form-control" placeholder="e.g., HD456" name="raw_material_codes[]">
    </div>
    <div class="col-md-3">
      <label class="form-label fw-bold">Material Name</label>
<br>
      <select class="form-control" name="raw_material_names[]" id="material_name" required>
  <option value="">Select Material Name</option>
  <?php
    $result = $conn->query("SELECT DISTINCT material_name FROM raw_materials");
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['material_name']}'>{$row['material_name']}</option>";
    }
  ?>
</select>

    </div>
    <div class="col-md-2">
      <label class="form-label fw-bold text-nowrap">Material Qty (kg)</label>
      <input type="number" class="form-control" placeholder="e.g., 1.5" step="0.01" name="quantities[]">
    </div>
<div class="col-md-3">
      <label class="form-label fw-bold">Sell Price</label>
<br>
      <input type="number" class="form-control" name="sell_price" placeholder="Sell Price" step="0.01" required>
    </div>
    <div class="col-md-3">
      <label class="form-label fw-bold">Remarks</label>
<br>
      <input type="text" class="form-control" name="remarks" placeholder="Optional">
    </div>
    <!-- Raw Material Row Group End -->

    <div class="col-md-12 mt-3">
      <button type="button" class="btn btn-outline-primary btn-sm" id="addRawMaterialBtn">
        <i class="bi bi-plus"></i> Add
      </button>
    </div>
  </div>

 

  <div class="text-center mt-4">
    <button type="submit" class="btn btn-primary mx-2">Save Usage</button>
  </div>
</form>

                    </div>
                  </div>

                  <?php
// DB connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "skanda_plastics"; // <- change this

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM product_material_usage ORDER BY product_code, id";
$result = $conn->query($sql);

$groupedData = [];

while ($row = $result->fetch_assoc()) {
    $key = $row['product_code'] . '|' . $row['product_name'] . '|' . $row['sell_price'] . '|' . $row['remarks'];

    if (!isset($groupedData[$key])) {
        $groupedData[$key] = [
            'codes' => [],
            'names' => [],
            'quantities' => [],
        ];
    }

    $groupedData[$key]['codes'][] = $row['material_code'];
    $groupedData[$key]['names'][] = $row['material_name'];
    $groupedData[$key]['quantities'][] = $row['quantity'];
}

$conn->close();
?>


                  
                  <div class="card">
                   <div class="card-body">
  <h5 class="card-title">Recorded Material Usage</h5>
  <div class="table-responsive">
    <table class="table table-hover table-bordered align-middle">
      <thead class="table-dark">
        <tr>
          <th>Product Code</th>
          <th>Product Name</th>
          <th>Raw Material Code(s)</th>
          <th>Raw Material Name(s)</th>
          <th>Quantity Used (kg)</th>
          <th>Sell Price</th>
          <th>Remarks</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($groupedData as $key => $data): 
          list($code, $name, $price, $remarks) = explode('|', $key);
        ?>
          <tr>
            <td><?= htmlspecialchars($code) ?></td>
            <td><?= htmlspecialchars($name) ?></td>
            <td><?= nl2br(htmlspecialchars(implode("\n", $data['codes']))) ?></td>
            <td><?= nl2br(htmlspecialchars(implode("\n", $data['names']))) ?></td>
            <td><?= nl2br(htmlspecialchars(implode("\n", $data['quantities']))) ?></td>
            <td><?= number_format($price, 2) ?></td>
            <td><?= htmlspecialchars($remarks) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
                  </div>
                </div>
              </div>

              <!-- Raw Material Details Tab -->
              <div class="tab-pane fade" id="raw" role="tabpanel">
                <div class="p-2">
                  <h4 class="text-success mb-4"><i class="bi bi-journal-plus me-2"></i> Ennter Raw Material Categories</h4>
                 <form method="POST" action="save_material.php">
  <div class="row g-4">
    <div class="col-md-2">
      <label class="form-label fw-bold">Category Code <span></span></label>
      <br><br>
      <input type="text" class="form-control" name="category_code" placeholder="e.g., CAT01" required>
    </div>
    <div class="col-md-3">
      <label class="form-label fw-bold">Category Name <span></span></label>
      <br>
      <br>
      <input type="text" class="form-control" name="category_name" placeholder="e.g., Plastic" required>
    </div>
    <div class="col-md-2">
      <label class="form-label fw-bold">Subcategory Code</label>
      <input type="text" class="form-control" name="subcategory_code" placeholder="e.g., SUB01">
    </div>
    <div class="col-md-2">
      <label class="form-label fw-bold">Subcategory <span></span></label>
      <br><br>
      <input type="text" class="form-control" name="subcategory_name" placeholder="e.g., HDPE">
    </div>
  </div>
  <div class="text-center mt-4">
    <button type="submit" class="btn btn-primary px-4 shadow">Save Material</button>
  </div>
</form>

                  </div>

                  <!-- Recorded Product Categories -->
                   <div class="p-2">
                  <h4 class=" mb-4"> Enter Product Categories</h4>
                  <form method="POST" action="save_product_category.php">
  <div class="row g-4">
    <div class="col-md-2">
      <label class="form-label fw-bold">Category Code</label>
      <br><br>
      <input type="text" class="form-control" name="category_code" placeholder="e.g., CAT01" required>
    </div>
    <div class="col-md-3">
      <label class="form-label fw-bold">Category Name</label>
      <br><br>
      <input type="text" class="form-control" name="category_name" placeholder="e.g., Plastic" required>
    </div>
    <div class="col-md-2">
      <label class="form-label fw-bold">Subcategory Code</label>
      <input type="text" class="form-control" name="subcategory_code" placeholder="e.g., SUB01">
    </div>
    <div class="col-md-2">
      <label class="form-label fw-bold">Subcategory</label>
      <br><br>
      <input type="text" class="form-control" name="subcategory_name" placeholder="e.g., HDPE">
    </div>
  </div>

  <div class="text-center mt-4">
    <button type="submit" class="btn btn-primary px-4 shadow">Save Material</button>
  </div>
</form>

                  </div>
                  <!-- Recorded Product Categories -->
<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "skanda_plastics"; // 🔁 Replace with your DB name

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all rows from product_category
$sql = "SELECT * FROM material_categories ORDER BY category_code";
$result = $conn->query($sql);
?>
                  <div class="card mt-5">
                    <div class="card-body">
                      <h5 class="card-title">Recorded Raw Materials Categories</h5>
<div class="table-responsive">
  <table class="table table-hover table-bordered align-middle">
    <thead class="table-dark">
      <tr>
        <th>Category Code</th>
        <th>Category Name</th>
        <th>Subcategory Code</th>
        <th>Subcategory</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['category_code']) ?></td>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <td><?= htmlspecialchars($row['subcategory_code']) ?></td>
            <td><?= htmlspecialchars($row['subcategory_name']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4" class="text-center">No records found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
                    </div>
                  </div>



<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "skanda_plastics"; // ✅ Replace with your actual DB name

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch product categories (adjust the WHERE clause if needed)
$sql = "SELECT * FROM product_category ORDER BY category_code";
$result = $conn->query($sql);
?>
<div class="card mt-5">
  <div class="card-body">
  <h5 class="card-title">Recorded Product Categories</h5>
<div class="table-responsive">
  <table class="table table-hover table-bordered align-middle">
    <thead class="table-dark">
      <tr>
        <th>Category Code</th>
        <th>Category Name</th>
        <th>Subcategory Code</th>
        <th>Subcategory</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['category_code']) ?></td>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <td><?= htmlspecialchars($row['subcategory_code']) ?></td>
            <td><?= htmlspecialchars($row['subcategory_name']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="4" class="text-center">No product categories found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

  </div>
</div>
                </div>
              </div>
            </div><!-- End Tab Content -->
          </div>
        </div>
      </div>
    </section>
  </main>
  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <span>Skanda Plastics</span>. All Rights Reserved
    </div>
  </footer>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

  <script>
  // Add more raw material fields dynamically
  document.getElementById('addRawMaterialBtn').addEventListener('click', function () {
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-end mt-1 material-row';
    row.innerHTML = `
      <div class="col-md-2"></div>
      <div class="col-md-3"></div>
      <div class="col-md-2">
        <input type="text" class="form-control" placeholder="e.g., HD456" name="rawMaterialCode[]">
      </div>
      <div class="col-md-3">
        <input type="text" class="form-control" list="rawMaterialNameList" placeholder="e.g., HDPE Granules" name="rawMaterialName[]">
      </div>
      <div class="col-md-2">
        <input type="number" class="form-control" placeholder="e.g., 1.5" name="materialQty[]">
      </div>
      <div class="col-md-12 mt-3">
        <button type="button" class="btn btn-outline-danger btn-sm remove-material-btn ms-2" title="Remove">
          <i class="bi bi-dash"></i>
        </button>
      </div>
    `;
    document.getElementById('materialUsageRows').appendChild(row);

    // Remove row handler
    row.querySelector('.remove-material-btn').onclick = function () {
      row.remove();
    };
  });
  </script>
  
  
</body>
<script>
  $(document).ready(function () {
    $('#product_code').on('change', function () {
      var selectedCode = $(this).val();

      if (selectedCode) {
        $.ajax({
          url: 'backend/get_product_name.php',
          type: 'GET',
          data: { product_code: selectedCode },
          success: function (response) {
            $('#product_name').val(response);
          },
          error: function () {
            $('#product_name').val('');
            alert("Error fetching product name.");
          }
        });
      } else {
        $('#product_name').val('');
      }
    });
  });
</script>

</html>
