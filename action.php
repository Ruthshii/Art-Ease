<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
$ip_add = getenv("REMOTE_ADDR");
include "db.php";
// CATEGORY FILTER
if (isset($_POST["category"])) {
    $query = "SELECT cat_id, cat_title FROM categories";
    $result = mysqli_query($con, $query) or die("DB Error: " . mysqli_error($con));
    
    echo '<div class="card mb-3">';
    echo '<div class="card-header bg-dark text-white">Type of Art</div>';
    echo '<ul class="list-group list-group-flush">';
    
    while ($row = mysqli_fetch_assoc($result)) {
        $cid = (int)$row["cat_id"];
        $cat_name = htmlspecialchars($row["cat_title"], ENT_QUOTES, 'UTF-8');
        echo "<li class='list-group-item'>
                <a href='#' class='getcategory d-block text-decoration-none' data-id='$cid'>$cat_name</a>
              </li>";
    }

    echo '</ul>';
    echo '</div>';
    exit();
}
if (isset($_POST["get_selected_category"])) {
    $cat_id = (int)$_POST["cat_id"];
    
    $stmt = $con->prepare("SELECT * FROM products WHERE product_cat = ?");
    $stmt->bind_param("i", $cat_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $title = htmlspecialchars($row["product_title"]);
            $image = htmlspecialchars($row["product_image"]);
            $price = number_format($row["product_price"], 2);
            $pid = (int)$row["product_id"];

            echo "
            <div class='col-md-3 mb-4'>
                <div class='card h-100 border-info'>
                    <img src='product_images/$image' class='img-fluid' style='height: 300px; alt='$title'>
                    <div class='card-body'>
                        <h5 class='card-title'>$title</h5>
                        <p class='card-text'>$$price</p>
                       <button class='btn btn-danger btn-sm' id='product' pid='$pid'>
                       <i class='bi bi-cart-plus'></i> Add to Cart
                     </button>

                    </div>
                </div>
            </div>";
        }
    } else {
        echo "<div class='col-12'><div class='alert alert-warning'>No artworks found for this category.</div></div>";
    }

    $stmt->close();
    exit();
}

// BRAND FILTER

if (isset($_POST["brand"])) {
    $query = "SELECT brand_id, brand_title FROM brands";
    $result = mysqli_query($con, $query) or die("DB Error: " . mysqli_error($con));
     echo '<div class="card mb-3">';
     echo '<div class="card-header bg-dark text-white">Artist</div>';
     echo '<ul class="list-group list-group-flush">';
    while ($row = mysqli_fetch_assoc($result)) {
        $bid = (int)$row["brand_id"];
        $brand_name = htmlspecialchars($row["brand_title"]);
        echo "<li class='list-group-item'><a href='#' class='selectBrand text-decoration-none' bid='$bid'>$brand_name</a></li>";
    }
    echo '</ul>';
    echo '</div>';
    exit();
}
if (isset($_POST["selectBrand"])) {
    $bid = (int)$_POST["brand_id"];

    $stmt = $con->prepare("SELECT * FROM products WHERE product_brand = ?");
    $stmt->bind_param("i", $bid);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $pid = $row["product_id"];
        $title = htmlspecialchars($row["product_title"]);
        $price = number_format($row["product_price"], 2);
        $image = htmlspecialchars($row["product_image"]);

         echo "
            <div class='col-md-3 mb-4'>
                <div class='card h-100 border-info'>
                    <img src='product_images/$image' class='img-fluid' style='height: 300px; alt='$title'>
                    <div class='card-body'>
                        <h5 class='card-title'>$title</h5>
                        <p class='card-text'>$$price</p>
                       <button class='btn btn-danger btn-sm' id='product' pid='$pid'>
                       <i class='bi bi-cart-plus'></i> Add to Cart
                     </button>

                    </div>
                </div>
            </div>";
    }
    exit();
}

// PAGINATION
if (isset($_POST["page"])) {
    $sql = "SELECT COUNT(*) AS total FROM products";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
    $count = $row['total'];
    $pages = ceil($count / 9);

    for ($i = 1; $i <= $pages; $i++) {
        echo "<li><a href='#' page='$i' id='page'>$i</a></li>";
    }
}
if (isset($_POST["getProduct"])) {
    $limit = 9;
    $start = 0;

    if (isset($_POST["setPage"])) {
        $page = (int)$_POST["pageNumber"];
        $start = ($page - 1) * $limit;
    }

    $stmt = $con->prepare("SELECT product_id, product_cat, product_brand, product_title, product_price, product_image FROM products LIMIT ?, ?");
    $stmt->bind_param("ii", $start, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $pro_id = $row['product_id'];
        $pro_title = htmlspecialchars($row['product_title']);
        $pro_price = number_format($row['product_price'], 2);
        $pro_image = htmlspecialchars($row['product_image']);

        echo "
            <div class='col-md-3 mb-4'>
                <div class='card h-100 border-info'>
                    <div class='card-header bg-info text-white fw-bold'>
                        $pro_title
                    </div>
                    <div class='card-body text-center'>
                        <img src='product_images/$pro_image' class='img-fluid' style='height: 300px; object-fit: cover;' onerror=\"this.onerror=null;this.src='product_images/placeholder.png';\">
                    </div>
                    <div class='card-footer d-flex justify-content-between align-items-center'>
                        <span class='fw-semibold text-muted'>\$$pro_price</span>
                        <button pid='$pro_id' class='btn btn-danger btn-sm add-to-cart' id='product'><i class='bi bi-cart-plus'></i>Add to Cart</button>
                    </div>
                </div>
            </div>
        ";
    }
    $stmt->close();
}

if (isset($_POST["get_selected_Category"]) || isset($_POST["selectBrand"]) || isset($_POST["search"])) {
    $sql = "";
    $params = [];

    if (isset($_POST["get_selected_Category"])) {
        $cat_id = (int)$_POST["cat_id"];
        $sql = "SELECT product_id, product_title, product_price, product_image FROM products WHERE product_cat = ?";
        $params = [$cat_id];
    } elseif (isset($_POST["selectBrand"])) {
        $brand_id = (int)$_POST["brand_id"];
        $sql = "SELECT product_id, product_title, product_price, product_image FROM products WHERE product_brand = ?";
        $params = [$brand_id];
    } elseif (isset($_POST["search"])) {
        $keyword = "%" . mysqli_real_escape_string($con, $_POST["keyword"]) . "%";
        $sql = "SELECT product_id, product_title, product_price, product_image FROM products WHERE product_keywords LIKE ?";
        $params = [$keyword];
    }
    if ($sql && $params) {
        $stmt = $con->prepare($sql);
        $types = str_repeat("s", count($params));
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $pro_id = $row['product_id'];
            $pro_title = htmlspecialchars($row['product_title']);
            $pro_price = number_format($row['product_price'], 2);
            $pro_image = htmlspecialchars($row['product_image']);

            echo "
                <div class='col-md-4 mb-4'>
                    <div class='card h-100 shadow-sm'>
                        <img src='product_images/$pro_image' class='card-img-top' alt='$pro_title' style='height:310px; object-fit:cover;'>
                        <div class='card-body d-flex flex-column'>
                            <h5 class='card-title'>$pro_title</h5>
                            <p class='card-text fw-bold text-primary'>\$ $pro_price</p>
                        <button pid='$pro_id' class='btn btn-danger btn-sm add-to-cart' id='product'><i class='bi bi-cart-plus'></i>Add to Cart</button>
                        </div>
                    </div>
                </div>
            ";
        }
        $stmt->close();
    }
}

if (isset($_POST["addToCart"])) {
    $p_id = (int)$_POST["proId"];

    if (isset($_SESSION["uid"])) {
        $user_id = (int)$_SESSION["uid"];

        $stmt = $con->prepare("SELECT id FROM cart WHERE p_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $p_id, $user_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<div class='alert alert-warning'><b>Product already in cart</b></div>";
        } else {
            $stmt = $con->prepare("INSERT INTO cart (p_id, ip_add, user_id, qty) VALUES (?, ?, ?, 1)");
            $stmt->bind_param("isi", $p_id, $ip_add, $user_id);
            if ($stmt->execute()) {
                echo "<div class='alert alert-success'><b>Product added to cart!</b></div>";
            }
        }
        $stmt->close();
    } else {
        // Guest logic
        $stmt = $con->prepare("SELECT id FROM cart WHERE ip_add = ? AND p_id = ? AND user_id = -1");
        $stmt->bind_param("si", $ip_add, $p_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<div class='alert alert-warning'><b>Product already in cart</b></div>";
        } else {
            $stmt = $con->prepare("INSERT INTO cart (p_id, ip_add, user_id, qty) VALUES (?, ?, -1, 1)");
            $stmt->bind_param("is", $p_id, $ip_add);
            if ($stmt->execute()) {
                echo "<div class='alert alert-success'><b>Product added to cart!</b></div>";
            }
        }
        $stmt->close();
    }
}
if (isset($_POST["count_item"])) {
    if (isset($_SESSION["uid"])) {
        $uid = (int)$_SESSION["uid"];
        $stmt = $con->prepare("SELECT COUNT(*) AS count_item FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $uid);
    } else {
        $stmt = $con->prepare("SELECT COUNT(*) AS count_item FROM cart WHERE ip_add = ? AND user_id < 0");
        $stmt->bind_param("s", $ip_add);
    }

    $stmt->execute();
    $stmt->bind_result($count_item);
    $stmt->fetch();
    echo $count_item;
    $stmt->close();
    exit();
}
if (isset($_POST["Common"]) && isset($_POST["getCartItem"])) {
    if (isset($_SESSION["uid"])) {
        $uid = (int)$_SESSION["uid"];
        $stmt = $con->prepare("
            SELECT p.product_id, p.product_title, p.product_price, p.product_image, c.qty 
            FROM products p
            JOIN cart c ON p.product_id = c.p_id 
            WHERE c.user_id = ?");
        $stmt->bind_param("i", $uid);
    } else {
        $stmt = $con->prepare("
            SELECT p.product_id, p.product_title, p.product_price, p.product_image, c.qty 
            FROM products p
            JOIN cart c ON p.product_id = c.p_id 
            WHERE c.ip_add = ? AND c.user_id < 0");
        $stmt->bind_param("s", $ip_add);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $n = 0;

    while ($row = $result->fetch_assoc()) {
        $n++;
        $product_title = htmlspecialchars($row['product_title']);
        $product_image = htmlspecialchars($row['product_image']);
        $product_price = number_format($row['product_price'], 2);

        echo "
        <div class='row mb-2'>
            <div class='col-2'>$n</div>
            <div class='col-3'>
                <img src='product_images/$product_image' class='img-fluid' onerror=\"this.onerror=null;this.src='product_images/placeholder.png';\">
            </div>
            <div class='col-4'>$product_title</div>
            <div class='col-3'>\$$product_price</div>
        </div>";
    }

    if ($n > 0) {
        echo "<div class='text-end mt-3'>
                <a href='cart.php' class='btn btn-warning btn-sm'>
                    <i class='bi bi-pencil'></i> Edit Cart
                </a>
              </div>";
    }
    $stmt->close();
    exit();
}
   if(isset($_POST["checkOutDetails"])) {
     if (isset($_SESSION["uid"])) {
        $uid = (int)$_SESSION["uid"];
        $stmt = $con->prepare("
            SELECT p.product_id, p.product_title, p.product_price, p.product_image, c.id, c.qty 
            FROM products p
            JOIN cart c ON p.product_id = c.p_id 
            WHERE c.user_id = ?");
        $stmt->bind_param("i", $uid);
    } else {
        $stmt = $con->prepare("
            SELECT p.product_id, p.product_title, p.product_price, p.product_image, c.id, c.qty 
            FROM products p
            JOIN cart c ON p.product_id = c.p_id 
            WHERE c.ip_add = ? AND c.user_id < 0");
        $stmt->bind_param("s", $ip_add);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $n = 0;

    echo "<form method='post' action='login_form.php'>";

    while ($row = $result->fetch_assoc()) {
        $n++;
        $product_id = $row["product_id"];
        $product_title = htmlspecialchars($row["product_title"]);
        $product_image = htmlspecialchars($row["product_image"]);
        $qty = (int)$row["qty"];
        $price = number_format($row["product_price"], 2);

        echo "
        <div class='row mb-3 align-items-center'>
            <div class='col-md-2'>
                <div class='btn-group'>
                    <button class='btn btn-outline-danger btn-sm remove' remove_id='$product_id'><i class='bi bi-trash'></i></button>
                    <button class='btn btn-outline-primary btn-sm update' update_id='$product_id'><i class='bi bi-check-lg'></i></button>
                </div>
            </div>
            <input type='hidden' name='product_id[]' value='$product_id'>
            <div class='col-md-2'>
                <img src='product_images/$product_image' class='img-fluid'>
            </div>
            <div class='col-md-2'>$product_title</div>
            <div class='col-md-2'><input type='number' class='form-control qty' min='1' value='$qty'></div>
            <div class='col-md-2'><input type='text' class='form-control price' value='$price' readonly></div>
            <div class='col-md-2'><input type='text' class='form-control total' value='$price' readonly></div>
        </div>";
    }

    echo "<div class='row mt-4'><div class='col-md-8'></div><div class='col-md-4 text-end'><div class='fw-bold fs-5 net_total'></div>";

    if (!isset($_SESSION["uid"])) {
        echo "<button type='submit' name='login_user_with_product' class='btn btn-info btn-lg mt-2'>Ready to Checkout</button>";
        echo "</div></form>";
    } else {
        // PayPal form
        echo "</div></form><form action='https://www.sandbox.paypal.com/cgi-bin/webscr' method='post'>
            <input type='hidden' name='cmd' value='_cart'>
            <input type='hidden' name='business' value='shoppingcart@khanstore.com'>
            <input type='hidden' name='upload' value='1'>";

        $stmt->execute(); // re-execute for PayPal loop
        $result = $stmt->get_result();
        $x = 0;
        while ($row = $result->fetch_assoc()) {
            $x++;
            $title = htmlspecialchars($row["product_title"]);
            $price = number_format($row["product_price"], 2);
            $qty = $row["qty"];
            echo "
                <input type='hidden' name='item_name_$x' value='$title'>
                <input type='hidden' name='item_number_$x' value='$x'>
                <input type='hidden' name='amount_$x' value='$price'>
                <input type='hidden' name='quantity_$x' value='$qty'>";
        }

        echo "
            <input type='hidden' name='return' value='http://localhost/project1/payment_success.php'/>
            <input type='hidden' name='notify_url' value='http://localhost/project1/payment_success.php'>
            <input type='hidden' name='cancel_return' value='http://localhost/project1/cancel.php'/>
            <input type='hidden' name='currency_code' value='USD'/>
            <input type='hidden' name='custom' value='{$_SESSION["uid"]}'/>
            <button type='submit' class='btn btn-success btn-lg float-end mt-2'>
                <i class='bi bi-paypal'></i> Pay with PayPal
            </button>
        </form>";
    }

    $stmt->close();   
}
if (isset($_POST["removeItemFromCart"])) {
    $remove_id = (int)$_POST["rid"];
    $ip_add = getenv("REMOTE_ADDR");
    if (isset($_SESSION["uid"])) {
        $uid = (int)$_SESSION["uid"];
        $stmt = $con->prepare("DELETE FROM cart WHERE p_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $remove_id, $uid);
    } else {
        $stmt = $con->prepare("DELETE FROM cart WHERE p_id = ? AND ip_add = ?");
        $stmt->bind_param("is", $remove_id, $ip_add);
    }

    if ($stmt->execute()) {
        echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Product is removed from cart
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
';
    }
    $stmt->close();
    exit();
}
if (isset($_POST["updateCartItem"])) {
    $update_id = (int)$_POST["update_id"];
    $qty = (int)$_POST["qty"];

    if ($qty < 1) {
        $qty = 1;
    }

    if (isset($_SESSION["uid"])) {
        $uid = (int)$_SESSION["uid"];
        $stmt = $con->prepare("UPDATE cart SET qty = ? WHERE p_id = ? AND user_id = ?");
        $stmt->bind_param("iii", $qty, $update_id, $uid);
    } else {
        $stmt = $con->prepare("UPDATE cart SET qty = ? WHERE p_id = ? AND ip_add = ?");
        $stmt->bind_param("iis", $qty, $update_id, $ip_add);
    }

    if ($stmt->execute()) {
        echo "
            <div class='alert alert-info'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Product quantity updated</b>
            </div>
        ";
    }

    $stmt->close();
    exit();
}



