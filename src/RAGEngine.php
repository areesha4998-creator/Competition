<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/GeminiClient.php';

class RAGEngine {
    private $db;
    private $gemini;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->gemini = new GeminiClient();
    }

    // 1. The Retrieval Phase (Semantic Search via MySQL Full-Text)
    public function retrieveContext($userQuery) {
        // MATCH AGAINST acts as a local lightweight semantic retriever
        $sql = "SELECT title, content, url, MATCH(title, content) AGAINST(:query1 IN NATURAL LANGUAGE MODE) as relevance 
                FROM trusted_sources 
                WHERE MATCH(title, content) AGAINST(:query2 IN NATURAL LANGUAGE MODE)
                ORDER BY relevance DESC 
                LIMIT 3";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':query1', $userQuery, PDO::PARAM_STR);
        $stmt->bindParam(':query2', $userQuery, PDO::PARAM_STR);
        $stmt->execute();
        
        $results = $stmt->fetchAll();
        
        // --- PHASE 5: NewsAPI Fallback Integration ---
        if (count($results) === 0) {
            $newsApiContext = $this->fetchFromNewsAPI($userQuery);
            if ($newsApiContext) {
                return $newsApiContext;
            }
            return "No verified trusted sources found locally or via external NewsAPI. I cannot definitively verify this claim based on available data.";
        }

        $context = "Here are the trusted facts retrieved from our database:\n\n";
        foreach ($results as $index => $row) {
            $context .= "Source " . ($index + 1) . ":\n";
            $context .= "Title: " . $row['title'] . "\n";
            $context .= "Content: " . $row['content'] . "\n";
            $context .= "URL: " . $row['url'] . "\n\n";
        }
        
        return $context;
    }

    private function fetchFromNewsAPI($query) {
        // You MUST get a free API Key from https://newsapi.org/register
        $apiKey = "29a2159d444a42df9ddc9ec6fbc83a6e"; 
        
        $encodedQuery = urlencode($query);
        $url = "https://newsapi.org/v2/everything?q={$encodedQuery}&language=en&sortBy=relevancy&pageSize=3&apiKey={$apiKey}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // NewsAPI requires a User-Agent header
        curl_setopt($ch, CURLOPT_USERAGENT, 'VeriTrustAI/1.0 (Phase 5 Agent)'); 
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        // Important: SSL verification might fail on local XAMPP
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200 && $response) {
            $data = json_decode($response, true);
            if (isset($data['articles']) && count($data['articles']) > 0) {
                $context = "Here are the real-time facts retrieved dynamically from NewsAPI.org:\n\n";
                foreach ($data['articles'] as $index => $article) {
                    $context .= "Source " . ($index + 1) . ":\n";
                    $context .= "Title: " . ($article['title'] ?? 'N/A') . "\n";
                    $context .= "Content: " . ($article['description'] ?? '') . " " . ($article['content'] ?? '') . "\n";
                    $context .= "URL: " . ($article['url'] ?? 'N/A') . "\n\n";
                }
                return $context;
            }
        }
        return null; // Return null if API fails or no articles found
    }

    // 2. The Augmented Generation Phase
    public function analyzeClaim($userQuery) {
        // Step 1: Retrieve Context using 'Semantic Search'
        $context = $this->retrieveContext($userQuery);

        // Step 2: Build the Augmented Prompt
        $prompt = "You are VeriTrust AI, a highly accurate Fake News Detection System.\n\n";
        $prompt .= "I will provide you with a 'User Claim' and a 'Trusted Context' that was retrieved using a semantic search over our verified database.\n";
        $prompt .= "Evaluate the truthfulness of the User Claim EXCLUSIVELY against the findings in the Trusted Context.\n";
        $prompt .= "CRITICAL: Carefully check the User Claim for satirical tone (like 'The Onion' parity) or highly ambiguous wording.\n";
        $prompt .= "Return your answer in RAW JSON format using this exact schema:\n";
        $prompt .= "{\n";
        $prompt .= '  "verdict": "FAKE" | "TRUE" | "UNVERIFIABLE" | "SATIRE" | "AMBIGUOUS",'."\n";
        $prompt .= '  "confidence_score": integer between 0 and 100,'."\n";
        $prompt .= '  "explanation": "A 2-3 sentence explanation based on the sources.",'."\n";
        $prompt .= '  "citations": ["URL 1", "URL 2"]'."\n";
        $prompt .= "}\n\n";
        $prompt .= "--- TRUSTED CONTEXT ---\n" . $context . "\n\n";
        $prompt .= "--- USER CLAIM ---\n" . $userQuery . "\n";

        // Step 3: Send to Gemini
        try {
            $geminiResponse = $this->gemini->generateVerdict($prompt);
            
            // Note: Since we use response_mime_type = application/json in config, 
            // Gemini will return raw JSON, but we will clean backticks just in case.
            $geminiResponse = str_replace(['```json', '```'], '', $geminiResponse);
            $parsedResponse = json_decode(trim($geminiResponse), true);
            
            if (!$parsedResponse) {
               throw new Exception("Failed to parse Gemini response as JSON.");
            }

            // Step 4: Log the query and result into history DB
            $verdict = $parsedResponse['verdict'] ?? 'UNVERIFIABLE';
            $score = $parsedResponse['confidence_score'] ?? 0;
            $this->logQuery($userQuery, $verdict, $score, trim($geminiResponse));

            return $parsedResponse;

        } catch (Exception $e) {
            return [
                "error" => "AI Engine Error: " . $e->getMessage()
            ];
        }
    }

    private function logQuery($query, $verdict, $score, $rawResponse) {
        $sql = "INSERT INTO search_history (user_query, verdict, score, raw_response) VALUES (:query, :verdict, :score, :raw)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':query' => $query,
            ':verdict' => $verdict,
            ':score' => $score,
            ':raw' => $rawResponse
        ]);
    }
}
?>
