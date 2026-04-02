<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/JWTHandler.php';

// Auth check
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
    echo json_encode(['error' => 'Unauthorized Access. Please login.']);
    exit;
}

$jwtHandler = new JWTHandler();
if (!$jwtHandler->validateToken($matches[1])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid token.']);
    exit;
}

// Handle request
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (empty($input['title']) || empty($input['content'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Title and content are required.']);
    exit;
}

$title = trim($input['title']);
$content = trim($input['content']);
$url = trim($input['url'] ?? '');

try {
    $db = (new Database())->getConnection();
    $sql = "INSERT INTO trusted_sources (title, content, url) VALUES (:title, :content, :url)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':url' => $url
    ]);
    
    echo json_encode(['success' => true, 'message' => 'News successfully added to trusted knowledge base!']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
