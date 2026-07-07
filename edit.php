<?php
require 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=?");
$stmt->execute([$id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "UPDATE tasks
            SET title=?, description=?, status=?
            WHERE id=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_POST['status'],
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
<link rel="stylesheet" href="style.css">
<title>Edit Task</title>
</head>

<body>

<h2>Edit Task</h2>

<form method="post">

<label>Title</label>

<input
type="text"
name="title"
value="<?= htmlspecialchars($task['title']) ?>"
required>

<label>Description</label>

<textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea>

<label>Status</label>

<select name="status">

<option value="Pending"
<?= $task['status']=="Pending" ? "selected" : "" ?>>
Pending
</option>

<option value="Completed"
<?= $task['status']=="Completed" ? "selected" : "" ?>>
Completed
</option>

</select>

<button>Update</button>

</form>

</body>
</html>