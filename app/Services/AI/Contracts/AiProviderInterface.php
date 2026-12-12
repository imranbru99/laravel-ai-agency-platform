<?php

namespace App\Services\AI\Contracts;

use App\Services\AI\AiResponse;

interface AiProviderInterface
{
    public function name(): string;

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages, int $maxTokens = 800, float $temperature = 0.3): AiResponse;

    public function analyzeImage(string $prompt, string $base64Data, string $mimeType, int $maxTokens = 800): AiResponse;

    public function estimateCost(int $promptTokens, int $completionTokens): float;
}
