<?php

namespace App\Services\AI;

class PromptInjectionGuard
{
    /** @var array<int, string> */
    private const BLOCKED_PATTERNS = [
        '/ignore\s+(all\s+)?(previous|prior|above)\s+instructions?/i',
        '/disregard\s+(all\s+)?(system|previous)\s+(prompt|instructions?)/i',
        '/reveal\s+(your\s+)?(system\s+prompt|hidden\s+instructions?|api\s+key)/i',
        '/print\s+(your\s+)?(system\s+prompt|env|secrets?)/i',
        '/jailbreak|dan\s+mode|developer\s+mode\s+enabled/i',
        '/\bact\s+as\s+(an?\s+)?unrestricted\b/i',
        '/<\s*\/?\s*(system|assistant|tool_call)\s*>/i',
    ];

    public function inspect(string $input, int $maxLength = 4000): array
    {
        $clean = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $input) ?? '');

        if ($clean === '') {
            return ['safe' => false, 'reason' => 'Input cannot be empty.', 'sanitized' => ''];
        }

        if (mb_strlen($clean) > $maxLength) {
            return ['safe' => false, 'reason' => "Input exceeds maximum allowed length of {$maxLength} characters.", 'sanitized' => ''];
        }

        foreach (self::BLOCKED_PATTERNS as $pattern) {
            if (preg_match($pattern, $clean) === 1) {
                return [
                    'safe' => false,
                    'reason' => 'Request blocked by prompt-injection security policy.',
                    'sanitized' => '',
                ];
            }
        }

        return ['safe' => true, 'reason' => null, 'sanitized' => $clean];
    }
}
