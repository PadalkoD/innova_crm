<!-- projects.php -->
<?php
// Подключение к базе данных

$host = 'localhost';
$dbname = 'innova_crm';
$username = 'innova_user';
$password = '12345678';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Запрос для получения всех проектов
    $stmt = $pdo->query("SELECT * FROM projects");
    $projects = $stmt->fetchAll();
 echo "<!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Список проектов</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        ";
    require_once 'header_partial.php';
    echo "<h2>Все проекты</h2>";
     echo "<a href='add_project.php' class='add-project-btn'>Добавить проект</a>";
    echo "<table>";
    echo "<tr><th>ID</th><th>Название</th><th>Дата создания</th></tr>";

    // Отображаем проекты
    foreach ($projects as $project) {
        echo "<tr class='project-row'>
                <td>{$project['id']}</td>
                <td>{$project['name']}</td>
                <td>{$project['created_at']}</td>
              </tr>";
    }

    echo "</table>";
   
} catch (PDOException $e) {
    echo "Ошибка подключения к базе данных: " . $e->getMessage();
}
?>

