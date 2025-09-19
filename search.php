<?php
session_start();
include 'db.php';

$results = [];
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['query'])) {
    $query = mysqli_real_escape_string($conn, $_GET['query']);
    $price_min = isset($_GET['price_min']) ? (float)$_GET['price_min'] : 0;
    $price_max = isset($_GET['price_max']) ? (float)$_GET['price_max'] : PHP_FLOAT_MAX;
    $duration = isset($_GET['duration']) ? (int)$_GET['duration'] : 0;
    $type = mysqli_real_escape_string($conn, $_GET['type'] ?? '');

    $sql = "SELECT * FROM destinations WHERE name LIKE '%$query%' AND price BETWEEN $price_min AND $price_max";
    if ($duration > 0) $sql .= " AND duration = $duration";
    if ($type) $sql .= " AND type = '$type'";

    $results = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Trips - ThereToWhere</title>
    <style>
        /* Amazing CSS: Filter form with dropdowns, grid results */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);
            margin: 0;
            padding: 20px;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        input, select {
            padding: 10px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .results {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 768px) {
            form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <h1>Search Trips</h1>
    <a href="#" onclick="redirectTo('index.php')">Home</a>
    <form method="GET">
        <input type="text" name="query" placeholder="Destination" required>
        <input type="number" name="price_min" placeholder="Min Price">
        <input type="number" name="price_max" placeholder="Max Price">
        <input type="number" name="duration" placeholder="Duration (days)">
        <select name="type">
            <option value="">Any Type</option>
            <option value="adventure">Adventure</option>
            <option value="relax">Relax</option>
            <option value="cultural">Cultural</option>
            <option value="beach">Beach</option>
            <option value="city">City</option>
        </select>
        <button type="submit">Search</button>
    </form>
    <div class="results">
        <?php if (isset($results) && $results->num_rows > 0): ?>
            <?php while ($row = $results->fetch_assoc()): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <p>Price: $<?php echo number_format($row['price'], 2); ?> | Duration: <?php echo $row['duration']; ?> days | Type: <?php echo $row['type']; ?></p>
                    <a href="#" onclick="redirectTo('book.php?id=<?php echo $row['id']; ?>')">Book</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="#" onclick="redirectTo('save_destination.php?id=<?php echo $row['id']; ?>')">Save</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No results found.</p>
        <?php endif; ?>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>