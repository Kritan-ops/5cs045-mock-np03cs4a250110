<?php
require 'connection.php';

$stmt = $pdo -> query("Select * From exam_movie;");
$stmt -> fetchall();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id= trim($_POST["id"] ?? "");
  $title = trim($_POST["title"] ?? "");
  $rating = trim($_POST["rating"] ?? "");

  $sql = "INSERT INTO exam_movie (id, title, rating) VALUES (?, ?, ?)";
  $stmt = $pdo->prepare($sql);


  $stmt->execute(['id, title, rating']);
  header('location : index.php');
  exit;
};
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="index.css">
	<title h1>Movies</title>
  <h2><a href="add.php">add</a></h2>
</head>
<body>
  
	<div class="card">
    <?php foreach ($exam_movie as $movie): ?>
  <img src="img_avatar.png" alt="Avatar" style="width:100%">
  <div class="container">
    <h4><b>John Doe</b></h4>
    <p>Architect & Engineer</p>
  </div>
</div>
 <?php endforeach; ?>
</body>
<p><a href="add.php">php</p>
</html>