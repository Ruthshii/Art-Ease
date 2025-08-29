<?php
session_start();
include "db.php";

if (isset($_POST["f_name"])) {
    $f_name = trim($_POST["f_name"]);
    $l_name = trim($_POST["l_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $repassword = $_POST["repassword"];
    $mobile = trim($_POST["mobile"]);
    $address1 = trim($_POST["address1"]);
    $address2 = trim($_POST["address2"]);

    $name = "/^[a-zA-Z ]+$/";
    $emailValidation = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9]+(\.[a-z]{2,4})$/";
    $number = "/^[0-9]+$/";

    // Validate required fields
    if (empty($f_name) || empty($l_name) || empty($email) || empty($password) || empty($repassword) ||
        empty($mobile) || empty($address1) || empty($address2)) {
        echo "<div class='alert alert-warning'>Please fill all fields.</div>";
        exit();
    }

    if (!preg_match($name, $f_name)) {
        echo "<div class='alert alert-warning'>First name <b>$f_name</b> is not valid.</div>";
        exit();
    }

    if (!preg_match($name, $l_name)) {
        echo "<div class='alert alert-warning'>Last name <b>$l_name</b> is not valid.</div>";
        exit();
    }

    if (!preg_match($emailValidation, $email)) {
        echo "<div class='alert alert-warning'>Email <b>$email</b> is not valid.</div>";
        exit();
    }

    if (strlen($password) < 8 || strlen($repassword) < 8) {
        echo "<div class='alert alert-warning'>Password must be at least 8 characters.</div>";
        exit();
    }

    if ($password !== $repassword) {
        echo "<div class='alert alert-warning'>Passwords do not match.</div>";
        exit();
    }

    if (!preg_match($number, $mobile)) {
        echo "<div class='alert alert-warning'>Mobile number <b>$mobile</b> is not valid.</div>";
        exit();
    }

    if (strlen($mobile) !== 10) {
        echo "<div class='alert alert-warning'>Mobile number must be exactly 10 digits.</div>";
        exit();
    }

    // Check if email already exists
    $stmt = $con->prepare("SELECT user_id FROM user_info WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<div class='alert alert-danger'>Email already exists. Please use a different one.</div>";
        $stmt->close();
        exit();
    }
    $stmt->close();

    // Hash password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $con->prepare("INSERT INTO user_info (first_name, last_name, email, password, mobile, address1, address2) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $f_name, $l_name, $email, $hashed_password, $mobile, $address1, $address2);
    if ($stmt->execute()) {
        $_SESSION["uid"] = $stmt->insert_id;
        $_SESSION["name"] = $f_name;

        // Update cart for this session IP
        $ip_add = getenv("REMOTE_ADDR");
        $update_stmt = $con->prepare("UPDATE cart SET user_id = ? WHERE ip_add = ? AND user_id = -1");
        $update_stmt->bind_param("is", $_SESSION["uid"], $ip_add);
        $update_stmt->execute();
        $update_stmt->close();

        echo "register_success";
        exit();
    } else {
        echo "<div class='alert alert-danger'>Registration failed. Please try again later.</div>";
        exit();
    }
    $stmt->close();
}
