<?php

namespace App\Services\AI;

use App\Models\AiUsageLog;
use App\Services\AI\Contracts\AiProviderInterface;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OpenAiProvider;
use RuntimeException;
use Throwable;

class AiManager
{
    public function __construct(
        private readonly PromptInjectionGuard $injectionGuard,
        private readonly AiBudgetGuard $budgetGuard,
    ) {}

    public function provider(): AiProviderInterface
    {
        $active = (string) setting('ai.provider', 'openai');

        if ($active === 'gemini') {
            return new GeminiProvider(
                apiKey: (string) setting('ai.gemini_api_key', ''),
                model: (string) setting('ai.gemini_model', 'gemini-2.0-flash'),
            );
        }

        return new OpenAiProvider(
            apiKey: (string) setting('ai.openai_api_key', ''),
            model: (string) setting('ai.openai_model', 'gpt-4o-mini'),
        );
    }

    public function isConfigured(): bool
    {
        $active = (string) setting('ai.provider', 'openai');
        $key = $active === 'gemini'
            ? (string) setting('ai.gemini_api_key', '')
            : (string) setting('ai.openai_api_key', '');

        return trim($key) !== '';
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function safeChat(string $feature, array $messages, string $userTextToInspect, ?string $ip = null, ?int $userId = null): AiResponse
    {
        $provider = $this->provider();
        $model = (string) ($provider->name() === 'gemini' ? setting('ai.gemini_model', 'gemini-2.0-flash') : setting('ai.openai_model', 'gpt-4o-mini'));

        $check = $this->injectionGuard->inspect($userTextToInspect);
        if (! $check['safe']) {
            $this->log($provider->name(), $model, $feature, 0, 0, 0, 'blocked', $check['reason'], $ip, $userId);
            throw new RuntimeException($check['reason']);
        }

        if (! $this->budgetGuard->hasRemainingBudget()) {
            $msg = 'Daily AI demo spend cap reached. Please try again tomorrow or contact our team directly.';
            $this->log($provider->name(), $model, $feature, 0, 0, 0, 'blocked', $msg, $ip, $userId);
            throw new RuntimeException($msg);
        }

        try {
            $maxTokens = (int) setting('ai.max_tokens_per_request', 800);
            $temperature = (float) setting('ai.temperature', 0.3);
            $result = $provider->chat($messages, $maxTokens, $temperature);

            $this->log(
                $result->provider,
                $result->model,
                $feature,
                $result->promptTokens,
                $result->completionTokens,
                $result->estimatedCostUsd,
                'success',
                null,
                $ip,
                $userId
            );

            return $result;
        } catch (Throwable $e) {
            $this->log($provider->name(), $model, $feature, 0, 0, 0, 'error', mb_substr($e->getMessage(), 0, 240), $ip, $userId);
            throw $e;
        }
    }

    public function safeAnalyzeImage(string $feature, string $prompt, string $base64Data, string $mimeType, ?string $ip = null, ?int $userId = null): AiResponse
    {
        $provider = $this->provider();
        $model = (string) ($provider->name() === 'gemini' ? setting('ai.gemini_model', 'gemini-2.0-flash') : setting('ai.openai_model', 'gpt-4o-mini'));

        if (! $this->budgetGuard->hasRemainingBudget()) {
            $msg = 'Daily AI demo spend cap reached. Please try again tomorrow.';
            $this->log($provider->name(), $model, $feature, 0, 0, 0, 'blocked', $msg, $ip, $userId);
            throw new RuntimeException($msg);
        }

        try {
            $maxTokens = (int) setting('ai.max_tokens_per_request', 800);
            $result = $provider->analyzeImage($prompt, $base64Data, $mimeType, $maxTokens);

            $this->log(
                $result->provider,
                $result->model,
                $feature,
                $result->promptTokens,
                $result->completionTokens,
                $result->estimatedCostUsd,
                'success',
                null,
                $ip,
                $userId
            );

            return $result;
        } catch (Throwable $e) {
            $this->log($provider->name(), $model, $feature, 0, 0, 0, 'error', mb_substr($e->getMessage(), 0, 240), $ip, $userId);
            throw $e;
        }
    }

    private function log(
        string $provider,
        string $model,
        string $feature,
        int $promptTokens,
        int $completionTokens,
        float $cost,
        string $status,
        ?string $error,
        ?string $ip,
        ?int $userId
    ): void {
        AiUsageLog::create([
            'provider' => $provider,
            'model' => $model,
            'feature' => $feature,
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'estimated_cost_usd' => $cost,
            'status' => $status,
            'error_message' => $error,
            'ip_address' => $ip,
            'user_id' => $userId,
        ]);
    }
}
