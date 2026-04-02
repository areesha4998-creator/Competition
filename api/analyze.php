<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // For local development allow all origins
require_once __DIR__ . '/../src/RAGEngine.php';
require_once __DIR__ . '/../src/SecurityMiddleware.php';
require_once __DIR__ . '/../src/JWTHandler.php';

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method Not Allowed. Must use POST.']);
    http_response_code(405);
    exit;
}

// 1. JWT Authentication
// Apache CGI aggressively strips standard HTTP_AUTHORIZATION, so we utilize aggressive fallbacks
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if (empty($authHeader) && function_exists('apache_request_headers')) {
    $requestHeaders = apache_request_headers();
    $authHeader = $requestHeaders['Authorization'] ?? $requestHeaders['authorization'] ?? '';
}
if (empty($authHeader)) {
    $authHeader = $_SERVER['HTTP_X_AUTHORIZATION'] ?? '';
}

if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized Access. Missing or malformed authentication token.']);
    exit;
}

$jwtHandler = new JWTHandler();
$userData = $jwtHandler->validateToken($matches[1]);
if (!$userData) {
    http_response_code(401);
    echo json_encode(['error' => 'Your security session has expired or the token is invalid. Please log in again.']);
    exit;
}

// 2. Rate Limiting Middleware
$security = new SecurityMiddleware();
if (!$security->checkRateLimit($security->getClientIp())) {
    http_response_code(429);
    echo json_encode(['error' => 'Rate Limit Exceeded. You are limited to 5 queries per minute per IP.']);
    exit;
}

// Get raw POST body
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (!isset($input['claim']) || empty(trim($input['claim']))) {
    echo json_encode(['error' => 'Please provide a claim or news snippet to verify in the "claim" field.']);
    http_response_code(400);
    exit;
}

$userClaim = trim($input['claim']);

// 3. Prompt Injection Defense
if (!$security->scanForInjection($userClaim)) {
    http_response_code(403);
    echo json_encode(['error' => 'SECURITY ALERT: Prompt manipulation detected. Request blocked.']);
    exit;
}

try {
    $engine = new RAGEngine();
    $result = $engine->analyzeClaim($userClaim);
    
    if (isset($result['error'])) {
        http_response_code(500);
        echo json_encode($result);
    } else {
        http_response_code(200);
        echo json_encode($result);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error: ' . $e->getMessage()]);
}
?>
