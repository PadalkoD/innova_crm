<?php
session_start();

// Подключение к базе данных
$conn = mysqli_connect("localhost", "innova_user", "12345678", "innova_crm");
if (!$conn) {
    die("Ошибка подключения");
}

// Запрос на получение всех пользователей
$sql = "SELECT id, username, password FROM users";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // Если есть пользователи, выводим их в таблице
    echo "<!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Список пользователей</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container'>
            <h1>Список пользователей</h1>
            <table class='users-table'>
                <tr><th>ID</th><th>Username</th><th>Password</th><th>Действия</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['password']) . "</td>";
        // Кнопки для редактирования и удаления
        echo "<td><a class='btn-edit' href='edit_user.php?id=" . htmlspecialchars($row['id']) . "'>Редактировать</a>";
        echo "<a class='btn-delete' href='delete_user.php?id=" . htmlspecialchars($row['id']) . "'>Удалить</a></td>";
        echo "</tr>";
    }

    echo "</table>
        </div>
    </body>
    </html>";
} else {
    echo "<p>Нет пользователей в базе данных.</p>";
}

// Закрытие соединения с базой данных
mysqli_close($conn);
?>
