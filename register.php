<?php
session_start();

$conn = mysqli_connect("localhost", "innova_user", "12345678", "innova_crm");
if (!$conn) {
    die("Ошибка подключения");
}

$username = trim($_POST["username"] ?? '');
$password = $_POST["password"] ?? '';


if ($username === '' || $password === '') {
    die("Данные не переданы");
}

// username — только буквы (латиница или кириллица), без цифр
if (!preg_match('/^[a-zA-Zа-яА-Я]+$/u', $username)) {
    die("Логин может содержать только буквы, без цифр и символов");
}


// (по желанию) минимальные проверки
if (strlen($username) < 3) {
    die("Слишком короткий логин (минимум 3 символа)");
}
if (strlen($password) < 6) {
    die("Слишком короткий пароль (минимум 6 символов)");
}


// проверяем, что username не занят
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    die("Пользователь с таким логином уже существует");
}
mysqli_stmt_close($stmt);

// хэшируем пароль
$hash = password_hash($password, PASSWORD_DEFAULT);

// вставляем пользователя
$stmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $username, $hash);

if (!mysqli_stmt_execute($stmt)) {
    die("Ошибка регистрации: " . mysqli_error($conn));
}

mysqli_stmt_close($stmt);
mysqli_close($conn);


header("Location: admin/success.php");
exit();
?>
