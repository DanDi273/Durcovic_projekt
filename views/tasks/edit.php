<form action="/todo-php-app/public/index.php?action=updateTask&id=<?= htmlspecialchars($task->id) ?>" method="POST">
    <h2>Edit Task</h2>
    <label for="title">Title:</label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($task->title) ?>" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description" required><?= htmlspecialchars($task->description) ?></textarea>

    <label for="deadline">Deadline:</label>
    <input type="date" id="deadline" name="deadline" value="<?= htmlspecialchars($task->deadline) ?>" required>

    <label for="status">Status:</label>
    <select id="status" name="status">
        <option value="pending" <?= $task->status === 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="completed" <?= $task->status === 'completed' ? 'selected' : '' ?>>Completed</option>
    </select>

    <button type="submit">Update Task</button>
    <a href="/todo-php-app/public/index.php?action=listTasks">Cancel</a>
</form>