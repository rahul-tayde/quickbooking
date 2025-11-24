<?php
session_start();
require 'db_connection.php';

// Ensure user is logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Get POST data
$booking_id = $_POST['booking_id'] ?? '';
$email = $_POST['email'] ?? '';

// Validate email match
if ($_SESSION['user_email'] !== $email) {
    $_SESSION['error'] = "Unauthorized request.";
    header("Location: my_bookings.php");
    exit();
}

// Cancel booking
$stmt = $con->prepare("DELETE FROM bookings WHERE booking_id = ? AND email = ?");
$stmt->bind_param("is", $booking_id, $email);
if ($stmt->execute()) {
    // Optional: delete passengers too
    $delete_passengers = $con->prepare("DELETE FROM passengers WHERE booking_id = ?");
    $delete_passengers->bind_param("i", $booking_id);
    $delete_passengers->execute();

    $_SESSION['success'] = "Booking canceled successfully. Refund in 24 hrs to your account/UPI";
} else {
    $_SESSION['error'] = "Failed to cancel booking.";
}

header("Location: my_bookings.php");
exit();
?>
