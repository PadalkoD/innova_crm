<!-- assign_project.php -->
<?php
// Подключение к базе данных
$host = 'localhost';
$dbname = 'innova_crm';
$username = 'innova_user';
$password = '12345678';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Получаем всех пользователей и проекты
    $users_stmt = $pdo->query("SELECT id, username FROM users");
    $users = $users_stmt->fetchAll();

    $projects_stmt = $pdo->query("SELECT id, name FROM projects");
    $projects = $projects_stmt->fetchAll();

} catch (PDOException $e) {
    echo "Ошибка подключения к базе данных: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Привязка проекта к пользователю</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-header">
        <h1>Админка: Привязка проектов к пользователям</h1>
    </div>

    <h2>Привязать проект к пользователю</h2>

    <form action="assign_project_action.php" method="POST">
        <label for="user_id">Выберите пользователя:</label>
        <select name="user_id" id="user_id" required>
            <?php foreach ($users as $user): ?>
                <option value="<?= $user['id'] ?>"><?= $user['username'] ?></option>
            <?php endforeach; ?>
        </select>

        <label for="project_id">Выберите проект:</label>
        <select name="project_id" id="project_id" required>
            <?php foreach ($projects as $project): ?>
                <option value="<?= $project['id'] ?>"><?= $project['name'] ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Привязать проект</button>
    </form>
</body>
</html>