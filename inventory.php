<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Inventory</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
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

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  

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
              <span>Manager</span>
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
        <a class="nav-link" href="inventory.php">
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
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Inventory</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="container py-4">

        <!-- Tab Navigation -->
        <ul class="nav nav-tabs mb-3" id="inventoryTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="product-tab" data-bs-toggle="tab" data-bs-target="#product"
              type="button" role="tab">Product</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="raw-tab" data-bs-toggle="tab" data-bs-target="#raw" type="button"
              role="tab">Raw Material</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="supplier-tab" data-bs-toggle="tab" data-bs-target="#supplier" type="button"
              role="tab">Supplier</button>
          </li>
        </ul>

        <div class="tab-content" id="inventoryTabsContent">

          <!-- Product Tab -->
          <div class="tab-pane fade show active" id="product" role="tabpanel">

            <!-- Product Form -->
            <div class="card mt-4 mb-4">
              <div class="card-body">
                <h5 class="card-title">Add/Edit Product</h5>
<script>
  document.querySelectorAll('.editProduct').forEach(button => {
    button.addEventListener('click', () => {
      document.getElementById('editCategory').value = button.getAttribute('data-category');
      document.getElementById('editSubcategory').value = button.getAttribute('data-subcategory');
      document.getElementById('editCode').value = button.getAttribute('data-code');
      document.getElementById('editName').value = button.getAttribute('data-name');
    });
  });
</script>


                <form id="productForm" action="backend/handle_product.php" method="POST">

                  <div class="row g-3">

                    <!-- Category -->
                    <div class="col-md-3">
                      <input list="productCategories" name="productCategory" class="form-control" id="productCategory"
                        placeholder="Category" required>
                      <datalist id="productCategories">
                        <option value="Raw Material">
                        <option value="Semi-Finished Goods">
                        <option value="Finished Products">
                        <option value="Packaging Material">
                        <option value="Consumables">
                        <option value="Tools & Dies">
                      </datalist>
                    </div>

                    <!-- Subcategory -->
                    <div class="col-md-3">
                      <input list="productSubcategories" name="productSubcategory" class="form-control"
                        id="productSubcategory" placeholder="Subcategory" required>
                      <datalist id="productSubcategories">
                        <option value="HDPE Granules">
                        <option value="LDPE Granules">
                        <option value="Polypropylene (PP)">
                        <option value="PVC Resin">
                        <option value="Injection Molded Items">
                        <option value="Blow Molded Items">
                        <option value="Printed Packaging">
                        <option value="Stretch Film">
                        <option value="Color Masterbatch">
                        <option value="Lubricants">
                        <option value="Cutting Tools">
                        <option value="Molds & Inserts">
                      </datalist>
                    </div>

                    <!-- Product Code -->
                    <div class="col-md-3">
                      <input type="text" name="productCode" class="form-control" id="productCode"
                        placeholder="Product Code" required>
                    </div>

                    <!-- Product Name -->
                    <div class="col-md-3">
                      <input type="text" name="productName" class="form-control" id="productName"
                        placeholder="Product Name" required>
                    </div>

                  </div>

                  <div class="text-end mt-3 text-center">
                    <button type="submit" class="btn btn-primary mx-2">Save</button>
                   </div>
                </form>
              </div>
            </div>




            <!-- Product Table -->
            <div class="card">
              <div class="card-body table-responsive">
                <h5 class="card-title">Product Lists</h5>
                <table class="table table-bordered table-striped" id="productTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Category</th>
                      <th>Subcategory</th>
                      <th>Code</th>
                      <th>Name</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="productTableBody">
                 <?php include 'backend/display_products.php'; ?>
                 </tbody>

                </table>
              </div>
            </div>

          </div>

          <!-- Raw Material Tab -->
          <div class="tab-pane fade" id="raw" role="tabpanel">

            <!-- Raw Material Form -->
            <div class="card mt-4">
              <div class="card-body">
                <h5 class="card-title">Add / Edit Raw Material</h5>
                <form id="rawForm" action="backend/handle_raw.php" method="POST">

                  <div class="row g-3">

                    <!-- Category with datalist -->
                    <div class="col-md-3">
                      <input list="rawCategories" name="rawCategory" class="form-control" id="rawCategory"
                        placeholder="Category" required>
                      <datalist id="rawCategories">
                        <option value="Polymers">
                        <option value="Additives">
                        <option value="Colorants">
                        <option value="Packaging">
                        <option value="Lubricants & Oils">
                      </datalist>
                    </div>

                    <!-- Subcategory with datalist -->
                    <div class="col-md-3">
                      <input list="rawSubcategories" name="rawSubcategory" class="form-control" id="rawSubcategory"
                        placeholder="Subcategory" required>
                      <datalist id="rawSubcategories">
                        <option value="HDPE Granules">
                        <option value="LDPE Granules">
                        <option value="Polypropylene (PP)">
                        <option value="PVC Resin">
                        <option value="Color Masterbatch">
                        <option value="UV Stabilizers">
                        <option value="Plasticizers">
                        <option value="Stretch Film">
                        <option value="Silicone Oil">
                      </datalist>
                    </div>

                    <!-- Raw Material Name -->
                    <div class="col-md-3">
                      <input type="text" name="rawMaterialName" class="form-control" id="rawMaterialName"
                        placeholder="Raw Material Name" required>
                    </div>

                    <!-- Supplier -->
                    <div class="col-md-3">
                      <input type="text" name="rawSupplier" class="form-control" id="rawSupplier" placeholder="Supplier"
                        required>
                    </div>
                  </div>

                  <div class="text-end mt-3 text-center">
                    <button type="submit" class="btn btn-primary mx-2">Save</button>

                  </div>
                </form>
              </div>
            </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.deleteProduct').forEach(function(button) {
    button.addEventListener('click', function () {
      const productCode = this.getAttribute('data-code');
      if (confirm(`Are you sure you want to delete product ${productCode}?`)) {
        fetch('delete_product.php?code=' + encodeURIComponent(productCode), {
          method: 'GET'
        })
        .then(response => response.text())
        .then(result => {
          alert(result);
          location.reload();
        })
        .catch(err => {
          alert('Error deleting product.');
          console.error(err);
        });
      }
    });
  });
});
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".editProduct").forEach(function (button) {
      button.addEventListener("click", function () {
        // Set values into form fields
        document.getElementById("productCategory").value = this.dataset.category;
        document.getElementById("productSubcategory").value = this.dataset.subcategory;
        document.getElementById("productCode").value = this.dataset.code;
        document.getElementById("productName").value = this.dataset.name;

        // Optional: scroll to form
        document.getElementById("productForm").scrollIntoView({ behavior: "smooth" });

        // Optional: make Product Code readonly to prevent changing primary key
        document.getElementById("productCode").readOnly = true;
      });
    });
  });
</script>


            <!-- Raw Material Table -->
            <div class="card ">
              <div class="card-body table-responsive">
                <h5 class="card-title">Raw Material List</h5>
                <table class="table table-bordered table-striped" id="rawTable">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Category</th>
                      <th>Subcategory</th>
                      <th>Raw Material Name</th>
                      <th>Supplier</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="rawTableBody">
                  <?php include 'backend/display_raw_materials.php'; ?>
                  </tbody>

                </table>
              </div>
            </div>

          </div>

          <!-- Supplier Tab -->
          <div class="tab-pane fade" id="supplier" role="tabpanel">

            <!-- Supplier Form -->
            <div class="card mt-4">
              <div class="card-body">
                <h5 class="card-title">Add / Edit Supplier</h5>

                <form id="supplierForm" action="backend/handle_supplier.php" method="POST">
                  <div class="row g-3">

                    <div class="col-md-2">
                      <input type="text" name="supplierID" class="form-control" id="supplierID" placeholder="ID"
                        required>
                    </div>

                    <div class="col-md-3">
                      <input type="text" name="supplierName" class="form-control" id="supplierName" placeholder="Name"
                        required>
                    </div>

                    <div class="col-md-3">
                      <input type="text" name="supplierBusiness" class="form-control" id="supplierBusiness"
                        placeholder="Business/Legal Name" required>
                    </div>

                    <div class="col-md-4">
                      <input type="text" name="supplierAddress" class="form-control" id="supplierAddress"
                        placeholder="Address & Pincode" required>
                    </div>

                    <div class="col-md-3">
                      <input type="text" name="supplierContact" class="form-control" id="supplierContact"
                        placeholder="Contact No" required>
                    </div>

                    <div class="col-md-3">
                      <input type="text" name="supplierStateCode" class="form-control" id="supplierStateCode"
                        placeholder="GST State Code" required>
                    </div>

                    <div class="col-md-3">
                      <input type="text" name="supplierGSTNo" class="form-control" id="supplierGSTNo"
                        placeholder="GST No" required>
                    </div>

                  </div>

                  <div class="text-end mt-3 text-center">
                    <button type="submit" class="btn btn-primary mx-2">Save</button>
                    </div>
                </form>
              </div>
            </div>


            <!-- Supplier Table -->
            <div class="card ">
              <div class="card-body table-responsive">
                <h5 class="card-title">Supplier List</h5>
                <table class="table table-bordered table-striped" id="supplierTable">
                  <thead class="table-dark">
                    <tr>
                      <th>ID</th>
                      <th>Name</th>
                      <th>Business Name</th>
                      <th>Address & Pincode</th>
                      <th>Contact No</th>
                      <th>GST State Code</th>
                      <th>GST No</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="supplierTableBody">
                  <?php include 'backend/display_suppliers.php'; ?>
                  </tbody>

                </table>
              </div>
            </div>

          </div>

        </div>
      </div>
    </section>
  </main>

  <!-- Include Bootstrap JS (Required for tabs) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  








</body>

</html>