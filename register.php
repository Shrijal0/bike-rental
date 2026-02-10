<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Nepal Bike Rental</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">

<div class="auth-container">
    <h2>Create an Account</h2>
    
    <form action="signup_process.php" method="POST" class="auth-form">
        <input type="text" name="username" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Create Password" required>
        
        <button type="submit" name="register_btn" class="auth-btn">Sign Up</button>
    </form>
    
    <div class="auth-footer">
        <p>Already have an account? <a href="login.php">Login here</a></p>
        <p><a href="index.php" style="font-weight: normal; font-size: 0.8em;">← Back to Home</a></p>
    </div>
</div>

</body>
</html>