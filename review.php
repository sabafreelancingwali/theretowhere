<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
include 'db.php';

if (isset($_GET['booking_id'])) {
    $booking_id = (int)$_GET['booking_id'];

    // Check if booking belongs to user
    $check_sql = "SELECT * FROM bookings WHERE id = $booking_id AND user_id = " . $_SESSION['user_id'];
    if ($conn->query($check_sql)->num_rows == 0) {
        echo "<script>alert('Invalid booking.'); window.location.href = 'dashboard.php';</script>";
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $rating = (int)$_POST['rating'];
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);

        $sql = "INSERT INTO reviews (booking_id, rating, comment) VALUES ($booking_id, $rating, '$comment')";
        if ($conn->query($sql)) {
            echo "<script>alert('Review submitted!'); window.location.href = 'dashboard.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Trip - ThereToWhere</title>
    <style>
        /* Amazing CSS: Star rating simulation with form */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        select, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        @media (max-width: 480px) {
            form {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Submit Review</h2>
        <select name="rating" required>
            <option value="">Select Rating</option>
            <option value="1">1 Star</option>
            <option value="2">2 Stars</option>
            <option value="3">3 Stars</option>
            <option value="4">4 Stars</option>
            <option value="5">5 Stars</option>
        </select>
        <textarea name="comment" placeholder="Comment" rows="5"></textarea>
        <button type="submit">Submit</button>
    </form>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>