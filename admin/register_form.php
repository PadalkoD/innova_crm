<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
    <title>Регистрация пользователя</title>
</head>
<body>
    <?php require_once 'header_partial.php'?>
    <h1>Регистрация пользователя</h1>
    <form action="http://localhost:8000/register.php" method="POST">
        <label for="username">Логин:</label>
        <input type="text" id="username" name="username" required minlength="3" placeholder="Введите логин" />
        <br>
        
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required minlength="6" placeholder="Введите пароль" />
        <br>
        
        <button type="submit">Зарегистрироваться</button>
    </form>
</body>
</html>
