<?php
session_start();
include 'include/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// SQL: Only fetch future or current bookings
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
    <title>Active Bookings - Nepal Bike Rental</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #d32f2f; padding-bottom: 10px; margin-bottom: 20px; }
        .booking-card { border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; background: #fff; }
        .bike-details h3 { margin: 0; color: #333; }
        .bike-details p { margin: 5px 0; color: #666; font-size: 0.9em; }
        .price-box { text-align: right; }
        .total-amt { font-size: 1.2em; font-weight: bold; color: #2e7d32; }
        .status-badge { background: #e3f2fd; color: #1976d2; padding: 4px 8px; border-radius: 4px; font-size: 0.75em; text-transform: uppercase; font-weight: bold; }
        .back-btn { text-decoration: none; color: #d32f2f; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Your Active Rentals</h2>
        <a href="profile.php" class="back-btn">← Back to Profile</a>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <<div class="booking-card">
    <div class="bike-details">
        <span class="status-badge">Confirmed</span>
        <h3><?php echo $row['bike_name']; ?></h3>
        <p><strong>Pickup:</strong> <?php echo date('M d, Y | h:i A', strtotime($row['pickup_date'])); ?></p>
        <p><strong>Duration:</strong> <?php echo $row['duration_hours']; ?> Hours</p>
    </div>
    <div class="price-box">
        <p>Total Cost</p>
        <span class="total-amt">Rs. <?php echo number_format($row['total_price'], 2); ?></span>
        
        <div style="margin-top: 10px;">
            <a href="cancel_booking.php?id=<?php echo $row['id']; ?>" 
               onclick="return confirm('Are you sure you want to cancel this booking?');" 
               style="color: #d32f2f; font-size: 0.8em; text-decoration: none; border: 1px solid #d32f2f; padding: 4px 8px; border-radius: 4px;">
               Cancel Booking
            </a>
        </div>
    </div>
</div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 40px;">
            <p>You have no active bookings at the moment.</p>
            <a href="index.php" style="color: #1976d2;">Go find a bike to rent!</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>