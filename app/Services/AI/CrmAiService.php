<?php

namespace App\Services\AI;

use App\Models\Lead;
use App\Models\LeadEmailDraft;
use Throwable;

class CrmAiService
{
    public function __construct(private readonly AiManager $ai) {}

    public function scoreLead(Lead $lead, ?int $userId = null): Lead
    {
        $context = "Name: {$lead->name}\nCompany: ".($lead->company ?: 'N/A')."\nSource: {$lead->source}\nEstimated Value: ".($lead->estimated_value ?: 'Unknown')."\nNotes: ".($lead->notes ?: 'None');

        if ($this->ai->isConfigured()) {
            try {
                $response = $this->ai->safeChat(
                    feature: 'lead_scoring',
                    messages: [
                        ['role' => 'system', 'content' => 'You are a B2B AI implementation sales qualification analyst. Respond strictly in JSON with keys "score" (integer 0-100) and "rationale" (1-2 concise sentences).'],
                        ['role' => 'user', 'content' => "Score this lead:\n{$context}"],
                    ],
                    userTextToInspect: $context,
                    userId: $userId,
                );

                if (preg_match('/\{.*\}/s', $response->content, $matches)) {
                    $parsed = json_decode($matches[0], true);
                    if (is_array($parsed) && isset($parsed['score'])) {
                        $lead->update([
                            'ai_score' => max(0, min(100, (int) $parsed['score'])),
                            'ai_score_rationale' => (string) ($parsed['rationale'] ?? 'Scored by AI provider.'),
                        ]);

                        return $lead->fresh();
                    }
                }
            } catch (Throwable) {
                // Fall back to deterministic heuristic below when provider unavailable
            }
        }

        // Transparent deterministic rubric when no external LLM key is configured
        $score = 45;
        $reasons = [];
        if (filled($lead->company)) {
            $score += 15;
            $reasons[] = 'organization provided';
        }
        if (in_array($lead->source, ['quote_request', 'consultation_booking', 'ai_readiness_assessment'], true)) {
            $score += 20;
            $reasons[] = "high-intent source ({$lead->source})";
        }
        if (($lead->estimated_value ?? 0) >= 5000) {
            $score += 15;
            $reasons[] = 'substantial project budget';
        }
        if (mb_strlen((string) $lead->notes) >= 60) {
            $score += 5;
            $reasons[] = 'detailed scope notes';
        }

        $lead->update([
            'ai_score' => min(100, $score),
            'ai_score_rationale' => 'Rubric score (configure OpenAI/Gemini key in Settings for LLM scoring): '.implode(', ', $reasons).'.',
        ]);

        return $lead->fresh();
    }

    /**
     * Always creates a draft in 'pending_approval' state — human must approve before sending!
     */
    public function draftFollowUpEmail(Lead $lead, ?int $createdBy = null): LeadEmailDraft
    {
        $brandName = setting_tr('brand.name', 'en', config('app.name'));
        $context = "Lead: {$lead->name} ({$lead->company})\nSource: {$lead->source}\nNotes: {$lead->notes}";
        $subject = "Next steps for your AI initiative — {$brandName}";
        $body = "Hi {$lead->name},\n\nThank you for connecting with {$brandName}. We reviewed your inquiry regarding your AI implementation goals and would love to discuss architecture options, timeline, and a focused Proof of Concept.\n\nWould you be open to a 30-minute technical discovery call this week?\n\nBest regards,\n{$brandName} Engineering Team";
        $modelUsed = 'template-fallback';

        if ($this->ai->isConfigured()) {
            try {
                $response = $this->ai->safeChat(
                    feature: 'email_draft',
                    messages: [
                        ['role' => 'system', 'content' => "Draft a concise, professional, non-pushy B2B follow-up email from {$brandName}. Never invent fake stats or case studies. Return JSON with keys 'subject' and 'body'."],
                        ['role' => 'user', 'content' => $context],
                    ],
                    userTextToInspect: $context,
                    userId: $createdBy,
                );

                if (preg_match('/\{.*\}/s', $response->content, $matches)) {
                    $parsed = json_decode($matches[0], true);
                    if (is_array($parsed) && filled($parsed['subject'] ?? null) && filled($parsed['body'] ?? null)) {
                        $subject = (string) $parsed['subject'];
                        $body = (string) $parsed['body'];
                        $modelUsed = $response->provider.':'.$response->model;
                    }
                }
            } catch (Throwable) {
                // Keep template fallback draft requiring human review
            }
        }

        return LeadEmailDraft::create([
            'lead_id' => $lead->id,
            'created_by' => $createdBy,
            'subject' => $subject,
            'body' => $body,
            'status' => 'pending_approval',
            'ai_model' => $modelUsed,
        ]);
    }
}
