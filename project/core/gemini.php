<?php

// Sends a prompt to the Google Gemini API and returns the decoded JSON answer.
// Throws RuntimeException with a readable message when something goes wrong.
function gemini_json(string $prompt): array
{
    if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '' || strpos(GEMINI_API_KEY, 'PASTE_') === 0) {
        throw new RuntimeException('No Gemini API key is set. Add it to core/config.php.');
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL is not enabled.');
    }

    $request = [
        'contents' => [[
            'parts' => [['text' => $prompt]]
        ]],
        'generationConfig' => [
            'responseMimeType' => 'application/json',
            'temperature' => 0.2
        ]
    ];

    $curl = curl_init('https://generativelanguage.googleapis.com/v1beta/models/' . GEMINI_MODEL . ':generateContent');
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . GEMINI_API_KEY],
        CURLOPT_POSTFIELDS => json_encode($request),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 45
    ]);

    $response = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);

    if ($response === false) {
        throw new RuntimeException('Could not reach the Gemini API: ' . $curlError);
    }

    $data = json_decode($response, true);
    $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
    if ($status < 200 || $status >= 300 || !$text) {
        throw new RuntimeException('Gemini API error: ' . ($data['error']['message'] ?? "HTTP $status"));
    }

    $answer = json_decode($text, true);
    if (!is_array($answer)) {
        throw new RuntimeException('Gemini did not return the expected format. Please refresh to try again.');
    }
    return $answer;
}

?>
