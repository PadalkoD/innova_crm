<?php
// get_user_projects.php

$conn = mysqli_connect(hostname: "localhost", username: "innova_user", password: '12345678', database: "innova_crm");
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

if (!$userId) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required field: user_id']);
    exit;
}

if (!is_numeric($userId)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user_id']);
    exit;
}

$sql = "
    SELECT p.name
    FROM user_projects up
    JOIN projects p ON p.id = up.project_id
    WHERE up.user_id = ?
    ORDER BY p.name ASC
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed']);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $userId);

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed']);
    exit;
}

$res = mysqli_stmt_get_result($stmt);

$projects = [];
while ($row = mysqli_fetch_assoc($res)) {
    $projects[] = $row['name'];
}

echo json_encode([
    'status' => 'ok',
    'user_id' => (int)$userId,
    'projects' => $projects
]);
