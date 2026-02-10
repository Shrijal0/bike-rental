<?php
session_start();
include 'include/db_connect.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];

// Handle Image Upload Logic
if (isset($_POST['upload_btn'])) {
    $target_dir = "assets/profiles/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    // Use the correct input name "profile_img" to match the hidden input below
    if(isset($_FILES["profile_img"]["tmp_name"]) && !empty($_FILES["profile_img"]["tmp_name"])) {
        $file_name = time() . "_" . basename($_FILES["profile_img"]["name"]);
        $target_file = $target_dir . $file_name;

        if (getimagesize($_FILES["profile_img"]["tmp_name"])) {
            if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
                mysqli_query($conn, "UPDATE users SET profile_pic = '$file_name' WHERE id = '$user_id'");
                echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
            }
        }
    }
}

// Fetch current user info
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$display_pic = (!empty($user['profile_pic']) && file_exists("assets/profiles/" . $user['profile_pic'])) 
               ? "assets/profiles/" . $user['profile_pic'] 
               : "assets/images/user_icon.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Nepal Bike Rental</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="profile-body">

<div class="profile-container">
    
    <form action="" method="POST" enctype="multipart/form-data">
        
        <div class="profile-pic-wrapper" onclick="document.getElementById('profile_img_input').click();" title="Click to change photo">
            <img src="<?php echo $display_pic; ?>" class="profile-img" alt="Profile Picture">
            <div class="upload-overlay">
                <span>📷 Change</span>
            </div>
        </div>

        <input type="file" name="profile_img" id="profile_img_input" accept="image/*" style="display:none;" onchange="showSaveBtn()">

        <h1>Namaste, <?php echo $user['username']; ?>!</h1>
        
        <div id="save_btn_container" style="display:none; margin-bottom: 20px;">
            <p id="file_name_display" style="font-size: 0.8em; color: #d32f2f; margin-bottom: 10px;"></p>
            <button type="submit" name="upload_btn" class="btn-update">Save New Photo</button>
            <hr>
        </div>
    </form>

    <p class="user-meta">Registered User since: <?php echo date('M Y', strtotime($user['created_at'] ?? 'now')); ?></p>
    
    <hr>

    <div class="menu-grid">
        <a href="active_bookings.php" class="menu-item">
            Active Rentals
            <small>View upcoming trips</small>
        </a>
        <a href="booking_history.php" class="menu-item">
            Rental History
            <small>View past trips</small>
        </a>
        <a href="index.php" class="menu-item secondary">
            Browse Bikes
            <small>Rent something new</small>
        </a>
        <a href="logout.php" class="menu-item secondary">
            Logout
            <small>End your session</small>
        </a>
    </div>
</div>

<script>
function showSaveBtn() {
    const fileInput = document.getElementById('profile_img_input');
    const saveBtnDiv = document.getElementById('save_btn_container');
    const nameDisplay = document.getElementById('file_name_display');
    
    if (fileInput.files.length > 0) {
        nameDisplay.innerText = "Selected: " + fileInput.files[0].name;
        saveBtnDiv.style.display = "block";
    }
}
</script>

</body>
</html>