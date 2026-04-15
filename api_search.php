<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

$plate = isset($_GET['plate']) ? trim($_GET['plate']) : '';
if ($plate === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Missing plate parameter']);
    exit;
}

// Normalize plate (uppercase, remove spaces and hyphens)
$normalized = strtoupper(preg_replace('/[^A-Z0-9]/', '', $plate));

try {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT id, plate_number, owner_name, phone_number, role, class_name, other_details FROM vehicles WHERE REPLACE(REPLACE(UPPER(plate_number), "-", ""), " ", "") = :plate LIMIT 1');
    $stmt->execute([':plate' => $normalized]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        echo json_encode(['found' => false]);
        exit;
    }
    echo json_encode(['found' => true, 'vehicle' => $row]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error', 'details' => $e->getMessage()]);
}


