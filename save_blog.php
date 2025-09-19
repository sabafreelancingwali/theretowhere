<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
include 'db.php';

if (isset($_GET['id'])) {
    $blog_id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT IGNORE INTO saved_blogs (user_id, blog_id) VALUES ($user_id, $blog_id)";
    if ($conn->query($sql)) {
        echo "<script>alert('Blog saved!'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>