<?php
session_start();
include 'include/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// SQL: Get only PAST bookings (where pickup_date is less than NOW)
$sql = "SELECT bookings.*, bikes.bike_name, bikes.category 
        FROM bookings 
        JOIN bikes ON bookings.bike_id = bikes.id 
        WHERE bookings.user_id = '$user_id' AND bookings.pickup_date < NOW()
        ORDER BY bookings.pickup_date DESC";

$result = mysqli_query($conn, $sql);

// Calculate Total Spent across all history
$total_spent_query = "SELECT SUM(total_price) as total FROM bookings WHERE user_id = '$user_id' AND pickup_date < NOW()";
$total_spent_res = mysqli_query($conn, $total_spent_query);
$total_spent_data = mysqli_fetch_assoc($total_spent_res);
$total_spent = $total_spent_data['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking History - Bike Rental Nepal</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #666; padding-bottom: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        
        .summary-card { background: #eee; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #444; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { color: #555; text-transform: uppercase; font-size: 0.85em; }
        
        .past-date { color: #888; font-size: 0.9em; }
        .amt { font-weight: bold; color: #333; }
        .btn-back { text-decoration: none; color: #444; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Rental History</h1>
        <a href="profile.php" class="btn-back">← Back to Profile</a>
    </div>

    <div class="summary-card">
        <strong>Total Spent on Rentals:</strong> 
        <span style="font-size: 1.2em; margin-left: 10px;">Rs. <?php echo number_format($total_spent, 2); ?></span>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Bike</th>
                    <th>Date Rented</th>
                    <th>Duration</th>
                    <th>Amount Paid</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <strong><?php echo $row['bike_name']; ?></strong><br>
                            <small style="color:#999;"><?php echo $row['category']; ?></small>
                        </td>
                        <td class="past-date">
                            <?php echo date('M d, Y', strtotime($row['pickup_date'])); ?>
                        </td>
                        <td><?php echo $row['duration_hours']; ?> hrs</td>
                        <td class="amt">Rs. <?php echo number_format($row['total_price'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#888; padding: 20px;">No past rentals found.</p>
    <?php endif; ?>
</div>

</body>
</html>