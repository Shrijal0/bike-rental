<?php
$host = "localhost";
$user = "root";      // Default for XAMPP
$pass = "";          // Default for XAMPP
$db_name = "bike_rental_db";

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>