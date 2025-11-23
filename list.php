<?php
session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

if (isset($_POST['task']) && $_POST['task'] !== "") {
    $_SESSION['tasks'][] = $_POST['task'];
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($_SESSION['tasks'][$id]);
    $_SESSION['tasks'] = array_values($_SESSION['tasks']); // reindex
}
?>
<!DOCTYPE html>
<html>
<body>

<h2>Your To-Do List</h2>

<form method="POST">
    <input type="text" name="task" placeholder="Add new task" required>
    <button type="submit">Add</button>
</form>

<ul>
    <?php foreach($_SESSION['tasks'] as $index => $task): ?>
        <li>
            <?= htmlspecialchars($task) ?>
            <a href="?delete=<?= $index ?>">[Delete]</a>
        </li>
    <?php endforeach; ?>
</ul>

</body>
</html>
