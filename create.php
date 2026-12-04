<?php
require_once 'config.php';

$plant_name = '';
$variety = '';
$growing_area = '';
$quantity = '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $plant_name = trim($_POST['plant_name'] ?? '');
    $variety = trim($_POST['variety'] ?? '');
    $growing_area = trim($_POST['growing_area'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');

    // Required field validation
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

    // Insert record
    if (empty($errors)) {

        $sql = "INSERT INTO plants
                (plant_name, variety, growing_area, quantity)
                VALUES
                (:plant_name, :variety, :growing_area, :quantity)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':plant_name' => $plant_name,
            ':variety' => $variety,
            ':growing_area' => $growing_area,
            ':quantity' => $quantity
        ]);

        header('Location: index.php');
        exit;
    }
}

function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Plant</title>
</head>
<body>

<h1>Add New Plant</h1>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= h($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">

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

    <button type="submit">Save Plant</button>

</form>

<br>

<a href="index.php">Back / Cancel</a>

</body>
</html>