<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
include 'db.php';

$user_id = $_SESSION['user_id'];

// Fetch bookings
$bookings_sql = "SELECT b.*, d.name FROM bookings b JOIN destinations d ON b.destination_id = d.id WHERE b.user_id = $user_id";
$bookings_result = $conn->query($bookings_sql);

// Fetch saved destinations
$saved_dest_sql = "SELECT s.*, d.name FROM saved_destinations s JOIN destinations d ON s.destination_id = d.id WHERE s.user_id = $user_id";
$saved_dest_result = $conn->query($saved_dest_sql);

// Fetch saved blogs
$saved_blogs_sql = "SELECT s.*, b.title FROM saved_blogs s JOIN blogs b ON s.blog_id = b.id WHERE s.user_id = $user_id";
$saved_blogs_result = $conn->query($saved_blogs_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ThereToWhere</title>
    <style>
        /* Amazing CSS: Tabbed layout, responsive tables */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);
            margin: 0;
            padding: 20px;
        }
        h1, h2 {
            color: #007bff;
        }
        .section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #007bff;
            color: white;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        @media (max-width: 768px) {
            table {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <h1>User Dashboard</h1>
    <a href="#" onclick="redirectTo('index.php')">Home</a>
    <div class="section">
        <h2>Upcoming/Past Bookings</h2>
        <table>
            <tr><th>ID</th><th>Destination</th><th>Date</th><th>Status</th><th>Action</th></tr>
            <?php if ($bookings_result->num_rows > 0): ?>
                <?php while ($row = $bookings_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo $row['booking_date']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td><a href="#" onclick="redirectTo('review.php?booking_id=<?php echo $row['id']; ?>')">Review</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No bookings.</td></tr>
            <?php endif; ?>
        </table>
    </div>
    <div class="section">
        <h2>Saved Destinations</h2>
        <table>
            <tr><th>Name</th></tr>
            <?php if ($saved_dest_result->num_rows > 0): ?>
                <?php while ($row = $saved_dest_result->fetch_assoc()): ?>
                    <tr><td><?php echo htmlspecialchars($row['name']); ?></td></tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td>No saved destinations.</td></tr>
            <?php endif; ?>
        </table>
    </div>
    <div class="section">
        <h2>Saved Blogs</h2>
        <table>
            <tr><th>Title</th></tr>
            <?php if ($saved_blogs_result->num_rows > 0): ?>
                <?php while ($row = $saved_blogs_result->fetch_assoc()): ?>
                    <tr><td><?php echo htmlspecialchars($row['title']); ?></td></tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td>No saved blogs.</td></tr>
            <?php endif; ?>
        </table>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>