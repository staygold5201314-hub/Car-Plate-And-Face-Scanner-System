<?php
// Face Scanner API - Handle face recognition and registration
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

try {
    $pdo = get_pdo();
    
    $action = $_GET['action'] ?? $_POST['action'] ?? '';
    
    switch ($action) {
        case 'register_face':
            registerFace($pdo);
            break;
        case 'recognize_face':
            recognizeFace($pdo);
            break;
        case 'list_faces':
            listFaces($pdo);
            break;
        case 'delete_face':
            deleteFace($pdo);
            break;
        case 'sync_with_vehicles':
            syncWithVehicles($pdo);
            break;
        case 'check_duplicate_face':
            checkDuplicateFace($pdo);
            break;
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function registerFace($pdo) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $required = ['face_id', 'plate_number', 'owner_name', 'face_encoding'];
    foreach ($required as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }
    
    // Generate unique face_id if not provided
    $face_id = $input['face_id'];
    if (empty($face_id)) {
        $face_id = 'face_' . uniqid() . '_' . time();
    }
    
    // Check if face_id already exists
    $stmt = $pdo->prepare("SELECT id FROM face_data WHERE face_id = ?");
    $stmt->execute([$face_id]);
    if ($stmt->fetch()) {
        throw new Exception('Face ID already exists');
    }
    
    // Check for exact duplicate plate_number + owner_name combination first
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM face_data WHERE plate_number = ? AND owner_name = ?");
    $stmt->execute([$input['plate_number'], $input['owner_name']]);
    $exactDuplicate = $stmt->fetch();
    
    if ($exactDuplicate['count'] > 0) {
        throw new Exception("Exact duplicate detected! Plate number '{$input['plate_number']}' with owner '{$input['owner_name']}' is already registered.");
    }
    
    // Check for duplicate face encoding (prevent registering the same face)
    $threshold = 0.4; // Lower threshold for duplicate detection (more strict)
    $inputEncoding = is_string($input['face_encoding']) ? json_decode($input['face_encoding'], true) : $input['face_encoding'];
    
    if (is_array($inputEncoding)) {
        $stmt = $pdo->prepare("SELECT face_id, plate_number, owner_name, face_encoding FROM face_data");
        $stmt->execute();
        $existingFaces = $stmt->fetchAll();
        
        foreach ($existingFaces as $existingFace) {
            $storedEncoding = json_decode($existingFace['face_encoding'], true);
            
            if (is_array($storedEncoding)) {
                $distance = calculateFaceDistance($storedEncoding, $inputEncoding);
                
                if ($distance <= $threshold) {
                    // Found a duplicate face
                    throw new Exception("Duplicate face detected! This face is already registered for plate number: {$existingFace['plate_number']} (Owner: {$existingFace['owner_name']}). Distance: " . round($distance, 3));
                }
            }
        }
    }
    
    // Also register in vehicles table to maintain consistency
    $vehicleData = [
        'plate_number' => $input['plate_number'],
        'owner_name' => $input['owner_name'],
        'phone_number' => $input['phone_number'] ?? null,
        'role' => $input['role'] ?? 'STUDENT',
        'class_name' => $input['class_name'] ?? null,
        'other_details' => $input['other_details'] ?? null
    ];
    
    // Check if vehicle already exists
    $stmt = $pdo->prepare("SELECT id FROM vehicles WHERE plate_number = ?");
    $stmt->execute([$vehicleData['plate_number']]);
    $existingVehicle = $stmt->fetch();
    
    if (!$existingVehicle) {
        // Insert into vehicles table
        $vehicleSQL = "INSERT INTO vehicles (plate_number, owner_name, phone_number, role, class_name, other_details) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($vehicleSQL);
        $stmt->execute([
            $vehicleData['plate_number'],
            $vehicleData['owner_name'],
            $vehicleData['phone_number'],
            $vehicleData['role'],
            $vehicleData['class_name'],
            $vehicleData['other_details']
        ]);
    }
    
    // Insert face data
    $sql = "INSERT INTO face_data (face_id, plate_number, owner_name, phone_number, role, class_name, other_details, face_encoding, face_image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        $face_id,
        $input['plate_number'],
        $input['owner_name'],
        $input['phone_number'] ?? null,
        $input['role'] ?? 'STUDENT',
        $input['class_name'] ?? null,
        $input['other_details'] ?? null,
        $input['face_encoding'],
        isset($input['face_image']) ? base64_decode($input['face_image']) : null
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Face registered successfully',
            'face_id' => $face_id,
            'vehicle_registered' => !$existingVehicle
        ]);
    } else {
        throw new Exception('Failed to register face');
    }
}

function recognizeFace($pdo) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['face_encoding'])) {
        throw new Exception('Missing face encoding');
    }
    
    $threshold = $input['threshold'] ?? 0.6; // Default threshold for face matching
    
    // Get all face encodings from database
    $stmt = $pdo->prepare("SELECT face_id, plate_number, owner_name, phone_number, role, class_name, other_details, face_encoding FROM face_data");
    $stmt->execute();
    $faces = $stmt->fetchAll();
    
    $bestMatch = null;
    $bestDistance = PHP_FLOAT_MAX;
    
    foreach ($faces as $face) {
        $storedEncoding = json_decode($face['face_encoding'], true);
        $inputEncoding = $input['face_encoding'];
        
        if (is_array($storedEncoding) && is_array($inputEncoding)) {
            $distance = calculateFaceDistance($storedEncoding, $inputEncoding);
            
            if ($distance < $bestDistance && $distance <= $threshold) {
                $bestDistance = $distance;
                $bestMatch = $face;
            }
        }
    }
    
    if ($bestMatch) {
        echo json_encode([
            'success' => true,
            'found' => true,
            'confidence' => 1 - $bestDistance, // Convert distance to confidence
            'face_data' => [
                'face_id' => $bestMatch['face_id'],
                'plate_number' => $bestMatch['plate_number'],
                'owner_name' => $bestMatch['owner_name'],
                'phone_number' => $bestMatch['phone_number'],
                'role' => $bestMatch['role'],
                'class_name' => $bestMatch['class_name'],
                'other_details' => $bestMatch['other_details']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'found' => false,
            'message' => 'No matching face found'
        ]);
    }
}

function listFaces($pdo) {
    $limit = $_GET['limit'] ?? 50;
    $offset = $_GET['offset'] ?? 0;
    
    $stmt = $pdo->prepare("
        SELECT face_id, plate_number, owner_name, phone_number, role, class_name, other_details, face_image, created_at 
        FROM face_data 
        ORDER BY created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$limit, $offset]);
    $faces = $stmt->fetchAll();
    
    // Convert face_image blob to base64 for each face
    foreach ($faces as &$face) {
        if ($face['face_image']) {
            $face['face_image'] = base64_encode($face['face_image']);
        } else {
            $face['face_image'] = null;
        }
    }
    
    echo json_encode([
        'success' => true,
        'faces' => $faces,
        'count' => count($faces)
    ]);
}

function deleteFace($pdo) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['face_id'])) {
        throw new Exception('Missing face_id');
    }
    
    $stmt = $pdo->prepare("DELETE FROM face_data WHERE face_id = ?");
    $result = $stmt->execute([$input['face_id']]);
    
    if ($result && $stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Face deleted successfully'
        ]);
    } else {
        throw new Exception('Face not found or deletion failed');
    }
}

function syncWithVehicles($pdo) {
    // This function ensures face_data is synced with vehicles table
    $stmt = $pdo->prepare("
        SELECT DISTINCT plate_number, owner_name, phone_number, role, class_name, other_details 
        FROM vehicles 
        WHERE plate_number NOT IN (SELECT DISTINCT plate_number FROM face_data)
    ");
    $stmt->execute();
    $vehiclesWithoutFaces = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'vehicles_without_faces' => $vehiclesWithoutFaces,
        'count' => count($vehiclesWithoutFaces)
    ]);
}

function checkDuplicateFace($pdo) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['face_encoding'])) {
        throw new Exception('Missing face encoding');
    }
    
    $threshold = 0.4; // Same threshold as in registerFace
    $inputEncoding = is_string($input['face_encoding']) ? json_decode($input['face_encoding'], true) : $input['face_encoding'];
    
    if (!is_array($inputEncoding)) {
        throw new Exception('Invalid face encoding format');
    }
    
    // Get all face encodings from database
    $stmt = $pdo->prepare("SELECT face_id, plate_number, owner_name, face_encoding FROM face_data");
    $stmt->execute();
    $existingFaces = $stmt->fetchAll();
    
    $duplicates = [];
    
    foreach ($existingFaces as $existingFace) {
        $storedEncoding = json_decode($existingFace['face_encoding'], true);
        
        if (is_array($storedEncoding)) {
            $distance = calculateFaceDistance($storedEncoding, $inputEncoding);
            
            if ($distance <= $threshold) {
                $duplicates[] = [
                    'face_id' => $existingFace['face_id'],
                    'plate_number' => $existingFace['plate_number'],
                    'owner_name' => $existingFace['owner_name'],
                    'distance' => round($distance, 3),
                    'confidence' => round(1 - $distance, 3)
                ];
            }
        }
    }
    
    echo json_encode([
        'success' => true,
        'is_duplicate' => count($duplicates) > 0,
        'duplicates' => $duplicates,
        'count' => count($duplicates)
    ]);
}

function calculateFaceDistance($encoding1, $encoding2) {
    if (count($encoding1) !== count($encoding2)) {
        return PHP_FLOAT_MAX;
    }
    
    $sum = 0;
    for ($i = 0; $i < count($encoding1); $i++) {
        $diff = $encoding1[$i] - $encoding2[$i];
        $sum += $diff * $diff;
    }
    
    return sqrt($sum);
}
?>
