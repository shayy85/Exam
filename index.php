<?php
require 'connect.php';

$stmt = $pdo->query('SELECT * FROM exam_movies ORDER BY movieID');

$movies = $stmt->fetchAll();

$pageTitle = 'Movies';

?>


<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Movies</h1>

<?php if (!$movies): ?>
    <p>No movies found.</p>
<?php else: ?>

    <h2>Table View</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Ratings</th>

            </tr>
        </thead>
        <tbody>
            <?php foreach ($movies as $row): ?>
                <tr>

                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td>Rs. <?= htmlspecialchars($row['rating']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Card View</h2>

    <div class="card-grid">
        <?php foreach ($movies as $row): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p class="rating">Rs. <?= htmlspecialchars($row['rating']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>


</body>
</html>










