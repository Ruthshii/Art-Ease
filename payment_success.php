<?php
session_start();
if (!isset($_SESSION["uid"])) {
    header("Location: index.php");
    exit();
}

if (
    isset($_GET["st"], $_GET["tx"], $_GET["amt"], $_GET["cc"], $_GET["cm"]) &&
    $_GET["st"] === "Completed"
) {
    $trx_id = $_GET["tx"];
    $p_st = $_GET["st"];
    $amt = $_GET["amt"];
    $cc = $_GET["cc"];
    $cm_user_id = (int) $_GET["cm"];
    $c_amt = isset($_COOKIE["ta"]) ? $_COOKIE["ta"] : 0;

    include_once("db.php");

    $stmt = $con->prepare("SELECT p_id, qty FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $cm_user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $product_ids = [];
    $quantities = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $product_ids[] = $row["p_id"];
            $quantities[] = $row["qty"];
        }

        $insert = $con->prepare("INSERT INTO orders (user_id, product_id, qty, trx_id, p_status) VALUES (?, ?, ?, ?, ?)");

        for ($i = 0; $i < count($product_ids); $i++) {
            $insert->bind_param("iiiss", $cm_user_id, $product_ids[$i], $quantities[$i], $trx_id, $p_st);
            $insert->execute();
        }
        $insert->close();

        $delete = $con->prepare("DELETE FROM cart WHERE user_id = ?");
        $delete->bind_param("i", $cm_user_id);
        $delete->execute();
        $delete->close();

        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Art-Ease - Payment Success</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body {
                    padding-top: 70px;
                }
            </style>
        </head>
        <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Art-Ease</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">Products</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h2 class="card-title text-success">Payment Successful 🎉</h2>
                            <p class="lead">Hello <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>,</p>
                            <p>Your payment has been processed successfully. Below are your transaction details:</p>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item"><strong>Transaction ID:</strong> <?php echo htmlspecialchars($trx_id); ?></li>
                                <li class="list-group-item"><strong>Amount:</strong> $<?php echo htmlspecialchars($amt); ?> (<?php echo htmlspecialchars($cc); ?>)</li>
                                <li class="list-group-item"><strong>Status:</strong> <?php echo htmlspecialchars($p_st); ?></li>
                            </ul>
                            <a href="index.php" class="btn btn-primary btn-lg">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>
        <?php
    } else {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
