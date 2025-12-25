<!-- user_projects.php -->
<?php
// Подключение к базе данных
$host = 'localhost';
$dbname = 'innova_crm';
$username = 'innova_user';
$password = '12345678';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Запрос для получения всех пользователей и их проектов
    $stmt = $pdo->query("
        SELECT u.id AS user_id, u.username AS user_name, p.id AS project_id, p.name AS project_name
        FROM users u
        LEFT JOIN user_projects up ON u.id = up.user_id
        LEFT JOIN projects p ON up.project_id = p.id
        ORDER BY u.username
    ");
    $user_projects = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "Ошибка подключения к базе данных: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользователи и их проекты</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once 'header_partial.php'?>

    <h2>Все пользователи и их проекты</h2>
    <a href='user_project.php' class='add-project-btn'>Добавить проект сотруднику</a>
    <table>
        <tr>
            <th>Пользователь</th>
            <th>Проект</th>
        </tr>
        
        <?php
        // Отображаем пользователей и их проекты
        $current_user = null;
        foreach ($user_projects as $user_project) {
            if ($current_user !== $user_project['user_name']) {
                // Если пользователь изменился, выводим его имя
                if ($current_user !== null) {
                    echo "</tr>";
                }
                echo "<tr><td rowspan='";
                $user_projects_count = count(array_filter($user_projects, function($item) use ($user_project) {
                    return $item['user_name'] === $user_project['user_name'];
                }));
                echo $user_projects_count . "'>" . htmlspecialchars($user_project['user_name']) . "</td>";
                $current_user = $user_project['user_name'];
            }

            // Выводим проект пользователя
            if ($user_project['project_name'] !== null) {
                echo "<td>" . htmlspecialchars($user_project['project_name']) . "</td></tr>";
            } else {
                echo "<td>Нет проекта</td></tr>";
            }
        }
        ?>
    </table>
</body>
</html>
