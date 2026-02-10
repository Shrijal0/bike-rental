<?php
session_start();
include 'include/db_connect.php';

// Get the search term
$search = "";
if (isset($_GET['query'])) {
    $search = mysqli_real_escape_string($conn, $_GET['query']);
}

// SQL: Search by name OR category
$query = "SELECT * FROM bikes WHERE (bike_name LIKE '%$search%' OR category LIKE '%$search%') AND status = 'available'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results - Nepal Bike Rental</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 900px; margin: auto; }
        .bike-card { background: white; padding: 20px; margin-bottom: 15px; border-radius: 8px; display: flex; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .bike-card img { width: 150px; height: 100px; object-fit: cover; border-radius: 5px; margin-right: 20px; }
        .bike-info { flex: 1; }
        .price { color: #d32f2f; font-weight: bold; font-size: 1.2em; }
        .btn-book { background: #1d3557; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" style="text-decoration:none; color:#666;">← Back to Home</a>
    <h1>Search Results for "<?php echo htmlspecialchars($search); ?>"</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($bike = mysqli_fetch_assoc($result)): ?>
            <?php 
                // Determine image based on category (reusing your logic)
                $img = "c_bike.jpg";
                if($bike['category'] == 'Mountain') $img = "m_bike.jpg";
                if($bike['category'] == 'Electric') $img = "e_bike.jpg";
            ?>
            <div class="bike-card">
                <img src="assets/images/<?php echo $img; ?>" alt="Bike">
                <div class="bike-info">
                    <h3><?php echo $bike['bike_name']; ?></h3>
                    <p>Category: <?php echo $bike['category']; ?></p>
                    <p class="price">Rs. <?php echo number_format($bike['price_per_hour'], 2); ?> / hr</p>
                </div>
                <a href="book_final.php?id=<?php echo $bike['id']; ?>" class="btn-book">Rent Now</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="background: white; padding: 40px; text-align: center; border-radius: 8px;">
            <p>No bikes found matching your search. Try a different keyword!</p>
            <a href="index.php" style="color:#d32f2f;">View all categories</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>