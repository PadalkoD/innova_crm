<?php
session_start();

// Проверка, есть ли ID в параметрах запроса
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Подключение к базе данных
    $conn = mysqli_connect("localhost", "innova_user", "12345678", "innova_crm");
    if (!$conn) {
        die("Ошибка подключения");
    }

    // SQL-запрос на удаление пользователя
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<p>Пользователь успешно удален.</p>";
    } else {
        echo "<p>Ошибка при удалении пользователя.</p>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Перенаправляем обратно на страницу со списком пользователей
    header("Location: users.php");
    exit();
} else {
    echo "<p>Ошибка: ID пользователя не передан.</p>";
}
?>
