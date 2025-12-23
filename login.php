<?php
session_start();

$conn = mysqli_connect("localhost", "innova_user", "12345678", "innova_crm");
if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Ошибка подключения к базе данных.'
    ]);
    exit();
}

$username = $_POST["username"] ?? '';
$password = $_POST["password"] ?? '';

if ($username === '' || $password === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Данные не переданы.'
    ]);
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 1) {
    mysqli_stmt_bind_result($stmt, $id, $username_db, $password_db);
    mysqli_stmt_fetch($stmt);

    if (password_verify($password, $password_db)) {
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username_db;

        echo json_encode([
            'status' => 'success',
            'message' => 'Вход выполнен успешно.',
            'data' => [
                'username' => htmlspecialchars($username_db),
                'user_id' => $id
            ]
        ]);
        exit();
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Неверный пароль.'
        ]);
        exit();
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Пользователь не найден.'
    ]);
    exit();
}


?>
