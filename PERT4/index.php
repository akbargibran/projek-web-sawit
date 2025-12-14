<?php
include 'crud.php';

if (isset($_POST['addTask'])) {
    $task = $_POST['task'];

    createTask($task);
    header("Location: index.php");
    exit();
}

if (isset($_GET['complete'])) {
    $id = $_GET['complete'];

    markTaskAsComplete($id);
    header("Location: index.php");
    exit();
}

$tasks = getTask();
?>
<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
</head>
<body>
    <h1>To-Do List ACT (Akbar Gibran) (50423099)</h1>

    <form method="post" action="index.php">
        <input type="text" name="task" placeholder="Enter a new task">
        <button type="submit" name="addTask">Add Task</button>
    </form>

    <h2>Tasks</h2>
    <ul>
        <?php if (isset($tasks) && !empty($tasks)): ?>
            <?php foreach ($tasks as $task): ?>
                <li>
                    <?php echo $task['task']; ?>
                    <?php if (!$task['completed']): ?>
                        <a href="index.php?complete=<?php echo $task['id']; ?>">Complete</a>
                    <?php else: ?>
                        (Completed)
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No tasks yet.</li>
        <?php endif; ?>
    </ul>
</body>
