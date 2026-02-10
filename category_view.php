<?php
session_start();
include 'include/db_connect.php';

if(!isset($_GET['type'])) {
    header("Location: index.php");
    exit();
}

$category = mysqli_real_escape_string($conn, $_GET['type']); 

// Fetch bikes from that category
$query = "SELECT * FROM bikes WHERE category = '$category' AND status = 'available'";
$result = mysqli_query($conn, $query);

// Logic to determine which image to use based on category
$image_name = "";
if ($category == "Mountain") {
    $image_name = "m_bike.jpg";
} elseif ($category == "Electric") {
    $image_name = "e_bike.jpg";
} else {
    $image_name = "c_bike.jpg";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $category; ?> Bikes - Rental Nepal</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f9f9f9; color: #333; }
        .list-container { max-width: 700px; margin: 40px auto; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); padding: 25px; }
        .bike-item { border-bottom: 1px solid #eee; padding: 15px 0; display: flex; align-items: center; }
        .bike-item:last-child { border-bottom: none; }
        
        /* This ensures your m_bike, e_bike, and c_bike look consistent */
        .bike-img { width: 110px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
        
        .bike-info { flex: 1; margin-left: 20px; }
        .price-tag { font-weight: bold; color: #e63946; font-size: 1.1em; }
        .book-btn { background: #1d3557; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 0.9em; }
    </style>
</head>
<body>

    <div class="list-container">
        <a href="index.php" style="text-decoration:none; color:#1d3557;">← Change Category</a>
        <h1 style="color: #1d3557;">Available <?php echo $category; ?> Bikes</h1>

        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($bike = mysqli_fetch_assoc($result)): ?>
                <div class="bike-item">
                    <img src="assets/images/<?php echo $image_name; ?>" class="bike-img" alt="Bike Image">
                    
                    <div class="bike-info">
                        <h3><?php echo $bike['bike_name']; ?></h3>
                        <span class="price-tag">Rs. <?php echo number_format($bike['price_per_hour'], 2); ?> / hour</span>
                    </div>
                    
                    <a href="book_final.php?id=<?php echo $bike['id']; ?>" class="book-btn">Rent Now</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No bikes found in this category.</p>
        <?php endif; ?>
    </div>

</body>
</html>