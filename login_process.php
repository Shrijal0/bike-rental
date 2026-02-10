<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start(); // Start the "ID card" session
include 'include/db_connect.php';

if (isset($_POST['login_btn'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Search the database for this username
    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Check if the typed password matches the hashed password in DB
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            
            header("Location: index.php"); // Send them to the home page
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No user found with that name!";
    }
}
?>