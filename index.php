<?php
session_start();
include 'db.php';

// Fetch popular destinations
$sql = "SELECT * FROM destinations LIMIT 5";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThereToWhere - Homepage</title>
    <style>
        /* Amazing CSS: Modern, real-looking with gradients, shadows, flexbox for responsiveness */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background: linear-gradient(to right, #007bff, #0056b3);
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        header h1 {
            margin: 0;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }
        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #ffdd57;
        }
        section {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        h2 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .destinations {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px;
            width: 300px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
        .card h3 {
            color: #0056b3;
            margin-top: 0;
        }
        .card a {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .card a:hover {
            background: #218838;
        }
        @media (max-width: 768px) {
            .destinations {
                flex-direction: column;
                align-items: center;
            }
            .card {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to ThereToWhere</h1>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a>
                <a href="#" onclick="redirectTo('logout.php')">Logout</a>
            <?php else: ?>
                <a href="#" onclick="redirectTo('signup.php')">Signup</a>
                <a href="#" onclick="redirectTo('login.php')">Login</a>
            <?php endif; ?>
            <a href="#" onclick="redirectTo('search.php')">Search Trips</a>
            <a href="#" onclick="redirectTo('blog.php')">Travel Guides</a>
        </nav>
    </header>
    <section>
        <h2>Popular Destinations</h2>
        <div class="destinations">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        <p>Price: $<?php echo number_format($row['price'], 2); ?> | Duration: <?php echo $row['duration']; ?> days</p>
                        <a href="#" onclick="redirectTo('book.php?id=<?php echo $row['id']; ?>')">Book Now</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No destinations available.</p>
            <?php endif; ?>
        </div>
    </section>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>