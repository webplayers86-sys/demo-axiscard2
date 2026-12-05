<?php

declare(strict_types=1);

header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'HEAD') {
    header('Location: application.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit;
}

$types = require __DIR__ . '/includes/enquiry-topics.php';
$topic = $_POST['topic'] ?? '';

if (in_array($topic, $types, true)) {
    $result = [
        'ok' => true,
        'message' => 'Sample enquiry completed.',
        'reference' => 'DEMO-' . strtoupper(bin2hex(random_bytes(4))),
        'type' => $topic,
    ];
} else {
    http_response_code(422);
    $result = ['ok' => false, 'message' => 'Choose a sample enquiry topic.'];
}

if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_THROW_ON_ERROR);
    exit;
}

require __DIR__ . '/application.php';
