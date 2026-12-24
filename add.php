
<?php
require 'connection.php';

$title = $rating = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"] ?? "");
    $rating = trim($_POST["rating"] ?? "");

    try {
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "INSERT INTO exam_movies ( title, rating) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([$title, $rating]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        die("Could not insert movie. " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ADD</title>
</head>

<body style="background-color:powderblue;">

    <h1>Movie-Rating</h1>

    <div class="card">

        <form method="POST">

            <label for="id">ID:</label><br>
            <input type="number" id="id" name="id" required><br>

            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" required><br>

            <label for="rating">Choose a rating:</label>

            <select name="rating" id="rating">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>

            <br><br>

            <button type="submit">Add Movie</button>

        </form>

    </div>

    <p><a href="index.php">Home</a></p>

</body>
</html>
