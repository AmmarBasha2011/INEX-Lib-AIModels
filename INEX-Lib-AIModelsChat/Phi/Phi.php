<?php

require_once __DIR__ . '/../BaseModel.php';

class Phi extends BaseModel {
    public function chat($message) {
        $apiKey = getEnv('NVIDIA_API_KEY');
        $url = 'https://integrate.api.nvidia.com/v1/chat/completions';

        $data = [
            'model' => 'microsoft/phi-3-medium-4k-instruct',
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
