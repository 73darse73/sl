<?php

namespace AiSl;

class AiClient
{
    private $apiKey;
    private $model;

    public function __construct()
    {
        $this->apiKey = getenv('OPENAI_API_KEY');
        $this->model = getenv('AI_SL_MODEL') ?: 'gpt-4o-mini';
    }

    public function hasApiKey(): bool
    {
        return !empty($this->apiKey);
    }

    public function callApi(string $prompt): ?string
    {
        if (!$this->hasApiKey()) {
            return null;
        }

        $data = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            'max_tokens' => 500,
            'temperature' => 0.8,
        ];

        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || $response === false) {
            return null;
        }

        $json = json_decode($response, true);
        if (!isset($json['choices'][0]['message']['content'])) {
            return null;
        }

        return trim($json['choices'][0]['message']['content']);
    }
}
