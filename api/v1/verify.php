<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow external requests for Phase 5
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Very basic API Key check for Phase 5 demo
$headers = apache_request_headers();
$apiKey = $headers['X-API-Key'] ?? $headers['x-api-key'] ?? $_SERVER['HTTP_X_API_KEY'] ?? '';

if ($apiKey !== 'TEST_KEY_123') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden Access. Invalid or missing X-API-Key.']);
    exit;
}

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (empty($input['claim'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing claim in request body.']);
    exit;
}

// For Phase 5, we directly utilize the core RAGEngine
require_once __DIR__ . '/../../src/RAGEngine.php';

try {
    $engine = new RAGEngine();
    $result = $engine->analyzeClaim($input['claim']);
    
    // In developer API, we wrap it in a standard envelope
    echo json_encode([
        'status' => 'success',
        'data' => $result,
        'powered_by' => 'VeriTrust API v1'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'RAG Engine Failure: ' . $e->getMessage()]);
}
?>
