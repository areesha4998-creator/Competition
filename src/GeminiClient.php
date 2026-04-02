<?php
require_once __DIR__ . '/../config.php';

class GeminiClient {
    private $apiKey;
    // We are using gemini-2.5-flash as requested
    private $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";

    public function __construct() {
        $this->apiKey = GEMINI_API_KEY;
    }

    public function generateVerdict($augmentedPrompt) {
        if ($this->apiKey === 'YOUR_GEMINI_API_KEY_HERE') {
            throw new Exception("Please enter your actual Gemini API Key in config.php");
        }

        $url = $this->apiUrl . "?key=" . $this->apiKey;

        // Gemini JSON payload
        $data = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $augmentedPrompt]
                    ]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.1, // Low temperature for high factual accuracy
                "response_mime_type" => "application/json" // Force JSON return from Gemini (Supported in 2.5 Flash)
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local XAMPP environments
        
        $response = curl_exec($ch);
        if(curl_errno($ch)){
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception("cURL Error: " . $error);
        }
        curl_close($ch);

        $jsonResponse = json_decode($response, true);
        
        if (isset($jsonResponse['error'])) {
            throw new Exception("Gemini API Error: " . $jsonResponse['error']['message']);
        }

        // Extract the text response
        if (isset($jsonResponse['candidates'][0]['content']['parts'][0]['text'])) {
            return $jsonResponse['candidates'][0]['content']['parts'][0]['text'];
        }

        throw new Exception("Unexpected API response format.");
    }
}
?>
