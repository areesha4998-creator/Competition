<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../scripts/StressTester.php';

// Prevent timeout for large inserts
set_time_limit(300); 

try {
    $tester = new StressTester();
    // Defaulting to 100,000 for realistic fast local testing. You can test 1M if XAMPP RAM allows!
    $count = 100000; 
    $result = $tester->generateDummyRecords($count);
    
    echo json_encode([
        'status' => 'success',
        'count' => $count,
        'time_taken_seconds' => $result['time_taken_seconds'],
        'records_per_second' => $result['records_per_second']
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
