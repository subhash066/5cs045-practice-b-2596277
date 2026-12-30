<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $releaseYear = $_POST['releaseYear'];

    $stmt = $pdo->prepare('INSERT INTO exam_movies (title, releaseYear) VALUES (:title, :releaseYear)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':releaseYear', $releaseYear);
    $stmt->execute();

    header('Location: index.php');
    exit;
}

$stmt = $pdo->query('SELECT * FROM exam_movies');
$movies = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Movies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exam Movies</h1>

    <form method="post" action="index.php">
        <input type="text" name="title" placeholder="Title" required>
        <input type="number" name="releaseYear" placeholder="Release year" required>
        <button type="submit">Add Movie</button>
    </form>

    <div class="cards">
        <?php foreach ($movies as $movie): ?>
            <div class="card">
                <p>Movie ID: <?= htmlspecialchars($movie['movieID']) ?></p>
                <p>Title: <?= htmlspecialchars($movie['title']) ?></p>
                <p>Release year: <?= htmlspecialchars($movie['releaseYear']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
