<?php

require __DIR__ . '/connect.php';

$fromSql = ' FROM exam_cities i LEFT JOIN city_id c ON i.exam_cities = c.city_id';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herald</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Festivals</h1>
    <p>Manage the festivals in the database.</p>
    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add festivals</a>
    </nav>
</header>

<main>
    <form method="get" action="index.php">
        <label for="q">festival_name</label>
        <input type="text" id="q" name="q" value="<?= htmlspecialchars($festival_name) ?>">
        <label for="category">days</label>
        <input type="number" id="days" name="days" value="<?= htmlspecialchars($days) ?>">
        <label for="category">city_id</label>
        <input type="number" id="city_id" name="city_id" value="<?= htmlspecialchars($city_id) ?>">
        <input type="submit">
        <a href="index.php">Reset</a>
    </form>



    <?php if (!$items): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table>
            <tr><th>ID</th><th>Name</th><th>days</th><th>Category</th><th>Actions</th></tr>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= (int)$item['exam_cities'] ?></td>
                    <td><?= htmlspecialchars($item['festival_name']) ?></td>
                    <td><?= htmlspecialchars($item['days'] ?? '') ?></td>
                    <td><?= htmlspecialchars($item['city_name'] ?? '') ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int)$item['exam_cities'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int)$item['exam_cities'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php $url = 'index.php?' . http_build_query(['q' => $search, 'category' => $category, 'page' => $i]); ?>
            <a href="<?= htmlspecialchars($url) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </p>
</main>
</body>
</html>