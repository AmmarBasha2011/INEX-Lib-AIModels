<?php

require_once __DIR__ . '/../BaseModel.php';

class HuggingFace extends BaseModel {
    public function chat($message) {
        $apiKey = getEnv('HUGGINGFACE_API_KEY');
        $url = 'https://api-inference.huggingface.co/models/HuggingFaceH4/zephyr-7b-beta';

        $data = [
            'inputs' => $message,
        ];

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ];
        $result = $this->sendRequest($url, $headers, $data);

        if (isset($result['error'])) {
            return $result['error'];
        }

        if (isset($result[0]['generated_text'])) {
            return $result[0]['generated_text'];
        }

        return 'Error: Could not retrieve a valid response from the API.';
    }
}
