<?php
session_start();
include 'include/db_connect.php';

// Protection: Optional for home page, but good if you want only logged-in users to see bikes
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bike Rental - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">
        <a href="index.php">🇳🇵 Nepal Bike Rental</a>
    </div>

    <div class="nav-links">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span>Namaste, <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="profile.php">My Profile</a>

            <?php if($_SESSION['role'] === 'admin'): ?>
                <a href="admin_dashboard.php" class="admin-btn">Admin Dashboard</a>
            <?php endif; ?>

            <a href="logout.php" style="color: #ffb3b3;">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="reg-btn">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="search-section">
    <h2>Find Your Perfect Ride in Nepal</h2>
    <form action="search_results.php" method="GET" class="search-form">
        <input type="text" name="query" placeholder="Search for bikes (e.g. Pulsar, Giant, Electric...)" required>
        <button type="submit">Search</button>
    </form>
</div>

<h2>Bikes for Rent</h2>

<div class="bike-container">
    <div class="bike-card">
        <img src="assets/images/mountain_bike.jpg" alt="Mountain Bikes">
        <h3>Mountain Bikes</h3>
        <p>Built for the rugged outdoors.</p>
        <a href="category_view.php?type=Mountain" class="book-btn">View Mountain Bikes</a>
    </div>

    <div class="bike-card">
        <img src="assets/images/city_bike.jpg" alt="City Bikes">
        <h3>City Bikes</h3>
        <p>Perfect for urban cruising.</p>
        <a href="category_view.php?type=City" class="book-btn">View City Bikes</a>
    </div>

    <div class="bike-card">
        <img src="assets/images/e_bike.jpg" alt="Electric Bikes">
        <h3>Electric Bikes</h3>
        <p>Effortless riding with a boost.</p>
        <a href="category_view.php?type=Electric" class="book-btn">View Electric Bikes</a>
    </div>
</div>

</body>
</html>