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

    $sql = "INSERT IGNORE INTO saved_destinations (user_id, destination_id) VALUES ($user_id, $dest_id)";
    if ($conn->query($sql)) {
        echo "<script>alert('Destination saved!'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>