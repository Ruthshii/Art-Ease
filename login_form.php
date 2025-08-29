<?php
session_start();

if (isset($_SESSION["uid"])) {
    header("Location: profile.php");
    exit();
}

// If coming from checkout, store product list in a cookie
if (isset($_POST["login_user_with_product"])) {
    $product_list = $_POST["product_id"] ?? [];
    $json_e = json_encode($product_list);
    setcookie("product_list", $json_e, [
        "expires" => time() + 86400, // 1 day
        "path" => "/",
        "secure" => isset($_SERVER['HTTPS']), // true if HTTPS
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Artease - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="main.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="position-fixed top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center bg-white bg-opacity-75 z-3" id="overlay">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<nav class="navbar navbar-expand-lg bg-dark navbar-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Artease</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">🏠 Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php">🖼️ Products</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container" style="margin-top:100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div id="signup_msg"></div>
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Customer Login Form</h5>
                </div>
                <div class="card-body">
                    <form id="login" method="POST" action="login.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email" autocomplete="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="#" class="text-muted small">Forgotten Password?</a>
                            <button type="submit" class="btn btn-success">Login</button>
                        </div>
                        <div class="mt-3 text-center">
                            <a href="customer_registration.php?register=1">Create a new account?</a>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <div id="e_msg" class="text-danger small"></div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
