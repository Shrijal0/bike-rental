<?php
session_start(); // Find the current session

// 1. Remove all session variables
session_unset();

// 2. Destroy the session entirely
session_destroy();

// 3. Redirect the user to the login page
header("Location: login.php");
exit();
?>