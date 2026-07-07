

<!-- my email-sumitkumar12th5698@gmail.com -->




<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM tasks ORDER BY id DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Task Dashboard</h1>

<a class="btn" href="add.php">+ Add Task</a>

<table>

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Status</th>
    <th>Created</th>
    <th>Actions</th>
</tr>

<?php foreach($tasks as $task): ?>

<tr>

<td><?= htmlspecialchars($task['id']) ?></td>

<td><?= htmlspecialchars($task['title']) ?></td>

<td><?= htmlspecialchars($task['description']) ?></td>

<td><?= htmlspecialchars($task['status']) ?></td>

<td><?= htmlspecialchars($task['created_at']) ?></td>

<td>

<a href="edit.php?id=<?= $task['id'] ?>">Edit</a>

|

<a href="delete.php?id=<?= $task['id'] ?>"
onclick="return confirm('Delete this task?')">Delete</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</body>
</html>