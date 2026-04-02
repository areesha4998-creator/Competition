<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? '');
$password = trim($input['password'] ?? '');

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Username and password are required.']);
    exit;
}

if (strlen($username) < 3 || strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['error' => 'Username must be at least 3 characters and password must be at least 6 characters.']);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if user already exists
    $stmt = $db->prepare('SELECT id FROM users WHERE username = :u');
    $stmt->execute([':u' => $username]);
    if ($stmt->fetch()) {
        http_response_code(409); // Conflict
        echo json_encode(['error' => 'Username already exists. Please pick another one.']);
        exit;
    }
    
    // Securely hash the new user's password
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $insert = $db->prepare('INSERT INTO users (username, password_hash) VALUES (:u, :p)');
    $insert->execute([
        ':u' => $username,
        ':p' => $hash
    ]);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Registration successful! You can now log in.'
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
