<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "INSERT INTO tasks(title, description, status)
            VALUES(?,?,?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_POST['status']
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
<link rel="stylesheet" href="style.css">
<title>Add Task</title>
</head>

<body>

<h2>Add Task</h2>

<form method="post">

<label>Title</label>

<input type="text" name="title" required>

<label>Description</label>

<textarea name="description"></textarea>

<label>Status</label>

<select name="status">

<option>Pending</option>

<option>Completed</option>

</select>

<button type="submit">Save</button>

</form>

</body>

</html>