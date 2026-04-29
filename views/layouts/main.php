<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List / Task Manager</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <?php include_once __DIR__ . '/../partials/header.php'; ?>
    
    <div class="container">
        <?php if (isset($content)) echo $content; ?>
    </div>

    <?php include_once __DIR__ . '/../partials/flash.php'; ?>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> To-Do List / Task Manager</p>
    </footer>
</body>
</html>