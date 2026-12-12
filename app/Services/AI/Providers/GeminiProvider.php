<?php

namespace App\Services\AI\Providers;

use App\Services\AI\AiResponse;
use App\Services\AI\Contracts\AiProviderInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiProvider implements AiProviderInterface
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $model = 'gemini-2.0-flash',
    ) {}

    public function name(): string
    {
        return 'gemini';
    }

    public function chat(array $messages, int $maxTokens = 800, float $temperature = 0.3): AiResponse
    {
        if (trim($this->apiKey) === '') {
            throw new RuntimeException('Gemini API key is not configured in Admin > Platform Settings > AI Providers.');
        }

        $systemParts = [];
        $contents = [];
        foreach ($messages as $m) {
            if ($m['role'] === 'system') {
                $systemParts[] = ['text' => $m['content']];

                continue;
            }
            $contents[] = [
                'role' => $m['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $m['content']]],
            ];
        }

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'maxOutputTokens' => $maxTokens,
                'temperature' => $temperature,
            ],
        ];

        if ($systemParts !== []) {
            $payload['systemInstruction'] = ['parts' => $systemParts];
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key=".urlencode($this->apiKey);
        $response = Http::timeout(35)->post($url, $payload);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini request failed: '.$response->json('error.message', $response->status()));
        }

        $data = $response->json();
        $content = (string) ($data['candidates'][0]['content']['parts'][0]['text'] ?? '');
        $promptTokens = (int) ($data['usageMetadata']['promptTokenCount'] ?? 0);
        $completionTokens = (int) ($data['usageMetadata']['candidatesTokenCount'] ?? 0);

        return new AiResponse(
            content: trim($content),
            provider: $this->name(),
            model: $this->model,
            promptTokens: $promptTokens,
            completionTokens: $completionTokens,
            estimatedCostUsd: $this->estimateCost($promptTokens, $completionTokens),
        );
    }

    public function analyzeImage(string $prompt, string $base64Data, string $mimeType, int $maxTokens = 800): AiResponse
    {
        if (trim($this->apiKey) === '') {
            throw new RuntimeException('Gemini API key is not configured in Admin > Platform Settings > AI Providers.');
        }

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt],
                        ['inlineData' => ['mimeType' => $mimeType, 'data' => $base64Data]],
                    ],
                ],
            ],
            'generationConfig' => ['maxOutputTokens' => $maxTokens],
        ];

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key=".urlencode($this->apiKey);
        $response = Http::timeout(45)->post($url, $payload);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini Vision request failed: '.$response->json('error.message', $response->status()));
        }

        $data = $response->json();
        $content = (string) ($data['candidates'][0]['content']['parts'][0]['text'] ?? '');
        $promptTokens = (int) ($data['usageMetadata']['promptTokenCount'] ?? 0);
        $completionTokens = (int) ($data['usageMetadata']['candidatesTokenCount'] ?? 0);

        return new AiResponse(
            content: trim($content),
            provider: $this->name(),
            model: $this->model,
            promptTokens: $promptTokens,
            completionTokens: $completionTokens,
            estimatedCostUsd: $this->estimateCost($promptTokens, $completionTokens),
        );
    }

    public function estimateCost(int $promptTokens, int $completionTokens): float
    {
        return round((($promptTokens / 1_000_000) * 0.10) + (($completionTokens / 1_000_000) * 0.40), 6);
    }
}
