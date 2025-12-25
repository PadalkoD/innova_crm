<!-- add_project_action.php -->
<?php
// Подключение к базе данных

$host = 'localhost';
$dbname = 'innova_crm';
$username = 'innova_user';
$password = '12345678';


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    

    // Получаем данные из формы
    if (isset($_POST['name'])) {
        $name = $_POST['name'];
        
        // Запрос на добавление нового проекта
        $sql = "INSERT INTO projects (name) VALUES (:name)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['name' => $name]);

        echo "Проект успешно добавлен!";
        header('Location: projects.php');
    }
} catch (PDOException $e) {
    echo "Ошибка подключения к базе данных: " . $e->getMessage();
}
?>
