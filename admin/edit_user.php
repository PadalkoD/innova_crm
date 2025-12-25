<?php
session_start();

// Подключение к базе данных
$conn = mysqli_connect("localhost", "innova_user", "12345678", "innova_crm");
if (!$conn) {
    die("Ошибка подключения");
}

// Проверка, есть ли ID в параметрах запроса
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Запрос на получение данных пользователя по ID
    $sql = "SELECT id, username, password FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $user_id, $username, $password);
        mysqli_stmt_fetch($stmt);
    } else {
        die("Пользователь не найден.");
    }

    mysqli_stmt_close($stmt);
} else {
    die("ID пользователя не передан.");
}

mysqli_close($conn);

// Обработка формы редактирования
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_username = trim($_POST['username']);
    $new_password = $_POST['password'];

    // Хеширование нового пароля
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Подключаемся к базе данных для обновления
    $conn = mysqli_connect("localhost", "innova_user", "12345678", "innova_crm");
    if (!$conn) {
        die("Ошибка подключения");
    }

    // Обновление данных пользователя
    $sql = "UPDATE users SET username = ?, password = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $new_username, $hashed_password, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<p>Пользователь успешно обновлен.</p>";
        header("Location: users.php");
        exit();
    } else {
        echo "<p>Ошибка при обновлении пользователя.</p>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать пользователя</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once 'header_partial.php'?>
    <h1>Редактирование пользователя</h1>
    <form action="" method="POST">
        <label for="username">Логин:</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
        <br>
        
        <label for="password">Новый пароль:</label>
        <input type="password" id="password" name="password" required>
        <br>
        
        <button type="submit">Сохранить изменения</button>
    </form>
</body>
</html>
