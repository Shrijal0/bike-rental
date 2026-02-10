<?php
session_start();
include 'include/db_connect.php'; // Double check if it's 'include' or 'includes'

// 1. MUST CHECK: If user_id is not in session, they must login again
if (!isset($_SESSION['user_id'])) {
    die("Error: You must be logged in to book a bike. <a href='login.php'>Login here</a>");
}

// 2. Get the Bike ID from the URL safely
if (isset($_GET['id'])) {
    $bike_id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM bikes WHERE id = '$bike_id'";
    $result = mysqli_query($conn, $query);
    $bike = mysqli_fetch_assoc($result);
} else {
    die("No bike selected.");
}

// 3. Handle the Booking Form Submission
if (isset($_POST['confirm_booking'])) {
    $user_id = $_SESSION['user_id']; // This is now safe because of the check above
    $pickup_date = $_POST['pickup_date'];
    $hours = $_POST['hours'];
    $total = $hours * $bike['price_per_hour'];

    // Use backticks for table and column names to avoid SQL errors
    $sql = "INSERT INTO bookings (user_id, bike_id, pickup_date, duration_hours, total_price) 
            VALUES ('$user_id', '$bike_id', '$pickup_date', '$hours', '$total')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking Successful! Total: Rs. $total'); window.location.href='my_bookings.php';</script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Booking - Nepal Bike Rental</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .checkout-card { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .bike-summary { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-confirm { background: #d32f2f; color: white; border: none; width: 100%; padding: 15px; margin-top: 20px; cursor: pointer; border-radius: 5px; font-size: 1.1em; }
    </style>
</head>
<body>

<div class="checkout-card">
    <div class="bike-summary">
        <h2>Confirm Your Rental</h2>
        <p><strong>Bike:</strong> <?php echo $bike['bike_name']; ?></p>
        <p><strong>Rate:</strong> Rs. <?php echo number_format($bike['price_per_hour'], 2); ?> / hour</p>
    </div>

    <form action="" method="POST">
        <label>Select Pickup Date & Time:</label>
        <input type="datetime-local" name="pickup_date" required min="<?php echo date('Y-m-d\TH:i'); ?>">

        <label>How many hours?</label>
        <input type="number" name="hours" min="1" max="24" value="1" required>

        <button type="submit" name="confirm_booking" class="btn-confirm">Book Now (Pay on Pickup)</button>
    </form>
    
    <p align="center"><a href="index.php">Cancel</a></p>
</div>

</body>
</html>