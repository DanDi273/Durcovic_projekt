<?php
session_start();
require_once '../../models/Task.php';
require_once '../../models/User.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /todo-php-app/public/index.php');
    exit();
}

// Fetch tasks for the logged-in user
$userId = $_SESSION['user_id'];
$taskModel = new Task();
$tasks = $taskModel->getTasksByUserId($userId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task List</title>
    <link rel="stylesheet" href="/todo-php-app/public/css/styles.css">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    
    <div class="container">
        <h1>Your Tasks</h1>
        <a href="create.php" class="btn">Create New Task</a>
        
        <?php include '../partials/flash.php'; ?>
        
        <?php if (count($tasks) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($task['title']); ?></td>
                            <td><?php echo htmlspecialchars($task['description']); ?></td>
                            <td><?php echo htmlspecialchars($task['deadline']); ?></td>
                            <td><?php echo htmlspecialchars($task['status']); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $task['id']; ?>">Edit</a>
                                <a href="delete.php?id=<?php echo $task['id']; ?>" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No tasks found. Create a new task!</p>
        <?php endif; ?>
    </div>
</body>
</html>