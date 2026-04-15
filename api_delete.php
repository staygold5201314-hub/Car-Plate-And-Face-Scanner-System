<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['plate_number']) || empty($input['plate_number'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Plate number is required']);
        exit;
    }
    
    $plateNumber = trim($input['plate_number']);
    
    $pdo = get_pdo();
    
    // Check if vehicle exists
    $checkStmt = $pdo->prepare('SELECT COUNT(*) FROM vehicles WHERE plate_number = ?');
    $checkStmt->execute([$plateNumber]);
    $exists = $checkStmt->fetchColumn() > 0;
    
    if (!$exists) {
        http_response_code(404);
        echo json_encode(['error' => 'Vehicle not found']);
        exit;
    }
    
    // Delete the vehicle
    $deleteStmt = $pdo->prepare('DELETE FROM vehicles WHERE plate_number = ?');
    $result = $deleteStmt->execute([$plateNumber]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Vehicle deleted successfully',
            'plate_number' => $plateNumber
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete vehicle']);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>
