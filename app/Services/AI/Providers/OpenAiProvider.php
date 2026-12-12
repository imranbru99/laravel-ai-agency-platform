<?php

namespace App\Services\AI\Providers;

use App\Services\AI\AiResponse;
use App\Services\AI\Contracts\AiProviderInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiProvider implements AiProviderInterface
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $model = 'gpt-4o-mini',
    ) {}

    public function name(): string
    {
        return 'openai';
    }

    public function chat(array $messages, int $maxTokens = 800, float $temperature = 0.3): AiResponse
    {
        if (trim($this->apiKey) === '') {
            throw new RuntimeException('OpenAI API key is not configured in Admin > Platform Settings > AI Providers.');
        }

        $response = Http::withToken($this->apiKey)
            ->timeout(35)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model,
                'messages' => $messages,
                'max_tokens' => $maxTokens,
                'temperature' => $temperature,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('OpenAI request failed: '.$response->json('error.message', $response->status()));
        }

        $data = $response->json();
        $content = (string) ($data['choices'][0]['message']['content'] ?? '');
        $promptTokens = (int) ($data['usage']['prompt_tokens'] ?? 0);
        $completionTokens = (int) ($data['usage']['completion_tokens'] ?? 0);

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
            throw new RuntimeException('OpenAI API key is not configured in Admin > Platform Settings > AI Providers.');
        }

        $response = Http::withToken($this->apiKey)
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model,
                'max_tokens' => $maxTokens,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $prompt],
                            ['type' => 'image_url', 'image_url' => ['url' => "data:{$mimeType};base64,{$base64Data}"]],
                        ],
                    ],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('OpenAI Vision request failed: '.$response->json('error.message', $response->status()));
        }

        $data = $response->json();
        $content = (string) ($data['choices'][0]['message']['content'] ?? '');
        $promptTokens = (int) ($data['usage']['prompt_tokens'] ?? 0);
        $completionTokens = (int) ($data['usage']['completion_tokens'] ?? 0);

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
        // Conservative default per-1M pricing for gpt-4o-mini / equivalent
        return round((($promptTokens / 1_000_000) * 0.15) + (($completionTokens / 1_000_000) * 0.60), 6);
    }
}
