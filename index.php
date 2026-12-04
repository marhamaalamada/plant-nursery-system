<?php
require_once 'config.php';

$stmt = $pdo->query(
    "SELECT * FROM plants ORDER BY id DESC"
);

$records = $stmt->fetchAll();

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
    <title>Plant Nursery Information System</title>
</head>
<body>

<h1>Plant Nursery Information System</h1>

<a href="create.php">Add New Plant</a>

<br><br>

<?php if (empty($records)): ?>

    <p>No records found.</p>

<?php else: ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Plant Name</th>
        <th>Variety</th>
        <th>Growing Area</th>
        <th>Quantity</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($records as $record): ?>

    <tr>
        <td><?= h($record['id']) ?></td>

        <td><?= h($record['plant_name']) ?></td>

        <td><?= h($record['variety']) ?></td>

        <td><?= h($record['growing_area']) ?></td>

        <td><?= h($record['quantity']) ?></td>

        <td>
            <a href="view.php?id=<?= (int)$record['id'] ?>">
                View
            </a>

            |

            <a href="edit.php?id=<?= (int)$record['id'] ?>">
                Edit
            </a>

            |

            <a href="delete.php?id=<?= (int)$record['id'] ?>">
                Delete
            </a>
        </td>
    </tr>

    <?php endforeach; ?>

</table>

<?php endif; ?>

</body>
</html>
