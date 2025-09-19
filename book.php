<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
include 'db.php';

if (isset($_GET['id'])) {
    $dest_id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];
    $booking_date = date('Y-m-d'); // Today for simplicity

    $sql = "INSERT INTO bookings (user_id, destination_id, booking_date) VALUES ($user_id, $dest_id, '$booking_date')";
    if ($conn->query($sql)) {
        // Get user email
        $email_sql = "SELECT email FROM users WHERE id = $user_id";
        $email_result = $conn->query($email_sql);
        $email = $email_result->fetch_assoc()['email'];

        // Send confirmation email (assume mail works; configure SMTP in production)
        $subject = "Trip Booking Confirmation";
        $message = "Your trip to destination ID $dest_id is booked for $booking_date.";
        mail($email, $subject, $message);

        echo "<script>alert('Booking successful! Confirmation emailed.'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>