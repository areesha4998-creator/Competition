<?php
// Set infinite time limits to prevent crash on massive bulk inserts
set_time_limit(0);
ini_set('memory_limit', '1024M');

require_once __DIR__ . '/../src/Database.php';

class StressTester {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // High performance bulk insertion by chunking and utilizing PDO Transactions
    public function generateDummyRecords($count = 100000) {
        $chunkSize = 10000;
        $totalInserted = 0;
        
        $sqlStart = "INSERT INTO search_history (user_query, verdict, score, raw_response) VALUES ";
        $baseQuery = "(?, ?, ?, ?)";
        $verdicts = ['TRUE', 'FAKE', 'AMBIGUOUS', 'SATIRE', 'UNVERIFIABLE'];

        $startTime = microtime(true);

        try {
            $this->db->beginTransaction();

            while ($totalInserted < $count) {
                // Ensure we don't insert over the final count
                $currentChunk = min($chunkSize, $count - $totalInserted);
                
                $placeholders = [];
                $values = [];
                
                for ($i = 0; $i < $currentChunk; $i++) {
                    $placeholders[] = $baseQuery;
                    $values[] = "Stress Test Synthetic Log #" . ($totalInserted + $i);
                    $values[] = $verdicts[array_rand($verdicts)];
                    $values[] = rand(10, 99);
                    $values[] = '{"status": "stress_test_mode"}';
                }
                
                $query = $sqlStart . implode(', ', $placeholders);
                $stmt = $this->db->prepare($query);
                $stmt->execute($values);
                
                $totalInserted += $currentChunk;
            }

            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw new Exception("Stress Test aborted due to PDO error: " . $e->getMessage());
        }

        $endTime = microtime(true);
        $timeTaken = round($endTime - $startTime, 3);
        
        return [
            "message" => "Successfully bulk-inserted $count dummy records.",
            "time_taken_seconds" => $timeTaken,
            "records_per_second" => ($timeTaken > 0) ? round($count / $timeTaken) : $count
        ];
    }
}
?>
