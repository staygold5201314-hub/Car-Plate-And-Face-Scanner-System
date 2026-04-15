<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

// Expect a base64-encoded PNG/JPEG image in JSON: { image: 'data:image/png;base64,...' }
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input) || empty($input['image'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing image']);
    exit;
}

$dataUrl = $input['image'];
if (!preg_match('/^data:image\/(png|jpeg);base64,/', $dataUrl)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid image format']);
    exit;
}

$base64 = substr($dataUrl, strpos($dataUrl, ',') + 1);
$binary = base64_decode($base64);
if ($binary === false) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid base64']);
    exit;
}

try {
    $tmp = tempnam(sys_get_temp_dir(), 'ocr_');
    file_put_contents($tmp, $binary);

    $ch = curl_init();
    $post = [
        'apikey' => OCRSPACE_API_KEY,
        'language' => 'eng',
        'isOverlayRequired' => 'false',
        'scale' => 'true',
        'OCREngine' => 2,
        'detectOrientation' => 'true',
        'isTable' => 'false',
        'file' => new CURLFile($tmp, 'application/octet-stream', 'plate.jpg')
    ];
    curl_setopt_array($ch, [
        CURLOPT_URL => 'https://api.ocr.space/parse/image',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $post,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'Car Plate Scanner/1.0'
    ]);
    $resp = curl_exec($ch);
    $curlError = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    @unlink($tmp);

    if ($resp === false) {
        throw new Exception('cURL error: ' . $curlError);
    }

    if ($status < 200 || $status >= 300) {
        throw new Exception('OCR service error: HTTP ' . $status . ' - ' . $resp);
    }
    
    $j = json_decode($resp, true);
    if (!is_array($j)) {
        throw new Exception('Invalid OCR response: ' . $resp);
    }
    
    // Check for OCR.Space API errors
    if (isset($j['IsErroredOnProcessing']) && $j['IsErroredOnProcessing'] === true) {
        $errorMsg = isset($j['ErrorMessage']) ? $j['ErrorMessage'] : 'OCR processing error';
        throw new Exception('OCR processing failed: ' . $errorMsg);
    }
    
    $rawText = '';
    if (!empty($j['ParsedResults'][0]['ParsedText'])) {
        $rawText = $j['ParsedResults'][0]['ParsedText'];
    }
    
    echo json_encode(['ok' => true, 'text' => $rawText]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error', 'details' => $e->getMessage()]);
}


