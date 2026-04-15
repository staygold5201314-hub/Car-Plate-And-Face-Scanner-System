<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON body']);
    exit;
}

$plate = isset($input['plate_number']) ? trim($input['plate_number']) : '';
$owner = isset($input['owner_name']) ? trim($input['owner_name']) : '';
$phone = isset($input['phone_number']) ? trim($input['phone_number']) : null;
$role = isset($input['role']) ? trim($input['role']) : '';
$class = isset($input['class_name']) ? trim($input['class_name']) : null;
$other = isset($input['other_details']) ? trim($input['other_details']) : null;

if ($plate === '' || $owner === '' || ($role !== 'student' && $role !== 'staff')) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields or invalid role']);
    exit;
}

try {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('INSERT INTO vehicles (plate_number, owner_name, phone_number, role, class_name, other_details) VALUES (:p, :o, :ph, :r, :c, :ot)');
    $stmt->execute([
        ':p' => $plate,
        ':o' => $owner,
        ':ph' => $phone,
        ':r' => $role,
        ':c' => $class,
        ':ot' => $other,
    ]);
    echo json_encode(['ok' => true, 'id' => $pdo->lastInsertId()]);
} catch (PDOException $e) {
    if ((int)$e->getCode() === 23000) { // duplicate
        http_response_code(409);
        echo json_encode(['error' => 'Plate already exists']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Server error', 'details' => $e->getMessage()]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error', 'details' => $e->getMessage()]);
}


