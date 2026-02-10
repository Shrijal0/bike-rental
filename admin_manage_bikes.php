<?php
session_start();
include 'include/db_connect.php';

// 1. Admin Protection
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied.");
}

// 2. Handle Add New Bike
if (isset($_POST['add_bike'])) {
    $name = mysqli_real_escape_string($conn, $_POST['bike_name']);
    $cat = $_POST['category'];
    $price = $_POST['price'];

    $sql = "INSERT INTO bikes (bike_name, category, price_per_hour, status) VALUES ('$name', '$cat', '$price', 'available')";
    mysqli_query($conn, $sql);
    header("Location: admin_manage_bikes.php?success=1");
}

// 3. Handle Delete Bike
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM bikes WHERE id = '$id'");
    header("Location: admin_manage_bikes.php?deleted=1");
}

// 4. Fetch All Bikes
$result = mysqli_query($conn, "SELECT * FROM bikes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bikes - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f0f2f5; }
        .sidebar { width: 250px; background: #1d3557; color: white; height: 100vh; padding: 20px; position: fixed; }
        .main-content { margin-left: 270px; padding: 30px; width: calc(100% - 270px); }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 10px; margin: 10px 0; border-radius: 5px; }
        .sidebar a:hover { background: #457b9d; }
        
        .add-form { background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .add-form input, .add-form select { padding: 10px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-add { background: #2e7d32; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        
        table { width: 100%; background: white; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #666; }
        .btn-delete { color: #d32f2f; text-decoration: none; font-weight: bold; border: 1px solid #d32f2f; padding: 5px 10px; border-radius: 4px; font-size: 0.8em; }
        .btn-delete:hover { background: #d32f2f; color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>BikeAdmin</h2>
    <hr>
    <a href="admin_dashboard.php">📊 Dashboard</a>
    <a href="admin_manage_bikes.php" style="background: #457b9d;">🚲 Manage Bikes</a>
    <a href="admin_bookings.php">📝 All Bookings</a>
    <a href="index.php">🌐 View Website</a>
    <a href="logout.php" style="margin-top: 50px; background: #d32f2f;">Logout</a>
</div>

<div class="main-content">
    <h1>Inventory Management</h1>

    <div class="add-form">
        <h3>Add New Bike</h3>
        <form action="" method="POST">
            <input type="text" name="bike_name" placeholder="Bike Name (e.g. Pulsar 220)" required>
            <select name="category">
                <option value="City">City Bike</option>
                <option value="Mountain">Mountain Bike</option>
                <option value="Electric">Electric Bike</option>
            </select>
            <input type="number" name="price" placeholder="Price per Hour (Rs.)" required>
            <button type="submit" name="add_bike" class="btn-add">+ Add Bike</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Bike Name</th>
                <th>Category</th>
                <th>Price/Hr</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><strong><?php echo $row['bike_name']; ?></strong></td>
                <td><?php echo $row['category']; ?></td>
                <td>Rs. <?php echo number_format($row['price_per_hour'], 2); ?></td>
                <td><span style="color: green;">● Available</span></td>
                <td>
                    <a href="admin_manage_bikes.php?delete=<?php echo $row['id']; ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Are you sure you want to delete this bike?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>