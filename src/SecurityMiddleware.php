<?php
require_once __DIR__ . '/Database.php';

class SecurityMiddleware {
    private $db;
    private $limitWindowSeconds = 60; // 1 minute timeframe
    private $maxRequests = 5; // Free AI tier protection

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // 1. Prompt Injection Defense (Deep Payload Scanning)
    public function scanForInjection($userInput) {
        // Regex patterns to block adversarial manipulation attempts
        $injectionPatterns = [
            '/(ignore|override|disregard|forget)(.*)(previous|system)?\s*(instructions|prompts|directions)/i',
            '/you are actually/i',
            '/system prompt/i',
            '/from now on/i',
            '/act as a/i'
        ];

        foreach ($injectionPatterns as $pattern) {
            if (preg_match($pattern, $userInput)) {
                return false; // Malicious prompt injection detected!
            }
        }
        return true; // Input is safe
    }

    // 2. High-Performance Rate Limiter by User IP
    public function checkRateLimit($ip) {
        // Clear expired timeframe windows globally to keep DB lightning fast
        $cleanupSql = "DELETE FROM rate_limits WHERE window_start < (NOW() - INTERVAL :seconds SECOND)";
        $stmt = $this->db->prepare($cleanupSql);
        $stmt->execute([':seconds' => $this->limitWindowSeconds]);

        // Check if current IP has overwhelmed the endpoint
        $sql = "SELECT request_count FROM rate_limits WHERE ip_address = :ip";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':ip' => $ip]);
        $row = $stmt->fetch();

        if ($row) {
            if ($row['request_count'] >= $this->maxRequests) {
                return false; // Block request, user exceeded 5 pings.
            } else {
                $update = "UPDATE rate_limits SET request_count = request_count + 1 WHERE ip_address = :ip";
                $this->db->prepare($update)->execute([':ip' => $ip]);
                return true;
            }
        } else {
            // First request from this user
            $insert = "INSERT INTO rate_limits (ip_address, request_count) VALUES (:ip, 1)";
            $this->db->prepare($insert)->execute([':ip' => $ip]);
            return true;
        }
    }
    
    // Grabs accurate remote IP
    public function getClientIp() {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
}
?>
