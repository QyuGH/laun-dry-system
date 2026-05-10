<?php

require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$temperature = filter_input(INPUT_POST, 'temperature', FILTER_VALIDATE_FLOAT);
$humidity    = filter_input(INPUT_POST, 'humidity',    FILTER_VALIDATE_FLOAT);
$rain_analog = filter_input(INPUT_POST, 'rain_analog', FILTER_VALIDATE_INT);
$is_raining  = filter_input(INPUT_POST, 'is_raining',  FILTER_VALIDATE_INT);
$position    = filter_input(INPUT_POST, 'position',    FILTER_SANITIZE_SPECIAL_CHARS);

if ($temperature === false || $humidity === false || $rain_analog === false
    || $is_raining === null || $position === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing fields']);
    exit;
}

$allowed_positions = ['inside', 'outside'];
if (!in_array($position, $allowed_positions, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid position value']);
    exit;
}

$conn = getConnection();
$stmt = $conn->prepare(
    'INSERT INTO sensor_logs (temperature, humidity, rain_analog, is_raining, position)
     VALUES (?, ?, ?, ?, ?)'
);

$stmt->bind_param('ddiis', $temperature, $humidity, $rain_analog, $is_raining, $position);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save data']);
}

$stmt->close();
$conn->close();