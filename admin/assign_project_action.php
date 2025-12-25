<!-- assign_project_action.php -->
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
    if (isset($_POST['user_id']) && isset($_POST['project_id'])) {
        $user_id = $_POST['user_id'];
        $project_id = $_POST['project_id'];

        // Запрос на добавление связи между пользователем и проектом
        $sql = "INSERT INTO user_projects (user_id, project_id) VALUES (:user_id, :project_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['user_id' => $user_id, 'project_id' => $project_id]);

        echo "Проект успешно привязан к пользователю!";
        header('Location: users.php'); 
    }
} catch (PDOException $e) {
    echo "Ошибка подключения к базе данных: " . $e->getMessage();
}
?>
