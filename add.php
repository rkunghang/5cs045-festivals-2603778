<?php

require __DIR__ . '/connect.php';

$name = '';
$days = '';
$city_id = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['city_name'] ?? '');
    $days = trim($_POST['days'] ?? '');
    $city_id = trim($_POST['category_id'] ?? '');

    if ($name === '') {
        $error = 'Name is required.';
    } elseif (strlen($name) > 100) {
        $error = 'Name must be 100 characters or fewer.';
    } elseif ($city_id !== '' && filter_var($city_id, FILTER_VALIDATE_INT) === false) {
        $error = 'Enter a valid category number.';
    } else {
        // CHANGE Items and column names to match your table.
        $stmt = $pdo->prepare(
            'INSERT INTO exam_festivals (festival_name, days, city_id)
             VALUES (:city_name, :days, :city_id)'
        );

        // bindParam() binds variables by reference.
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':days', $days, PDO::PARAM_STR);
        $stmt->bindParam(':category_id', $city_id, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Add Record</h1>
<?php if ($error !== ''): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="post" action="add.php">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>

    <label for="days">days</label>
    <input type="text" id="days" name="days" value="<?= htmlspecialchars($days) ?>">

    <label for="category_id">Category ID</label>
    <input type="number" id="category_id" name="category_id" value="<?= htmlspecialchars($city_id) ?>">

    <button type="submit">Add record</button>
</form>
<p><a href="index.php">Back to list</a></p>
</body>
</html>