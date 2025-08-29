<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Art-Ease</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Optional Bootstrap 5 Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Your custom styles -->
    <link rel="stylesheet" type="text/css" href="style.css"/>

    <!-- jQuery (Bootstrap 5 doesn't need it, only if your JS does) -->
    <script src="js/jquery2.js"></script>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="main.js"></script>
</head>
<body>

<!-- Loader Overlay -->
<div class="wait overlay">
    <div class="loader"></div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Art-Ease</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <?php session_start(); ?>
<div class="collapse navbar-collapse" id="navbarCollapse">
    <ul class="navbar-nav me-auto">
        <li class="nav-item">
            <a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="index.php"><i class="bi bi-brush"></i> Art work</a>
        </li>
    </ul>
    <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION["uid"])): ?>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> Hi, <?= htmlspecialchars($_SESSION["name"]) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="profile.php">👤 Profile</a></li>
                    <li><a class="dropdown-item" href="customer_order.php">📦 Orders</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php">🚪 Logout</a></li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="index.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
            </li>
        <?php endif; ?>
    </ul>
</div>

</nav>

<!-- Padding to push content below fixed navbar -->
<div class="pt-5 mt-5"></div>

<!-- Cart Message -->
<div class="container my-4">
    <div class="row">
        <div class="col-md-8 offset-md-2" id="cart_msg">
            <!-- Cart Message -->
        </div>
    </div>

    <!-- Cart Checkout Card -->
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white fw-bold">
                    Cart Checkout
                </div>
                <div class="card-body">
                    <div class="row fw-semibold text-muted border-bottom pb-2 mb-3">
                        <div class="col-6 col-md-2">Action</div>
                        <div class="col-6 col-md-2">Art Image</div>
                        <div class="col-6 col-md-2">item Name</div>
                        <div class="col-6 col-md-2">Quantity</div>
                        <div class="col-6 col-md-2">Price</div>
                        <div class="col-6 col-md-2">Price in $</div>
                    </div>

                    <!-- Dynamic cart items -->
                    <div id="cart_checkout"></div>
                </div>
                <div class="card-footer text-muted text-end">
                    <!-- Optional footer content -->
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

