<?php

require_once __DIR__ . '/../BaseModel.php';

class Claude extends BaseModel {
    public function chat($message) {
        $apiKey = getEnv('CLAUDE_API_KEY');
        $url = 'https://api.anthropic.com/v1/messages';

        $data = [
            'model' => 'claude-3-opus-20240229',
            'max_tokens' => 1024,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ]
        ];

        $headers = [
            'x-api-key: ' . $apiKey,
            'anthropic-version: 2023-06-01',
            'content-type: application/json'
        ];
        $result = $this->sendRequest($url, $headers, $data);

        if (isset($result['error'])) {
            return $result['error'];
        }

        if (isset($result['content'][0]['text'])) {
            return $result['content'][0]['text'];
        }

        return 'Error: Could not retrieve a valid response from the API.';
    }
}
