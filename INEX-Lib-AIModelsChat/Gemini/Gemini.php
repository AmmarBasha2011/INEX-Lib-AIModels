<?php

require_once __DIR__ . '/../BaseModel.php';

class Gemini extends BaseModel {
    public function chat($message) {
        $apiKey = getEnv('GEMINI_API_KEY');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . $apiKey;

        $data = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $message
                        ]
                    ]
                ]
            ]
        ];

        $headers = ['Content-Type: application/json'];
        $result = $this->sendRequest($url, $headers, $data);

        if (isset($result['error'])) {
            return $result['error'];
        }

        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return $result['candidates'][0]['content']['parts'][0]['text'];
        }

        return 'Error: Could not retrieve a valid response from the API.';
    }
}
