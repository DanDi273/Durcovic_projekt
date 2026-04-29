<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List / Task Manager</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <header>
        <h1>To-Do List / Task Manager</h1>
        <nav>
            <ul>
                <li><a href="/public/index.php">Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="/public/tasks/index.php">Tasks</a></li>
                    <li><a href="/public/auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="/public/auth/login.php">Login</a></li>
                    <li><a href="/public/auth/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>