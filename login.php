<?php
session_start();
include "db.php";

// Login script
if (isset($_POST["email"]) && isset($_POST["password"])) {
    $email = trim($_POST["email"]);
    $password = md5(trim($_POST["password"])); // still using MD5, but bcrypt is recommended for production

    $stmt = $con->prepare("SELECT user_id, first_name FROM user_info WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $first_name);
        $stmt->fetch();
        $_SESSION["uid"] = $user_id;
        $_SESSION["name"] = $first_name;

        $ip_add = getenv("REMOTE_ADDR");

        // Handle cart items from cookie if user logged in from cart page
        if (isset($_COOKIE["product_list"])) {
            $product_list = json_decode(stripslashes($_COOKIE["product_list"]), true);

            foreach ($product_list as $product_id) {
                // Check if the product already exists in user's cart
                $stmt_check = $con->prepare("SELECT id FROM cart WHERE user_id = ? AND p_id = ?");
                $stmt_check->bind_param("ii", $user_id, $product_id);
                $stmt_check->execute();
                $stmt_check->store_result();

                if ($stmt_check->num_rows < 1) {
                    // Update guest cart item to this user's ID
                    $stmt_update = $con->prepare("UPDATE cart SET user_id = ? WHERE ip_add = ? AND user_id = -1 AND p_id = ?");
                    $stmt_update->bind_param("isi", $user_id, $ip_add, $product_id);
                    $stmt_update->execute();
                    $stmt_update->close();
                } else {
                    // Remove guest duplicate cart item
                    $stmt_delete = $con->prepare("DELETE FROM cart WHERE user_id = -1 AND ip_add = ? AND p_id = ?");
                    $stmt_delete->bind_param("si", $ip_add, $product_id);
                    $stmt_delete->execute();
                    $stmt_delete->close();
                }

                $stmt_check->close();
            }

            setcookie("product_list", "", time() - 3600, "/");
            echo "cart_login";
            exit();
        }

        echo "login_success";
        exit();
    } else {
        echo "<span class='text-danger'>Please register before login!</span>";
        exit();
    }
}
?>
