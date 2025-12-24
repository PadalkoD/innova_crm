<?php


$conn = mysqli_connect(hostname: "localhost", username: "innova_user", password:'12345678', database:"innova_crm");
header('Content-Type: application/json');

if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection error']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST allowed']);
    exit;
}

$userId = $_POST['user_id'] ?? null;
$month  = $_POST['month'] ?? null; 

if (!$userId || !$month) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields: user_id, month']);
    exit;
}

if (!is_numeric($userId)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user_id']);
    exit;
}

if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid month format. Use YYYY-MM']);
    exit;
}

$year = (int)substr($month, 0, 4);
$mon  = (int)substr($month, 5, 2);
if ($mon < 1 || $mon > 12) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid month value']);
    exit;
}

$start = sprintf('%04d-%02d-01', $year, $mon);
$dt = DateTime::createFromFormat('Y-m-d', $start);
$dt->modify('first day of next month');
$end = $dt->format('Y-m-d'); 

$sql = "
    SELECT COALESCE(SUM(spent_time), 0) AS total_minutes
    FROM work_logs
    WHERE user_id = ?
      AND work_date >= ?
      AND work_date < ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iss", $userId, $start, $end);

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed']);
    exit;
}

$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);

$totalMinutes = (int)($row['total_minutes'] ?? 0);
$totalHours = round($totalMinutes / 60, 2);

echo json_encode([
    'status' => 'ok',
    'user_id' => (int)$userId,
    'month' => $month,
    'total_minutes' => $totalMinutes,
    'total_hours' => $totalHours
]);
