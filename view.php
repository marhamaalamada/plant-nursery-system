<?php
require_once 'config.php';

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$record = false;

if ($id) {

    $stmt = $pdo->prepare(
        "SELECT * FROM plants WHERE id = :id"
    );

    $stmt->execute([':id' => $id]);

    $record = $stmt->fetch();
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
    <title>View Plant</title>
</head>
<body>

<h1>Plant Details</h1>

<?php if (!$record): ?>

    <p>Record not found.</p>

<?php else: ?>

    <p>
        <strong>ID:</strong>
        <?= h($record['id']) ?>
    </p>

    <p>
        <strong>Plant Name:</strong>
        <?= h($record['plant_name']) ?>
    </p>

    <p>
        <strong>Variety:</strong>
        <?= h($record['variety']) ?>
    </p>

    <p>
        <strong>Growing Area:</strong>
        <?= h($record['growing_area']) ?>
    </p>

    <p>
        <strong>Quantity:</strong>
        <?= h($record['quantity']) ?>
    </p>

<?php endif; ?>

<br>

<a href="index.php">Back</a>

</body>
</html>