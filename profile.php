<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Art-Ease</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="main.js"></script>
    <style>
        @media screen and (max-width: 480px) {
            #search { width: 80%; }
            #search_btn { width: 30%; float: right; margin-top: -32px; margin-right: 10px; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
   <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
    <i class="bi bi-brush-fill me-2 text-warning"></i> <strong>Art-Ease</strong>
     </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">🏠 Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php">🖼️ Artwork</a>
                </li>
                <li class="nav-item d-flex">
                    <input type="text" class="form-control me-2" id="search" placeholder="Search...">
                    <button class="btn btn-primary" id="search_btn">Search</button>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        🛒 Cart <span class="badge bg-warning text-dark">0</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3" style="width:400px;">
                        <div class="card">
                            <div class="card-header">
                                <div class="row fw-bold text-center">
                                    <div class="col">#</div>
                                    <div class="col">Image</div>
                                    <div class="col">Name</div>
                                    <div class="col">Price ($)</div>
                                </div>
                            </div>
                            <div class="card-body" id="cart_product">
                                <!-- Dynamic cart items here -->
                            </div>
                        </div>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        👤 log in</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="cart.php">🛒 Cart</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="customer_order.php">📦 Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">🔑 Change Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">🚪 Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Content -->

<!-- Page Content -->
<div class="container-fluid mt-5">
  <div class="row">
    <div class="container-fluid mt-4">
      <div class="row">
        <!-- Left Sidebar -->
        <div class="col-md-3">
          <div id="get_category"></div>
          <div id="get_brand" class="mt-4"></div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 d-flex flex-column">
          <div class="row">
            <div class="col-12" id="product_msg"></div>
          </div>
          <div class="card">
            <div class="card-header bg-dark text-white">Art work</div>
            <div class="card-body">
              <div class="row" id="get_product"></div>

              <!-- Events Section -->
              <div id="events_section" class="mt-5">
                <h4 class="text-primary fw-bold mb-3">Upcoming Art Events</h4>
                <div id="event_list" class="row g-4">
                  <div class="col-md-6">
                    <div class="card border-light shadow-sm h-100">
                      <div class="card-body">
                        <h5 class="card-title text-dark">Art & Wine Evening</h5>
                        <p class="card-text">Join us for an intimate evening of art, music, and wine at the Nakuru Gallery. Featuring live painting and jazz.</p>
                        <p class="text-muted small">📅 July 20, 2025 | 🕒 6:00 PM</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="card border-light shadow-sm h-100">
                      <div class="card-body">
                        <h5 class="card-title text-dark">Kids Creativity Workshop</h5>
                        <p class="card-text">A hands-on creative session for young artists aged 5–12. All supplies provided.</p>
                        <p class="text-muted small">📅 August 2, 2025 | 🕒 10:00 AM</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- End Events -->
              <!-- Products loaded via AJAX -->
                    </div>
                </div>
                <div class="card-footer text-center text-muted">&copy; 2025 Art-Ease</div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center" id="pageno">
                    <!-- Pages loaded dynamically -->
                </ul>
            </nav>
        </div>
    </div>
</div>
</body>
</html>
