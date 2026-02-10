<?php
session_start();
include 'include/db_connect.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = mysqli_real_escape_string($conn, $_GET['id']);
$user_id = $_SESSION['user_id'];

// We ensure the booking belongs to the logged-in user before deleting
$sql = "DELETE FROM bookings WHERE id = '$booking_id' AND user_id = '$user_id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Booking cancelled successfully.'); window.location.href='active_bookings.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>