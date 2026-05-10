<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$esp32_ip = 'http://192.168.254.116';

$context = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'timeout' => 3,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents($esp32_ip . '/toggle', false, $context);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Could not reach ESP32']);
    exit;
}

echo json_encode(['success' => true, 'esp32_response' => $response]);