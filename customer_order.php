<?php
session_start();
if (!isset($_SESSION["uid"])) {
    header("location:index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name ="viewport" content="width=device-width, initial-scale=1.0">
		<title>Art-Ease Order history</title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
         <script src="main.js" defer></script>
    <style>
        .order-img {
            height: 220px;
            object-fit: cover;
        }
        table tr td {
            padding: 8px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Art-Ease</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-3">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="bi bi-easel-fill"></i> Artwork</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Spacing -->
<div style="padding-top: 100px;"></div>

<!-- Main Content -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">
                    Customer Order Details
                </div>
                <div class="card-body">

                    <?php
                    include_once("db.php");
                    $user_id = $_SESSION["uid"];

                    $orders_list = "
                        SELECT o.order_id, o.user_id, o.product_id, o.qty, o.trx_id, o.p_status,
                               p.product_title, p.product_price, p.product_image
                        FROM orders o
                        JOIN products p ON o.product_id = p.product_id
                        WHERE o.user_id = ?
                        ORDER BY o.order_id DESC
                    ";

                    $stmt = $con->prepare($orders_list);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $title = htmlspecialchars($row["product_title"], ENT_QUOTES, 'UTF-8');
                            $image = htmlspecialchars($row["product_image"], ENT_QUOTES, 'UTF-8');
                            $price = number_format($row["product_price"], 2);
                            $qty = (int)$row["qty"];
                            $trx_id = htmlspecialchars($row["trx_id"], ENT_QUOTES, 'UTF-8');
                            ?>

                            <div class="row mb-4 border-bottom pb-3">
                                <div class="col-md-5 text-center">
                                    <img src="product_images/<?php echo $image; ?>" class="img-fluid order-img rounded" alt="<?php echo $title; ?>">
                                </div>
                                <div class="col-md-7">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Product Name:</strong></td>
                                            <td><?php echo $title; ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Price:</strong></td>
                                            <td>$<?php echo $price; ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Quantity:</strong></td>
                                            <td><?php echo $qty; ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Transaction ID:</strong></td>
                                            <td><?php echo $trx_id; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <?php
                        }
                    } else {
                        echo "<div class='alert alert-info'>You have no past orders.</div>";
                    }

                    $stmt->close();
                    ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
