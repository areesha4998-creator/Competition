<?php
// Simulate the POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$postData = json_encode(['claim' => 'mahira khan is died']);

// Create a mock stream for php://input
$stream = fopen('php://memory','r+');
fwrite($stream, $postData);
rewind($stream);

// Override file_get_contents to read from our memory stream inside the target file? No, we can just test RAGEngine directly.

require_once __DIR__ . '/src/RAGEngine.php';

try {
    $engine = new RAGEngine();
    $result = $engine->analyzeClaim('mahira khan is died');
    echo "SUCCESS:\n";
    print_r($result);
} catch (Exception $e) {
    echo "ERROR:\n";
    echo $e->getMessage();
}
?>
