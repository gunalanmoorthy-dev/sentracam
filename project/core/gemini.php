<?php

// Sends a prompt to the Google Gemini API and returns the decoded JSON answer.
// If Google says the model is busy (e.g. "high demand"), it waits briefly and tries again,
// then tries other Gemini models, so the dashboard still works at busy times.
// Throws RuntimeException with a readable message when every attempt fails.
function gemini_json(string $prompt): array
{
    if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '' || strpos(GEMINI_API_KEY, 'PASTE_') === 0) {
        throw new RuntimeException('No Gemini API key is set. Add it to core/config.php.');
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL is not enabled.');
    }

    $request = json_encode([
        'contents' => [[
            'parts' => [['text' => $prompt]]
        ]],
        'generationConfig' => [
            'responseMimeType' => 'application/json',
            'temperature' => 0.2
        ]
    ]);

    // Main model twice (with a short pause), then two backup Gemini models
    $attempts = [GEMINI_MODEL, GEMINI_MODEL, 'gemini-2.5-flash-lite', 'gemini-2.5-flash'];
    $busyCodes = [429, 500, 502, 503, 504];
    $lastError = 'Unknown error';

    foreach ($attempts as $i => $model) {
        if ($i === 1) {
            sleep(2);   // give a busy model a moment before asking again
        }

        $curl = curl_init('https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent');
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . GEMINI_API_KEY],
            CURLOPT_POSTFIELDS => $request,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($response === false) {
            $lastError = 'Could not reach the Gemini API: ' . curl_error($curl);
            continue;
        }

        $data = json_decode($response, true);

        // Join the text parts of the answer (skipping any "thought" parts)
        $text = '';
        foreach ($data['candidates'][0]['content']['parts'] ?? [] as $part) {
            if (empty($part['thought']) && isset($part['text'])) {
                $text .= $part['text'];
            }
        }

        if ($status >= 200 && $status < 300 && $text !== '') {
            $answer = json_decode($text, true);
            if (is_array($answer)) {
                return $answer;
            }
            $lastError = 'Gemini did not return the expected format.';
            continue;
        }

        $lastError = 'Gemini API error: ' . ($data['error']['message'] ?? "HTTP $status");

        // A wrong key or bad request will not fix itself, so stop trying
        if (!in_array($status, $busyCodes, true)) {
            break;
        }
    }

    throw new RuntimeException($lastError . ' Please click "Regenerate analysis" to try again.');
}

?>
