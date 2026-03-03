<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Stock In & Stock Out - Skanda Plastics</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/logo.jpg" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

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

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="assets/img/logo.jpg" alt="">
        <span class="d-none d-lg-block">Skanda Plastics</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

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
              <a class="dropdown-item d-flex align-items-center" href="#">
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
        <a class="nav-link collapsed" href="production.php">
          <i class="bi bi-gear"></i>
          <span>Production</span>
        </a>
      </li><!-- End Production Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="production_track.php">
          <i class="bi bi-speedometer2"></i>
          <span>Production Track</span>
        </a>
      </li><!-- End Production Track Nav -->

      <li class="nav-item">
        <a class="nav-link" href="stock.php">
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

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Stock In & Stock Out</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Stock In & Out</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="container py-4">
        <!-- Tab Navigation -->
        <ul class="nav nav-tabs mb-3" id="stockTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="stockin-tab" data-bs-toggle="tab" data-bs-target="#stockin"
              type="button" role="tab">Stock In</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="stockout-tab" data-bs-toggle="tab" data-bs-target="#stockout"
              type="button" role="tab">Stock Out</button>
          </li>
          <!-- Add this tab to your tab navigation -->
          
        </ul>

        <div class="tab-content" id="stockTabsContent">
          <!-- Stock In Tab -->
          <div class="tab-pane fade show active" id="stockin" role="tabpanel">
            <div class="row g-4">
              <!-- Raw Material Input Card -->
              <div class="col-lg-6">
                <div class="card mt-4">
                  <div class="card-body">
                    <h5 class="card-title">Add Raw Material Stock In</h5>
                    <form id="stockInRawForm">
                      <div class="row g-3">
                        <div class="col-md-3">
                          <input type="date" class="form-control" id="stockInRawDate" required placeholder="Date">
                        </div>
                        <div class="col-md-3">
                          <input type="text" class="form-control" id="stockInRawCode" placeholder="Raw Material Code" required>
                        </div>
                        <div class="col-md-3">
                          <input type="text" class="form-control" id="stockInRawMaterial" placeholder="Raw Material Name" required>
                        </div>
                        <div class="col-md-3">
                          <input type="number" class="form-control" id="stockInRawQty" placeholder="Quantity" required>
                        </div>
                        <div class="col-md-6">
                          <input type="text" class="form-control" id="stockInRawSupplier" placeholder="Supplier" required>
                        </div>
                      </div>
                      <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary mx-2">Save</button>
                        <button type="reset" class="btn btn-danger mx-2">Reset</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <!-- Product Input Card -->
              <div class="col-lg-6">
                <div class="card mt-4">
                  <div class="card-body">
                    <h5 class="card-title">Add Product Stock In</h5>
                    <form id="stockInProductForm">
                      <div class="row g-3">
                        <div class="col-md-3">
                          <input type="date" class="form-control" id="stockInProductDate" required placeholder="Date">
                        </div>
                        <div class="col-md-3">
                          <input type="text" class="form-control" id="stockInProductCode" placeholder="Product Code" required>
                        </div>
                        <div class="col-md-3">
                          <input type="text" class="form-control" id="stockInProductName" placeholder="Product Name" required>
                        </div>
                        <div class="col-md-3">
                          <input type="number" class="form-control" id="stockInProductQty" placeholder="Quantity" required>
                        </div>
                        <div class="col-md-6">
                          <input type="text" class="form-control" id="stockInProductBatch" placeholder="Batch/Reference">
                        </div>
                      </div>
                      <div class="text-end mt-3">
                        <button type="submit" class="btn btn-success mx-2">Save</button>
                        <button type="reset" class="btn btn-danger mx-2">Reset</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <!-- Stock In Table -->
            <div class="card mt-4">
              <div class="card-body table-responsive">
                <h5 class="card-title">Stock In Raw Materials</h5>
                <table class="table table-bordered table-striped" id="stockInTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Date</th>
                      <th>Raw Material</th>
                      <th>Quantity</th>
                      <th>Supplier</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <?php
include 'backend/db.php'; // Adjust path if needed

$sql = "SELECT * FROM raw_stockin ORDER BY date DESC";
$result = $conn->query($sql);
$counter = 1;

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $counter++ . "</td>";
    echo "<td>" . htmlspecialchars($row['date']) . "</td>";
    echo "<td>" . htmlspecialchars($row['raw_material']) . "</td>";
    echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
    echo "<td>" . htmlspecialchars($row['supplier']) . "</td>";
    echo "<td>
            <button class='btn btn-sm btn-warning editStockIn' data-id='{$row['id']}'>Edit</button>
            <button class='btn btn-sm btn-danger deleteStockIn' data-id='{$row['id']}'>Delete</button>
          </td>";
    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='6' class='text-center'>No raw material stock in records found.</td></tr>";
}
?>

                </table>
              </div>
            </div>

            <div class="card mt-4">
              <div class="card-body table-responsive">
                <h5 class="card-title">Stock In Products</h5>
                <table class="table table-bordered table-striped" id="stockInProductTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Date</th>
                      <th>Product</th>
                      <th>Quantity</th>
                      <th>Batch/Reference</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                <?php
$sql2 = "SELECT * FROM product_stockin ORDER BY date DESC";
$result2 = $conn->query($sql2);
$counter = 1;

if ($result2 && $result2->num_rows > 0) {
  while ($row = $result2->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $counter++ . "</td>";
    echo "<td>" . htmlspecialchars($row['date']) . "</td>";
    echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
    echo "<td>" . htmlspecialchars($row['batch']) . "</td>";
    echo "<td>
            <button class='btn btn-sm btn-warning editStockInProduct' data-id='{$row['id']}'>Edit</button>
            <button class='btn btn-sm btn-danger deleteStockInProduct' data-id='{$row['id']}'>Delete</button>
          </td>";
    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='6' class='text-center'>No product stock in records found.</td></tr>";
}
$conn->close();
?>

                </table>
              </div>
            </div>
          </div>

          <!-- Stock Out Tab -->
          <div class="tab-pane fade" id="stockout" role="tabpanel">
            <div class="row g-4">
              <!-- Raw Material Stock Out Card -->
              <div class="col-lg-6">
                <div class="card mb-4">
                  <div class="card-body">
                    <h5 class="card-title">Raw Material Stock Out</h5>
                    <form id="stockOutRawForm">
                      <div class="row g-3">
                        <div class="col-md-4">
                          <input type="date" class="form-control" id="stockOutRawDate" required placeholder="Date">
                        </div>
                       <div class="col-md-4">
  <select class="form-select" id="stockOutRawCode" required>
    <option value="">Select Raw Material Code</option>
    <?php
    include 'backend/db.php';
    $raws = $conn->query("SELECT DISTINCT raw_code FROM raw_stockin");
    while ($row = $raws->fetch_assoc()) {
      echo "<option value='" . htmlspecialchars($row['raw_code']) . "'>" . htmlspecialchars($row['raw_code']) . "</option>";
    }
    ?>
  </select>
</div>

                        <div class="col-md-4">
                          <input type="text" class="form-control" id="stockOutRawName" placeholder="Raw Material Name" required>
                        </div>
                        <div class="col-md-6">
                          <input type="number" class="form-control" id="stockOutRawQty" placeholder="Quantity" required>
                        </div>
                        <div class="col-md-6">
                          <input type="text" class="form-control" id="stockOutRawIssuedTo" placeholder="Issued To">
                        </div>
                      </div>
                      <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary mx-2">Save</button>
                        <button type="reset" class="btn btn-danger mx-2">Reset</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <!-- Product Stock Out Card -->
              <div class="col-lg-6">
                <div class="card mb-4">
                  <div class="card-body">
                    <h5 class="card-title">Product Stock Out</h5>
                    <form id="stockOutProductForm">
                      <div class="row g-3">
                        <div class="col-md-4">
                          <input type="date" class="form-control" id="stockOutProductDate" required placeholder="Date">
                        </div>
                      <div class="col-md-4">
  <select class="form-select" id="stockOutProductCode" required>
    <option value="">Select Product Code</option>
    <?php
    $products = $conn->query("SELECT DISTINCT product_code FROM product_stockin");
    while ($row = $products->fetch_assoc()) {
      echo "<option value='" . htmlspecialchars($row['product_code']) . "'>" . htmlspecialchars($row['product_code']) . "</option>";
    }
    ?>
  </select>
</div>

                        <div class="col-md-4">
                          <input type="text" class="form-control" id="stockOutProductName" placeholder="Product Name" required>
                        </div>
                        <div class="col-md-6">
                          <input type="number" class="form-control" id="stockOutProductQty" placeholder="Quantity" required>
                        </div>
                        <div class="col-md-6">
                          <input type="text" class="form-control" id="stockOutProductIssuedTo" placeholder="Issued To">
                        </div>
                      </div>
                      <div class="text-end mt-3">
                        <button type="submit" class="btn btn-success mx-2">Save</button>
                        <button type="reset" class="btn btn-danger mx-2">Reset</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
            <!-- Stock Out Tables: Now separated into two cards -->
            <div class="card mt-4">
              <div class="card-body table-responsive">
                <h5 class="card-title">Raw Material Stock Out Records</h5>
                <table class="table table-bordered table-striped" id="stockOutRawTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Date</th>
                      <th>Raw Material Code</th>
                      <th>Raw Material Name</th>
                      <th>Quantity</th>
                      <th>Issued To</th>
             
                    </tr>
                  </thead>
                  <tbody id="stockOutRawTableBody">
                    <!-- Dummy Data -->
                    <tr>
                      <td>1</td>
                      <td>2025-06-03</td>
                      <td>HD456</td>
                      <td>HDPE Granules</td>
                      <td>200</td>
                      <td>Production Dept</td>
                      <td>
                        <button class="btn btn-sm btn-warning editStockOutRaw">Edit</button>
                        <button class="btn btn-sm btn-danger deleteStockOutRaw">Delete</button>
                      </td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>2025-06-04</td>
                      <td>CM101</td>
                      <td>Color Masterbatch</td>
                      <td>50</td>
                      <td>Packaging Dept</td>
                      <td>
                        <button class="btn btn-sm btn-warning editStockOutRaw">Edit</button>
                        <button class="btn btn-sm btn-danger deleteStockOutRaw">Delete</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card mt-4">
              <div class="card-body table-responsive">
                <h5 class="card-title">Product Stock Out Records</h5>
                <table class="table table-bordered table-striped" id="stockOutProductTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Date</th>
                      <th>Product Code</th>
                      <th>Product Name</th>
                      <th>Quantity</th>
                      <th>Issued To</th>
                  
                    </tr>
                  </thead>
                  <tbody id="stockOutProductTableBody">
                    <!-- Dummy Data -->
                    <tr>
                      <td>1</td>
                      <td>2025-06-05</td>
                      <td>PC123</td>
                      <td>1L Water Bottle</td>
                      <td>150</td>
                      <td>Dispatch Dept</td>
                      <td>
                        <button class="btn btn-sm btn-warning editStockOutProduct">Edit</button>
                        <button class="btn btn-sm btn-danger deleteStockOutProduct">Delete</button>
                      </td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>2025-06-06</td>
                      <td>PC125</td>
                      <td>500ml Jar</td>
                      <td>80</td>
                      <td>Sales Dept</td>
                      <td>
                        <button class="btn btn-sm btn-warning editStockOutProduct">Edit</button>
                        <button class="btn btn-sm btn-danger deleteStockOutProduct">Delete</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Stock Tab -->
          <div class="tab-pane fade" id="stock" role="tabpanel">
            <div class="card mt-4">
              <div class="card-body table-responsive">
                <h5 class="card-title">Raw Material Stock</h5>
                <table class="table table-bordered table-striped" id="stockRawTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Raw Material Code</th>
                      <th>Raw Material Name</th>
                      <th>Quantity (kg)</th>
                      <th>Supplier</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Dummy Data -->
                    <tr>
                      <td>1</td>
                      <td>HD456</td>
                      <td>HDPE Granules</td>
                      <td>300</td>
                      <td>ABC Polymers</td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>CM101</td>
                      <td>Color Masterbatch</td>
                      <td>50</td>
                      <td>ColorTech</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card mt-4">
              <div class="card-body table-responsive">
                <h5 class="card-title">Product Stock</h5>
                <table class="table table-bordered table-striped" id="stockProductTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Product Code</th>
                      <th>Product Name</th>
                      <th>Quantity</th>
                      <th>Batch/Reference</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Dummy Data -->
                    <tr>
                      <td>1</td>
                      <td>PC123</td>
                      <td>1L Water Bottle</td>
                      <td>150</td>
                      <td>Batch-001</td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>PC125</td>
                      <td>500ml Jar</td>
                      <td>40</td>
                      <td>Batch-002</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  <script>
  // RAW MATERIAL STOCK OUT SUBMIT
  document.getElementById('stockOutRawForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append('type', 'raw');
    formData.append('date', document.getElementById('stockOutRawDate').value);
    formData.append('code', document.getElementById('stockOutRawCode').value);
    formData.append('name', document.getElementById('stockOutRawName').value);
    formData.append('quantity', document.getElementById('stockOutRawQty').value);
    formData.append('issuedTo', document.getElementById('stockOutRawIssuedTo').value);

    fetch('save_stock_out.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.text())
      .then(result => {
        alert('Raw Stock Out Saved: ' + result);
        location.reload();
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error saving raw stock out.');
      });
  });

  // PRODUCT STOCK OUT SUBMIT
  document.getElementById('stockOutProductForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append('type', 'product');
    formData.append('date', document.getElementById('stockOutProductDate').value);
    formData.append('code', document.getElementById('stockOutProductCode').value);
    formData.append('name', document.getElementById('stockOutProductName').value);
    formData.append('quantity', document.getElementById('stockOutProductQty').value);
    formData.append('issuedTo', document.getElementById('stockOutProductIssuedTo').value);

    fetch('save_stock_out.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.text())
      .then(result => {
        alert('Product Stock Out Saved: ' + result);
        location.reload();
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error saving product stock out.');
      });
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  fetch('get_stockout_data.php')
    .then(res => res.json())
    .then(data => {
      const rawBody = document.getElementById('stockOutRawTableBody');
      const prodBody = document.getElementById('stockOutProductTableBody');

      rawBody.innerHTML = '';
      data.raw_stockout.forEach((item, index) => {
        rawBody.innerHTML += `
          <tr>
            <td>${index + 1}</td>
            <td>${item.date}</td>
            <td>${item.raw_code}</td>
            <td>${item.raw_material}</td>
            <td>${item.quantity}</td>
            <td>${item.issued_to || ''}</td>
           
          </tr>
        `;
      });

      prodBody.innerHTML = '';
      data.product_stockout.forEach((item, index) => {
        prodBody.innerHTML += `
          <tr>
            <td>${index + 1}</td>
            <td>${item.date}</td>
            <td>${item.product_code}</td>
            <td>${item.product_name}</td>
            <td>${item.quantity}</td>
            <td>${item.issued_to || ''}</td>
            
        `;
      });
    })
    .catch(error => {
      console.error('Error loading stockout data:', error);
    });
});
</script>
<script>
  // DELETE Raw Material Stock Out
  document.querySelectorAll('.deleteStockOutRaw').forEach(button => {
    button.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      if (confirm('Delete this raw material entry?')) {
        fetch('delete_stock_out.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `id=${id}&type=raw`
        })
        .then(response => response.text())
        .then(result => {
          alert(result);
          location.reload();
        });
      }
    });
  });

  // DELETE Product Stock Out
  document.querySelectorAll('.deleteStockOutProduct').forEach(button => {
    button.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      if (confirm('Delete this product entry?')) {
        fetch('delete_stock_out.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `id=${id}&type=product`
        })
        .then(response => response.text())
        .then(result => {
          alert(result);
          location.reload();
        });
      }
    });
  });
</script>

  <script>
document.getElementById('stockOutRawCode').addEventListener('change', function () {
  const code = this.value;
  fetch(`get_product_name.php?code=${code}&type=raw`)
    .then(res => res.text())
    .then(name => document.getElementById('stockOutRawName').value = name);
});

document.getElementById('stockOutProductCode').addEventListener('change', function () {
  const code = this.value;
  fetch(`get_product_name.php?code=${code}&type=product`)
    .then(res => res.text())
    .then(name => document.getElementById('stockOutProductName').value = name);
});
</script>

<script>
document.getElementById('stockInRawForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new URLSearchParams({
    stockType: 'raw',
    date: document.getElementById('stockInRawDate').value,
    code: document.getElementById('stockInRawCode').value,
    material: document.getElementById('stockInRawMaterial').value,
    quantity: document.getElementById('stockInRawQty').value,
    supplier: document.getElementById('stockInRawSupplier').value
  });

  fetch('save_stockin.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(alert)
  .catch(err => alert("Error saving raw material stock"));
});

document.getElementById('stockInProductForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new URLSearchParams({
    stockType: 'product',
    date: document.getElementById('stockInProductDate').value,
    code: document.getElementById('stockInProductCode').value,
    name: document.getElementById('stockInProductName').value,
    quantity: document.getElementById('stockInProductQty').value,
    batch: document.getElementById('stockInProductBatch').value
  });

  fetch('save_stockin.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(alert)
  .catch(err => alert("Error saving product stock"));
});
</script>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    // Raw Material Stock In Logic
    (function () {
      const form = document.getElementById("stockInRawForm");
      const tableBody = document.getElementById("stockInTableBody");
      let editIndex = -1;

      if (form) {
        form.addEventListener("submit", function (e) {
          e.preventDefault();
          const date = document.getElementById("stockInRawDate").value;
          const material = document.getElementById("stockInRawMaterial").value;
          const qty = document.getElementById("stockInRawQty").value;
          const supplier = document.getElementById("stockInRawSupplier").value;

          if (editIndex === -1) {
            const newRow = tableBody.insertRow();
            newRow.innerHTML = `
              <td></td>
              <td>${date}</td>
              <td>${material}</td>
              <td>${qty}</td>
              <td>${supplier}</td>
              <td>
                <button class="btn btn-sm btn-warning editStockIn">Edit</button>
                <button class="btn btn-sm btn-danger deleteStockIn">Delete</button>
              </td>
            `;
          } else {
            const row = tableBody.rows[editIndex];
            row.cells[1].innerText = date;
            row.cells[2].innerText = material;
            row.cells[3].innerText = qty;
            row.cells[4].innerText = supplier;
            editIndex = -1;
          }
          updateRowNumbers(tableBody);
          form.reset();
        });

        tableBody.addEventListener("click", function (e) {
          const target = e.target;
          if (target.classList.contains("editStockIn")) {
            const row = target.closest("tr");
            editIndex = row.sectionRowIndex;
            document.getElementById("stockInRawDate").value = row.cells[1].innerText;
            document.getElementById("stockInRawMaterial").value = row.cells[2].innerText;
            document.getElementById("stockInRawQty").value = row.cells[3].innerText;
            document.getElementById("stockInRawSupplier").value = row.cells[4].innerText;
          } else if (target.classList.contains("deleteStockIn")) {
            const rowIndex = target.closest("tr").sectionRowIndex;
            tableBody.deleteRow(rowIndex);
            updateRowNumbers(tableBody);
          }
        });

        function updateRowNumbers(tbody) {
          Array.from(tbody.rows).forEach((row, idx) => {
            row.cells[0].innerText = idx + 1;
          });
        }
        updateRowNumbers(tableBody);
      }
    })();

    // Product Stock In Logic
    (function () {
      const form = document.getElementById("stockInProductForm");
      const tableBody = document.getElementById("stockInProductTableBody");
      let editIndex = -1;

      if (form) {
        form.addEventListener("submit", function (e) {
          e.preventDefault();
          const date = document.getElementById("stockInProductDate").value;
          const product = document.getElementById("stockInProductName").value;
          const qty = document.getElementById("stockInProductQty").value;
          const batch = document.getElementById("stockInProductBatch").value;

          if (editIndex === -1) {
            const newRow = tableBody.insertRow();
            newRow.innerHTML = `
              <td></td>
              <td>${date}</td>
              <td>${product}</td>
              <td>${qty}</td>
              <td>${batch}</td>
              <td>
                <button class="btn btn-sm btn-warning editStockInProduct">Edit</button>
                <button class="btn btn-sm btn-danger deleteStockInProduct">Delete</button>
              </td>
            `;
          } else {
            const row = tableBody.rows[editIndex];
            row.cells[1].innerText = date;
            row.cells[2].innerText = product;
            row.cells[3].innerText = qty;
            row.cells[4].innerText = batch;
            editIndex = -1;
          }
          updateRowNumbers(tableBody);
          form.reset();
        });

        tableBody.addEventListener("click", function (e) {
          const target = e.target;
          if (target.classList.contains("editStockInProduct")) {
            const row = target.closest("tr");
            editIndex = row.sectionRowIndex;
            document.getElementById("stockInProductDate").value = row.cells[1].innerText;
            document.getElementById("stockInProductName").value = row.cells[2].innerText;
            document.getElementById("stockInProductQty").value = row.cells[3].innerText;
            document.getElementById("stockInProductBatch").value = row.cells[4].innerText;
          } else if (target.classList.contains("deleteStockInProduct")) {
            const rowIndex = target.closest("tr").sectionRowIndex;
            tableBody.deleteRow(rowIndex);
            updateRowNumbers(tableBody);
          }
        });

        function updateRowNumbers(tbody) {
          Array.from(tbody.rows).forEach((row, idx) => {
            row.cells[0].innerText = idx + 1;
          });
        }
        updateRowNumbers(tableBody);
      }
    })();

    // Stock Out Logic
    (function () {
      const form = document.getElementById("stockOutForm");
      const tableBody = document.getElementById("stockOutTableBody");
      let editIndex = -1;

      form.addEventListener("submit", function (e) {
        e.preventDefault();
        const date = document.getElementById("stockOutDate").value;
        const product = document.getElementById("stockOutProduct").value;
        const qty = document.getElementById("stockOutQty").value;
        const issuedTo = document.getElementById("stockOutIssuedTo").value;

        if (editIndex === -1) {
          const newRow = tableBody.insertRow();
          newRow.innerHTML = `
            <td></td>
            <td>${date}</td>
            <td>${product}</td>
            <td>${qty}</td>
            <td>${issuedTo}</td>
            <td>
              <button class="btn btn-sm btn-warning editStockOut">Edit</button>
              <button class="btn btn-sm btn-danger deleteStockOut">Delete</button>
            </td>
          `;
        } else {
          const row = tableBody.rows[editIndex];
          row.cells[1].innerText = date;
          row.cells[2].innerText = product;
          row.cells[3].innerText = qty;
          row.cells[4].innerText = issuedTo;
          editIndex = -1;
        }
        updateRowNumbers(tableBody);
        form.reset();
      });

      tableBody.addEventListener("click", function (e) {
        const target = e.target;
        if (target.classList.contains("editStockOut")) {
          const row = target.closest("tr");
          editIndex = row.sectionRowIndex;
          document.getElementById("stockOutDate").value = row.cells[1].innerText;
          document.getElementById("stockOutProduct").value = row.cells[2].innerText;
          document.getElementById("stockOutQty").value = row.cells[3].innerText;
          document.getElementById("stockOutIssuedTo").value = row.cells[4].innerText;
        } else if (target.classList.contains("deleteStockOut")) {
          const rowIndex = target.closest("tr").sectionRowIndex;
          tableBody.deleteRow(rowIndex);
          updateRowNumbers(tableBody);
        }
      });

      function updateRowNumbers(tbody) {
        Array.from(tbody.rows).forEach((row, idx) => {
          row.cells[0].innerText = idx + 1;
        });
      }
      updateRowNumbers(tableBody);
    })();

    // Stock Out Raw Logic
    (function () {
      const form = document.getElementById("stockOutRawForm");
      const tableBody = document.getElementById("stockOutRawTableBody");
      let editIndex = -1;

      form.addEventListener("submit", function (e) {
        e.preventDefault();
        const date = document.getElementById("stockOutRawDate").value;
        const code = document.getElementById("stockOutRawCode").value;
        const name = document.getElementById("stockOutRawName").value;
        const qty = document.getElementById("stockOutRawQty").value;
        const issuedTo = document.getElementById("stockOutRawIssuedTo").value;

        if (editIndex === -1) {
          const newRow = tableBody.insertRow();
          newRow.innerHTML = `
            <td></td>
            <td>${date}</td>
            <td>${code}</td>
            <td>${name}</td>
            <td>${qty}</td>
            <td>${issuedTo}</td>
            <td>
              <button class="btn btn-sm btn-warning editStockOutRaw">Edit</button>
              <button class="btn btn-sm btn-danger deleteStockOutRaw">Delete</button>
            </td>
          `;
        } else {
          const row = tableBody.rows[editIndex];
          row.cells[1].innerText = date;
          row.cells[2].innerText = code;
          row.cells[3].innerText = name;
          row.cells[4].innerText = qty;
          row.cells[5].innerText = issuedTo;
          editIndex = -1;
        }
        updateRowNumbers(tableBody);
        form.reset();
      });

      tableBody.addEventListener("click", function (e) {
        const target = e.target;
        if (target.classList.contains("editStockOutRaw")) {
          const row = target.closest("tr");
          editIndex = row.sectionRowIndex;
          document.getElementById("stockOutRawDate").value = row.cells[1].innerText;
          document.getElementById("stockOutRawCode").value = row.cells[2].innerText;
          document.getElementById("stockOutRawName").value = row.cells[3].innerText;
          document.getElementById("stockOutRawQty").value = row.cells[4].innerText;
          document.getElementById("stockOutRawIssuedTo").value = row.cells[5].innerText;
        } else if (target.classList.contains("deleteStockOutRaw")) {
          const rowIndex = target.closest("tr").sectionRowIndex;
          tableBody.deleteRow(rowIndex);
          updateRowNumbers(tableBody);
        }
      });

      function updateRowNumbers(tbody) {
        Array.from(tbody.rows).forEach((row, idx) => {
          row.cells[0].innerText = idx + 1;
        });
      }
      updateRowNumbers(tableBody);
    })();

    // Stock Out Product Logic
    (function () {
      const form = document.getElementById("stockOutProductForm");
      const tableBody = document.getElementById("stockOutProductTableBody");
      let editIndex = -1;

      form.addEventListener("submit", function (e) {
        e.preventDefault();
        const date = document.getElementById("stockOutProductDate").value;
        const code = document.getElementById("stockOutProductCode").value;
        const name = document.getElementById("stockOutProductName").value;
        const qty = document.getElementById("stockOutProductQty").value;
        const issuedTo = document.getElementById("stockOutProductIssuedTo").value;

        if (editIndex === -1) {
          const newRow = tableBody.insertRow();
          newRow.innerHTML = `
            <td></td>
            <td>${date}</td>
            <td>${code}</td>
            <td>${name}</td>
            <td>${qty}</td>
            <td>${issuedTo}</td>
            <td>
              <button class="btn btn-sm btn-warning editStockOutProduct">Edit</button>
              <button class="btn btn-sm btn-danger deleteStockOutProduct">Delete</button>
            </td>
          `;
        } else {
          const row = tableBody.rows[editIndex];
          row.cells[1].innerText = date;
          row.cells[2].innerText = code;
          row.cells[3].innerText = name;
          row.cells[4].innerText = qty;
          row.cells[5].innerText = issuedTo;
          editIndex = -1;
        }
        updateRowNumbers(tableBody);
        form.reset();
      });

      tableBody.addEventListener("click", function (e) {
        const target = e.target;
        if (target.classList.contains("editStockOutProduct")) {
          const row = target.closest("tr");
          editIndex = row.sectionRowIndex;
          document.getElementById("stockOutProductDate").value = row.cells[1].innerText;
          document.getElementById("stockOutProductCode").value = row.cells[2].innerText;
          document.getElementById("stockOutProductName").value = row.cells[3].innerText;
          document.getElementById("stockOutProductQty").value = row.cells[4].innerText;
          document.getElementById("stockOutProductIssuedTo").value = row.cells[5].innerText;
        } else if (target.classList.contains("deleteStockOutProduct")) {
          const rowIndex = target.closest("tr").sectionRowIndex;
          tableBody.deleteRow(rowIndex);
          updateRowNumbers(tableBody);
        }
      });

      function updateRowNumbers(tbody) {
        Array.from(tbody.rows).forEach((row, idx) => {
          row.cells[0].innerText = idx + 1;
        });
      }
      updateRowNumbers(tableBody);
    })();

    document.addEventListener('DOMContentLoaded', function () {
      const toggleBtn = document.querySelector('.toggle-sidebar-btn');
      if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
          document.body.classList.toggle('toggle-sidebar');
        });
      }
    });
  </script>
</body>
</html>
