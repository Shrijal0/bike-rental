<?php
session_start();
include 'include/db_connect.php';

// 1. Admin Protection
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied: You do not have permission to view this page.");
}

// 2. Fetch All Bookings (including user and bike details)
$sql = "SELECT bookings.*, users.username, users.profile_pic, bikes.bike_name, bikes.category 
        FROM bookings 
        JOIN users ON bookings.user_id = users.id 
        JOIN bikes ON bookings.bike_id = bikes.id 
        ORDER BY bookings.pickup_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Master Bookings - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f0f2f5; }
        .sidebar { width: 250px; background: #1d3557; color: white; height: 100vh; padding: 20px; position: fixed; }
        .main-content { margin-left: 270px; padding: 30px; width: calc(100% - 270px); }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 10px; margin: 10px 0; border-radius: 5px; }
        .sidebar a:hover { background: #457b9d; }
        
        table { width: 100%; background: white; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #555; font-size: 0.9em; }
        
        .user-cell { display: flex; align-items: center; gap: 10px; }
        .mini-avatar { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; background: #ddd; }
        
        .status-pill { padding: 4px 10px; border-radius: 20px; font-size: 0.8em; font-weight: bold; }
        .upcoming { background: #e3f2fd; color: #1976d2; }
        .past { background: #f5f5f5; color: #757575; }
        .price { font-weight: bold; color: #2e7d32; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>BikeAdmin</h2>
    <hr>
    <a href="admin_dashboard.php">📊 Dashboard</a>
    <a href="admin_manage_bikes.php">🚲 Manage Bikes</a>
    <a href="admin_bookings.php" style="background: #457b9d;">📝 All Bookings</a>
    <a href="index.php">🌐 View Website</a>
    <a href="logout.php" style="margin-top: 50px; background: #d32f2f;">Logout</a>
</div>

<div class="main-content">
    <h1>Master Booking List</h1>
    <p>Viewing all rental transactions in the system.</p>

    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Bike Rented</th>
                <th>Pickup Date & Time</th>
                <th>Duration</th>
                <th>Total Revenue</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <?php 
                // Logic to check if booking is in the past or future
                $is_past = strtotime($row['pickup_date']) < time();
            ?>
            <tr>
                <td>#BK-<?php echo $row['id']; ?></td>
                <td>
                    <div class="user-cell">
                        <img src="assets/profiles/<?php echo !empty($row['profile_pic']) ? $row['profile_pic'] : '../images/user_icon.png'; ?>" class="mini-avatar">
                        <?php echo $row['username']; ?>
                    </div>
                </td>
                <td>
                    <strong><?php echo $row['bike_name']; ?></strong><br>
                    <small style="color: #888;"><?php echo $row['category']; ?></small>
                </td>
                <td><?php echo date('M d, Y - h:i A', strtotime($row['pickup_date'])); ?></td>
                <td><?php echo $row['duration_hours']; ?> hrs</td>
                <td class="price">Rs. <?php echo number_format($row['total_price'], 2); ?></td>
                <td>
                    <?php if($is_past): ?>
                        <span class="status-pill past">Completed</span>
                    <?php else: ?>
                        <span class="status-pill upcoming">Upcoming</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>