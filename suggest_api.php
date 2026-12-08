<?php
require_once 'config/config.php';

header('Content-Type: application/json');

$keyword = trim($_GET['keyword'] ?? '');

if (strlen($keyword) < 2) {
    echo json_encode(['items' => []]);
    exit;
}

$result = getAnimeSuggest($keyword, 5);

echo json_encode([
    'success' => $result['success'],
    'message' => $result['message'],
    'data' => $result['data']
]);