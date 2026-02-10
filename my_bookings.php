<?php
session_start();
include 'include/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// SQL: Get only current and future bookings
$sql = "SELECT bookings.*, bikes.bike_name, bikes.category 
        FROM bookings 
        JOIN bikes ON bookings.bike_id = bikes.id 
        WHERE bookings.user_id = '$user_id' AND bookings.pickup_date >= NOW()
        ORDER BY bookings.pickup_date ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings - Bike Rental Nepal</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #d32f2f; margin-bottom: 20px; padding-bottom: 10px; }
        .booking-card { border-left: 5px solid #d32f2f; background: #fff; border-top: 1px solid #eee; border-right: 1px solid #eee; border-bottom: 1px solid #eee; padding: 15px; margin-bottom: 15px; display: flex; justify-content: space-between; border-radius: 0 8px 8px 0; }
        .bike-info h3 { margin: 0; color: #333; }
        .date-info { color: #666; font-size: 0.9em; margin-top: 5px; }
        .price-info { text-align: right; font-weight: bold; color: #2e7d32; }
        .btn-back { text-decoration: none; color: #555; font-size: 0.9em; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>My Current Bookings</h1>
        <a href="profile.php" class="btn-back">← To Profile</a>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="booking-card">
                <div class="bike-info">
                    <h3><?php echo $row['bike_name']; ?></h3>
                    <div class="date-info">
                        <strong>Pickup:</strong> <?php echo date('D, M d - h:i A', strtotime($row['pickup_date'])); ?><br>
                        <strong>Duration:</strong> <?php echo $row['duration_hours']; ?> Hours
                    </div>
                </div>
                <div class="price-info">
                    <p>Total Cost</p>
                    Rs. <?php echo number_format($row['total_price'], 2); ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#888;">You have no active bookings right now.</p>
        <p style="text-align:center;"><a href="index.php" style="color:#d32f2f;">Browse bikes and start riding!</a></p>
    <?php endif; ?>
</div>

</body>
</html>