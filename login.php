<?php
// 1. Error Reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Start the Session
session_start();

// 3. Include Database Connection
include 'include/db_connect.php'; 

// 4. Handle the Login Process
if (isset($_POST['login_btn'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Check password
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id']; 
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password. Please try again.";
        }
    } else {
        $error = "No user found with that username.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Nepal Bike Rental</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">

<div class="auth-container">
    <h2>Login to Rent</h2>

    <?php if(isset($error)): ?>
        <div class="error-msg" style="color: #d32f2f; background: #ffebee; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9em;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="auth-form">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login_btn" class="auth-btn">Login</button>
    </form>
    
    <div class="auth-footer">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
        <p><a href="index.php" style="font-weight: normal; font-size: 0.8em; text-decoration: none; color: #666;">← Back to Home</a></p>
    </div>
</div>

</body>
</html>