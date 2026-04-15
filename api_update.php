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
    
    if (!isset($input['original_plate_number']) || empty($input['original_plate_number'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Original plate number is required']);
        exit;
    }
    
    $originalPlateNumber = trim($input['original_plate_number']);
    $plateNumber = trim($input['plate_number']);
    $ownerName = trim($input['owner_name']);
    $phoneNumber = trim($input['phone_number'] ?? '');
    $role = trim($input['role']);
    $className = trim($input['class_name'] ?? '');
    $otherDetails = trim($input['other_details'] ?? '');
    
    // Validate required fields
    if (empty($ownerName) || empty($role)) {
        http_response_code(400);
        echo json_encode(['error' => 'Owner name and role are required']);
        exit;
    }
    
    // Connect to database
    $pdo = get_pdo();
    
    // Check if original vehicle exists
    $checkStmt = $pdo->prepare('SELECT COUNT(*) FROM vehicles WHERE plate_number = ?');
    $checkStmt->execute([$originalPlateNumber]);
    $exists = $checkStmt->fetchColumn() > 0;
    
    if (!$exists) {
        http_response_code(404);
        echo json_encode(['error' => 'Vehicle not found']);
        exit;
    }
    
    // Check if new plate number already exists (if different from original)
    if ($plateNumber !== $originalPlateNumber) {
        $checkNewStmt = $pdo->prepare('SELECT COUNT(*) FROM vehicles WHERE plate_number = ?');
        $checkNewStmt->execute([$plateNumber]);
        $newExists = $checkNewStmt->fetchColumn() > 0;
        
        if ($newExists) {
            http_response_code(409);
            echo json_encode(['error' => 'Plate number already exists']);
            exit;
        }
    }
    
    // Update the vehicle
    $updateStmt = $pdo->prepare('
        UPDATE vehicles 
        SET plate_number = ?, owner_name = ?, phone_number = ?, role = ?, class_name = ?, other_details = ?, updated_at = CURRENT_TIMESTAMP
        WHERE plate_number = ?
    ');
    
    $result = $updateStmt->execute([
        $plateNumber,
        $ownerName,
        $phoneNumber,
        $role,
        $className,
        $otherDetails,
        $originalPlateNumber
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Vehicle updated successfully',
            'vehicle' => [
                'plate_number' => $plateNumber,
                'owner_name' => $ownerName,
                'phone_number' => $phoneNumber,
                'role' => $role,
                'class_name' => $className,
                'other_details' => $otherDetails
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update vehicle']);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>
