<?php

namespace App\Services\AI;

readonly class AiResponse
{
    public function __construct(
        public string $content,
        public string $provider,
        public string $model,
        public int $promptTokens = 0,
        public int $completionTokens = 0,
        public float $estimatedCostUsd = 0.0,
    ) {}
}
