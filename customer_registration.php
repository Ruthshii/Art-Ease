<?php
if (isset($_GET["register"])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>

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
<div class="wait overlay">
    <div class="loader"></div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Artease</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-3">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-image-fill"></i> Artwork</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Spacing -->
<div style="padding-top: 100px;"></div>

<!-- Main Content -->
<div class="container">
    <div class="row justify-content-center mb-4">
        <div class="col-md-8" id="signup_msg">
            <!-- Signup alerts go here -->
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Customer Sign Up Form
                </div>
                <div class="card-body">
                    <form id="signup_form" onsubmit="return false">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="f_name" class="form-label">First Name</label>
                                <input type="text" id="f_name" name="f_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="l_name" class="form-label">Last Name</label>
                                <input type="text" id="l_name" name="l_name" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="repassword" class="form-label">Re-enter Password</label>
                            <input type="password" id="repassword" name="repassword" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="tel" id="mobile" name="mobile" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="address1" class="form-label">Address Line 1</label>
                            <input type="text" id="address1" name="address1" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label for="address2" class="form-label">Address Line 2</label>
                            <input type="text" id="address2" name="address2" class="form-control">
                        </div>

                        <button type="submit" name="signup_button" class="btn btn-success w-100 btn-lg">
                            Sign Up
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<?php
}
?>






















