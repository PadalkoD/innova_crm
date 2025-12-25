<!-- add_project.php -->
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Добавить проект</title>
</head>
<body>
    <?php require_once 'header_partial.php'?>
    <h2>Добавить новый проект</h2>
    <form action="add_project_action.php" method="POST">
        <label for="name">Название проекта:</label>
        <input type="text" id="name" name="name" required>
        <button type="submit">Добавить</button>
    </form>
</body>
</html>
