<?php
session_start();
include 'include/db_connect.php';

// 1. Protection: Only allow Admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied: Admins Only. <a href='index.php'>Go Home</a>");
}

// 2. Fetch Stats
$bike_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bikes"))['total'];
$booking_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) as total FROM bookings"))['total'];

// 3. Fetch Recent Bookings
$recent_bookings = mysqli_query($conn, "SELECT bookings.*, users.username, bikes.bike_name 
    FROM bookings 
    JOIN users ON bookings.user_id = users.id 
    JOIN bikes ON bookings.bike_id = bikes.id 
    ORDER BY bookings.booking_date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Nepal Bike Rental</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f0f2f5; }
        .sidebar { width: 250px; background: #1d3557; color: white; height: 100vh; padding: 20px; position: fixed; }
        .main-content { margin-left: 270px; padding: 30px; width: 100%; }
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-top: 5px solid #d32f2f; }
        .stat-card h3 { margin: 0; color: #666; font-size: 0.9em; }
        .stat-card p { font-size: 1.8em; font-weight: bold; margin: 10px 0 0; }
        table { width: 100%; background: white; border-collapse: collapse; margin-top: 20px; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 10px; margin: 10px 0; border-radius: 5px; }
        .sidebar a:hover { background: #457b9d; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>BikeAdmin</h2>
    <hr>
    <a href="admin_dashboard.php">📊 Dashboard</a>
    <a href="admin_manage_bikes.php">🚲 Manage Bikes</a>
    <a href="admin_bookings.php">📝 All Bookings</a>
    <a href="index.php">🌐 View Website</a>
    <a href="logout.php" style="margin-top: 50px; background: #d32f2f;">Logout</a>
</div>

<div class="main-content">
    <h1>Dashboard Overview</h1>
    
    <div class="stat-grid">
        <div class="stat-card">
            <h3>Total Bikes</h3>
            <p><?php echo $bike_count; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Bookings</h3>
            <p><?php echo $booking_count; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p>Rs. <?php echo number_format($total_revenue, 2); ?></p>
        </div>
    </div>

    <h2 style="margin-top: 40px;">Recent Bookings</h2>
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Bike</th>
                <th>Pickup Date</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($recent_bookings)): ?>
            <tr>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['bike_name']; ?></td>
                <td><?php echo date('M d, h:i A', strtotime($row['pickup_date'])); ?></td>
                <td>Rs. <?php echo number_format($row['total_price'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>