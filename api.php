<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // CORS ke liye

$apiKey = "AIzaSyA10Vl4MDPqtAw2QnLucOZ9CoSIHRxyU3Y"; // apni Gemini API key yahan dalo

$difficulty = $_GET['difficulty'] ?? 'easy';

if ($difficulty == "easy") {
    $prompt = "Generate a short typing test paragraph using only simple, common English words (like: the, cat, dog, run, sit). Max 30 words. Only return the paragraph, nothing else.";
} elseif ($difficulty == "medium") {
    $prompt = "Generate a medium difficulty typing test paragraph with everyday English words. Max 35 words. Only return the paragraph, nothing else.";
} else {
    $prompt = "Generate a hard typing test paragraph using advanced vocabulary and longer words. Max 40 words. Only return the paragraph, nothing else.";
}

// ✅ Sahi URL - gemini-1.5-flash model
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-lite:generateContent?key=" . $apiKey;

// ✅ Sahi request format - "contents" array mein wrap karo
$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature"     => 0.7,
        "maxOutputTokens" => 300
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$err      = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Agar curl hi fail ho gaya
if ($response === false) {
    echo json_encode(["error" => "cURL request failed: $err"]);
    exit;
}

$decoded = json_decode($response, true);

// HTTP error check (e.g. 400, 403, 404)
if ($httpCode !== 200) {
    echo json_encode([
        "error"    => "Gemini API error (HTTP $httpCode)",
        "details"  => $decoded
    ]);
    exit;
}

// ✅ Text extract karke cleanly return karo
$text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? null;

if (!$text) {
    echo json_encode(["error" => "No text in response", "raw" => $decoded]);
    exit;
}

// Clean up (newlines hata do)
$text = trim(preg_replace('/\s+/', ' ', $text));

echo json_encode(["text" => $text]);
?>