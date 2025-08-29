<?php
session_start();
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name ="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art-Ease</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="main.js" defer></script>
</head>
<body>

<!-- Overlay Loader -->
<div class="position-fixed top-0 start-0 w-100 h-100 bg-light bg-opacity-75 d-none" id="loadingOverlay">
  <div class="d-flex justify-content-center align-items-center h-100">
    <div class="spinner-border text-primary" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
   <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
    <i class="bi bi-brush-fill me-2 text-warning"></i> <strong>Art-Ease</strong>
     </a>
     <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-images"></i> Art work</a></li>
      </ul>
            <li class="nav-item d-flex">
                    <input type="text" class="form-control me-2" id="search" placeholder="Search...">
                    <button class="btn btn-primary" id="search_btn">Search</button>
                </li>
      <ul class="navbar-nav">
        <!-- Cart -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="cartDropdown" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-cart"></i> Cart <span class="badge bg-light text-dark">0</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end p-3" style="width: 400px;">
            <li>
              <div class="card">
                <div class="card-header">Cart Summary</div>
                <div class="card-body" id="cart_product"></div>
                <div class="card-footer text-end"></div>
              </div>
            </li>
          </ul>
        </li>

        <!-- User / Login -->
        <?php if (isset($_SESSION["uid"])): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
            <i class="bi bi-person-check-fill"></i> Hello, <?= htmlspecialchars($_SESSION["name"]) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="cart.php">🛒 My Cart</a></li>
            <li><a class="dropdown-item" href="customer_order.php">📦 My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">🚪 Logout</a></li>
          </ul>
        </li>
        <?php else: ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> SignIn
          </a>
          <ul class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;">
            <div class="card">
              <div class="card-header">Login</div>
              <div class="card-body">
                <form id="login">
                  <div class="mb-2">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                  </div>
                  <div class="mb-2">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <a href="#" class="text-decoration-none">Forgotten Password?</a>
                    <button type="submit" class="btn btn-success">Login</button>
                  </div>
                </form>
              </div>
              <div class="card-footer text-danger" id="e_msg"></div>
            </div>
          </ul>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Loading Overlay -->
<div class="overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.8); z-index: 9999;">
  <div class="d-flex justify-content-center align-items-center h-100">
    <div class="spinner-border text-success" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
  </div>
</div>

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
                        <h5 class="card-title text-dark">Art & Sip Evening</h5>
                        <p class="card-text">Join us for an intimate evening of art, music, and wine at the Nakuru Gallery. Featuring live painting and jazz.</p>
                        <p class="text-muted small">📅 April 20, 2026 | 🕒 6:00 PM</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="card border-light shadow-sm h-100">
                      <div class="card-body">
                        <h5 class="card-title text-dark">Kids Creativity Workshop</h5>
                        <p class="card-text">A hands-on creative session for young artists aged 5–12. All supplies provided.</p>
                        <p class="text-muted small">📅 August 2, 2026 | 🕒 10:00 AM</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- End Events -->
            </div>
            <div class="card-footer text-center text-muted">&copy; 2025 ArtEase</div>
          </div>
        </div>
        <div class="col-md-1"></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
