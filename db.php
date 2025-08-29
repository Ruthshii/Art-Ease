<?php
//declare db variables
$servername = "localhost";
$username = "root";
$password = "";
$db = "artease";

// Create connection
$con = mysqli_connect($servername, $username, $password,$db);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
// Optional: Set charset to support Unicode
mysqli_set_charset($con, "utf8mb4");
?>