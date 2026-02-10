<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'include/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Status</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">

<div class="auth-container">
    <?php
    if (isset($_POST['register_btn'])) {
        $user = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        
        // Match the variable name to your SQL query
        $hashed_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Check if email already exists
        $checkEmail = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        
        if (mysqli_num_rows($checkEmail) > 0) {
            echo "<h2 style='color: #d32f2f;'>Error!</h2>";
            echo "<p>This email is already registered.</p>";
            echo "<a href='register.php' class='auth-btn' style='text-decoration:none; display:block;'>Try Again</a>";
        } else {
            $sql = "INSERT INTO users (username, email, password, role) VALUES ('$user', '$email', '$hashed_pass', 'user')";

            if (mysqli_query($conn, $sql)) {
                echo "<h2 style='color: #28a745;'>Success!</h2>";
                echo "<p>Your account for <strong>$user</strong> has been created.</p>";
                echo "<br>";
                echo "<a href='login.php' class='auth-btn' style='text-decoration:none; display:block;'>Login Now</a>";
            } else {
                echo "<h2 style='color: #d32f2f;'>Database Error</h2>";
                echo "<p>" . mysqli_error($conn) . "</p>";
                echo "<a href='register.php' class='auth-btn' style='text-decoration:none; display:block;'>Go Back</a>";
            }
        }
    } else {
        // If someone tries to access this file directly without posting data
        header("Location: register.php");
        exit();
    }
    ?>
</div>

</body>
</html>