
<?php
require 'connection.php';

$sql = "SELECT * FROM exam_movie";
$stmt = $pdo->query($sql);
$exam_movie = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="index.css">
    <title>Movies</title>
</head>
<body>

    <h2><a href="add.php">Add Movie</a></h2>

    <?php foreach ($exam_movie as $movie): ?>

        <div class="card">
            <div class="container">
                <h4>
                    <?php echo htmlspecialchars($movie['title']); ?>
                </h4>

                <p>Rating: <?php echo htmlspecialchars($movie['rating']); ?></p>
                <p>ID: <?php echo htmlspecialchars($movie['id']); ?></p>
            </div>
        </div>

    <?php endforeach; ?>

</body>
</html>
