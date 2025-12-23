<?php

// Подключение к БД
$conn = mysqli_connect(hostname: "localhost", username: "innova_user", password:'12345678', database:"innova_crm");

// Если БД недоступна:
// возвращается HTTP 500 (ошибка сервера)
// клиент получает JSON с ошибкой
// выполнение скрипта останавливается
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection error']);
    exit;
}

// «Ответ будет в формате JSON, а не HTML»
header('Content-Type: application/json');

// 405 Method Not Allowed

// JSON с ошибкой
// exit
// Это защита и хорошая практика REST API.
// Только POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST allowed']);
    exit;
}

// берём данные из тела POST-запроса
// если какого-то поля нет → null
// ?? — оператор «если не существует»
// Получаем данные
$userId        = $_POST['user_id'] ?? null;
$projectName   = $_POST['project_name'] ?? null;
$activityType  = $_POST['activity_type'] ?? null;
$spentTime     = $_POST['spent_time'] ?? null;
$workDate      = $_POST['work_date'] ?? null;

// 400 Bad Request
// JSON с ошибкой
// скрипт останавливается
// Это базовая валидация входных данных.
// Проверка обязательных полей
if (!$userId || !$projectName || !$activityType || !$spentTime || !$workDate) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

// Проверяется:
// user_id — число
// spent_time — число (минуты / секунды)
// Если нет:
// 400 Bad Request
// защита от мусора и атак
// Валидация
if (!is_numeric($userId) || !is_numeric($spentTime)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid numeric values']);
    exit;
}

// добавляет одну строку в work_logs
// сохраняет рабочее время пользователя
// ? — плейсхолдеры (безопасно).
// Подготовленный запрос
$sql = "
    INSERT INTO work_logs 
    (user_id, project_name, activity_type, spent_time, work_date)
    VALUES (?, ?, ?, ?, ?)
";

// MySQL:
// подготавливает запрос
// защищает от SQL-инъекций
// ускоряет выполнение
$stmt = mysqli_prepare($conn, $sql);

// Соответствие:
// user_id → i
// project_name → s
// activity_type → s
// spent_time → i
// work_date → s
mysqli_stmt_bind_param(
    $stmt,
    "issis",
    $userId,
    $projectName,
    $activityType,
    $spentTime,
    $workDate
);

// Если вставка не удалась:
// HTTP 500
// JSON с ошибкой
// остановка скрипта
// Выполнение
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    echo json_encode(['error' => 'Insert failed']);
    exit;
}

// данные сохранены
// можно обновить UI
// можно использовать в статистике
// Успешный ответ
echo json_encode([
    'status' => 'saved',
    'user_id' => $userId,
    'project' => $projectName,
    'activity' => $activityType,
    'spent_time' => $spentTime,
    'date' => $workDate
]);