<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT id, title, level, weeks, image
     FROM courses
     ORDER BY id DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Resource Platform - Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Courses</h1>
        <nav>
            <a href="index.php">Courses</a>
            <a href="add.php">Add Course</a>
        </nav>
    </header>

    <main>
        <section class="resource-grid">
        <?php if (!$rows): ?>
            <p>No records found.</p>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
            <article class="card">
                <?php if (!empty($row['image'])): ?>
                    <img src="uploads/<?= rawurlencode($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p>Level: <?= htmlspecialchars($row['level']) ?></p>
                <p>Duration: <?= (int) $row['weeks'] ?> weeks</p>
                <div class="card-actions">
                    <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['id'] ?>">Delete</a>
                </div>
            </article>
        <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
