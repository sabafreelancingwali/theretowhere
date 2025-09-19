<?php
session_start();
include 'db.php';

$sql = "SELECT * FROM blogs";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Guides & Blog - ThereToWhere</title>
    <style>
        /* Amazing CSS: Article cards with hover effects */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);
            margin: 0;
            padding: 20px;
        }
        .articles {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .article {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            transition: transform 0.3s;
        }
        .article:hover {
            transform: translateY(-5px);
        }
        @media (max-width: 768px) {
            .article {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <h1>Travel Guides & Blog</h1>
    <a href="#" onclick="redirectTo('index.php')">Home</a>
    <div class="articles">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="article">
                    <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                    <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                    <p>By <?php echo htmlspecialchars($row['author']); ?> on <?php echo $row['published_at']; ?></p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="#" onclick="redirectTo('save_blog.php?id=<?php echo $row['id']; ?>')">Save</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No blogs available.</p>
        <?php endif; ?>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>