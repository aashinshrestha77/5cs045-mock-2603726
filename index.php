<?php
require 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Books</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add Books</a>
    </nav>
</header>
<div class="container">
        <h2>Book List</h2>
            <?php foreach ($exam_books as $row): ?>
            <div class="card">
                <p>Title:<?= htmlspecialchars($row['Title']) ?></p>
                <p>Pages:<?= htmlspecialchars($row['Pages']) ?></p>
            </div>
            <?php endforeach; ?>
</div>
<h2>Insert New Book</h2>
<form action="add.php">
  <label for="name">Title:</label><br>
  <input type="text" id="name" name="name"><br>
  <label for="pages">Pages:</label>
  <input type="number" id="quantity" name="quantity" min="1" max="5000">
  <input type="submit">
</form>
<br>
<footer>
    <p>Aashin Shrestha 2603726</p>
</footer>

</body>
</html>