<?php

require_once __DIR__ . '/db.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$conn   = getConnection();
$result = $conn->query(
    'SELECT temperature, humidity, rain_analog, is_raining, position, recorded_at
     FROM sensor_logs
     ORDER BY id DESC
     LIMIT 1'
);

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'No data available']);
    $conn->close();
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    'temperature' => (float) $row['temperature'],
    'humidity'    => (float) $row['humidity'],
    'rain_analog' => (int)   $row['rain_analog'],
    'is_raining'  => (bool)  $row['is_raining'],
    'position'    => $row['position'],
    'recorded_at' => $row['recorded_at']
]);

$conn->close();