<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
if ($limit < 1) { $limit = 1; }
if ($limit > 200) { $limit = 200; }

try {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT id, plate_number, owner_name, phone_number, role, class_name, other_details, created_at FROM vehicles ORDER BY created_at DESC, id DESC LIMIT :lim');
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    echo json_encode(['ok' => true, 'vehicles' => $rows]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error', 'details' => $e->getMessage()]);
}


