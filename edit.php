<?php
require_once 'config.php';

function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$errors = [];

$plant_name = '';
$variety = '';
$growing_area = '';
$quantity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_var(
        $_POST['id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $plant_name = trim($_POST['plant_name'] ?? '');
    $variety = trim($_POST['variety'] ?? '');
    $growing_area = trim($_POST['growing_area'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');

    // Check ID
    if (!$id) {
        $errors[] = 'Record not found.';
    } else {

        $check = $pdo->prepare(
            "SELECT id FROM plants WHERE id = :id"
        );

        $check->execute([':id' => $id]);

        if (!$check->fetch()) {
            $errors[] = 'Record not found.';
        }
    }

    // Required fields
    if ($plant_name === '') {
        $errors[] = 'Plant name is required.';
    }

    if ($variety === '') {
        $errors[] = 'Variety is required.';
    }

    if ($growing_area === '') {
        $errors[] = 'Growing area is required.';
    }

    if ($quantity === '') {
        $errors[] = 'Quantity is required.';
    }

    // Length validation
    if (strlen($plant_name) > 150) {
        $errors[] = 'Plant name must not exceed 150 characters.';
    }

    if (strlen($variety) > 100) {
        $errors[] = 'Variety must not exceed 100 characters.';
    }

    if (strlen($growing_area) > 50) {
        $errors[] = 'Growing area must not exceed 50 characters.';
    }

    // Quantity validation
    if (
        $quantity !== '' &&
        !preg_match('/^(0|[1-9][0-9]*)$/', $quantity)
    ) {
        $errors[] = 'Quantity must be a whole number greater than or equal to zero.';
    }

    // Update selected record
    if (empty($errors)) {

        $sql = "UPDATE plants SET
                plant_name = :plant_name,
                variety = :variety,
                growing_area = :growing_area,
                quantity = :quantity
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':plant_name' => $plant_name,
            ':variety' => $variety,
            ':growing_area' => $growing_area,
            ':quantity' => $quantity,
            ':id' => $id
        ]);

        header('Location: index.php');
        exit;
    }

} else {

    $id = filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id) {

        $stmt = $pdo->prepare(
            "SELECT * FROM plants WHERE id = :id"
        );

        $stmt->execute([':id' => $id]);

        $record = $stmt->fetch();

        if ($record) {

            $plant_name = $record['plant_name'];
            $variety = $record['variety'];
            $growing_area = $record['growing_area'];
            $quantity = (string)$record['quantity'];

        } else {
            $errors[] = 'Record not found.';
        }

    } else {
        $errors[] = 'Record not found.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Plant</title>
</head>
<body>

<h1>Edit Plant</h1>

<?php if (!empty($errors)): ?>

    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= h($error) ?></li>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>

<?php if ($id && (empty($errors) || $_SERVER['REQUEST_METHOD'] === 'POST')): ?>

<form method="POST">

    <input type="hidden" name="id" value="<?= h($id) ?>">

    <label>Plant Name:</label><br>
    <input
        type="text"
        name="plant_name"
        maxlength="150"
        value="<?= h($plant_name) ?>"
        required
    >

    <br><br>

    <label>Variety:</label><br>
    <input
        type="text"
        name="variety"
        maxlength="100"
        value="<?= h($variety) ?>"
        required
    >

    <br><br>

    <label>Growing Area:</label><br>
    <input
        type="text"
        name="growing_area"
        maxlength="50"
        value="<?= h($growing_area) ?>"
        required
    >

    <br><br>

    <label>Quantity:</label><br>
    <input
        type="number"
        name="quantity"
        min="0"
        step="1"
        value="<?= h($quantity) ?>"
        required
    >

    <br><br>

    <button type="submit">Update Plant</button>

</form>

<?php endif; ?>

<br>

<a href="index.php">Back / Cancel</a>

</body>
</html>