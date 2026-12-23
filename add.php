<?php
require 'connection.php';

$id = $title = $rating = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id= trim($_POST["id"] ?? "");
  $title = trim($_POST["title"] ?? "");
  $rating = trim($_POST["rating"] ?? "");

  $sql = "INSERT INTO exam_movies (id, title, rating) VALUES (?, ?, ?)";
  $stmt = $pdo->prepare($sql);

try{
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   } catch(PDOException $e){
  die("Could not find. " . $e->getMessage());
   }

  $stmt -> execute(['id , title , rating']);
  header('location:index.php');
  exit;
};
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ADD</title>
</head>
<body>
	<h1>Movie-Rating</h1>
	<div class = card >

	<form method = 'POST'>
  <label for="title">Title:</label><br>
  <input type="text" id="title" name="title" value="title"><br>
  <label for="rating">Choose a rating:</label>


	<select name="rating" id="rating">
  <option value="1">1</option>
  <option value="2">2</option>
  <option value="3">3</option>
  <option value="4">4</option>
  <option value="5">5</option>
</select>
</form>
</div>
</body>

<p><a href="index.php">php</p>
</html>