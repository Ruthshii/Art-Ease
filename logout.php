<?php
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session completely
session_unset();
session_destroy();

// Prevent caching (optional but helps in some browsers)
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 1 Jan 2000 00:00:00 GMT");

// Redirect to home
header("Location: index.php");
exit();
?>
