<?php

require_once __DIR__ . '/../BaseModel.php';

class DeepSeek extends BaseModel {
    public function chat($message) {
        $apiKey = getEnv('DEEPSEEK_API_KEY');
        $url = 'https://api.deepseek.com/chat/completions';

        $data = [
            'model' => 'deepseek-chat',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ]
        ];

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ];
        $result = $this->sendRequest($url, $headers, $data);

        if (isset($result['error'])) {
            return $result['error'];
        }

        if (isset($result['choices'][0]['message']['content'])) {
            return $result['choices'][0]['message']['content'];
        }

        return 'Error: Could not retrieve a valid response from the API.';
    }
}
