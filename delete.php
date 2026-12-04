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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_var(
        $_POST['id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if (!$id) {

        $errors[] = 'Record not found.';

    } else {

        $check = $pdo->prepare(
            "SELECT id FROM plants WHERE id = :id"
        );

        $check->execute([':id' => $id]);

        if (!$check->fetch()) {

            $errors[] = 'Record not found.';

        } else {

            $stmt = $pdo->prepare(
                "DELETE FROM plants WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            header('Location: index.php');
            exit;
        }
    }

} else {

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
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Plant</title>
</head>
<body>

<h1>Delete Plant</h1>

<?php if (!empty($errors)): ?>

    <?php foreach ($errors as $error): ?>
        <p><?= h($error) ?></p>
    <?php endforeach; ?>

<?php elseif (!$record): ?>

    <p>Record not found.</p>

<?php else: ?>

    <p>Are you sure you want to delete this plant?</p>

    <p>
        <strong>Plant Name:</strong>
        <?= h($record['plant_name']) ?>
    </p>

    <p>
        <strong>Growing Area:</strong>
        <?= h($record['growing_area']) ?>
    </p>

    <form method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= h($record['id']) ?>"
        >

        <button type="submit">
            Confirm Delete
        </button>

    </form>

<?php endif; ?>

<br>

<a href="index.php">Cancel / Back</a>

</body>
</html>