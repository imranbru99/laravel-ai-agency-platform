<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\ReadinessAssessment;
use App\Services\Pdf\PdfRenderer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    /** @return array<int, array<string, mixed>> */
    public static function questions(): array
    {
        return [
            ['id' => 'q1', 'pillar' => 'Strategy', 'question' => 'Does your leadership have clearly defined business KPIs for AI initiatives?', 'options' => [1 => 'No formal goals yet', 2 => 'Exploratory discussions only', 3 => 'Defined KPIs for 1–2 pilot areas', 4 => 'Executive-sponsored roadmap with ROI targets']],
            ['id' => 'q2', 'pillar' => 'Strategy', 'question' => 'How is budget allocated for AI proof-of-concepts and production builds?', 'options' => [1 => 'No budget identified', 2 => 'Ad-hoc discretionary funds', 3 => 'Dedicated pilot budget', 4 => 'Multi-quarter implementation & ops budget']],
            ['id' => 'q3', 'pillar' => 'Data', 'question' => 'Where does your core operational data currently live?', 'options' => [1 => 'Mostly paper / scattered spreadsheets', 2 => 'Siloed tools without APIs', 3 => 'Central ERP/CRM/DB with partial APIs', 4 => 'Clean warehouse / structured APIs with ownership']],
            ['id' => 'q4', 'pillar' => 'Data', 'question' => 'How consistent and labeled are your documents, tickets, or historical records?', 'options' => [1 => 'Unstructured & inconsistent', 2 => 'Digitized but noisy / uncategorized', 3 => 'Mostly structured with periodic cleanup', 4 => 'Governed schemas & quality checks']],
            ['id' => 'q5', 'pillar' => 'Security', 'question' => 'What is your current approach to AI data privacy and access control?', 'options' => [1 => 'No AI usage policy yet', 2 => 'Informal guidelines', 3 => 'Defined PII & vendor approval rules', 4 => 'Strict RBAC, encryption, audit trails & red-teaming']],
            ['id' => 'q6', 'pillar' => 'Security', 'question' => 'Do you require human-in-the-loop review for external or financial AI outputs?', 'options' => [1 => 'Not considered yet', 2 => 'Manual ad-hoc spot checks', 3 => 'Human approval on high-risk flows', 4 => 'Formal approval gates & automated guardrails']],
            ['id' => 'q7', 'pillar' => 'Operations', 'question' => 'How mature is your deployment and monitoring infrastructure?', 'options' => [1 => 'Manual server deploys, no CI/CD', 2 => 'Basic cloud hosting', 3 => 'CI/CD with logging and backups', 4 => 'Automated CI/CD, observability, queues & SLA monitoring']],
            ['id' => 'q8', 'pillar' => 'Operations', 'question' => 'What internal technical capacity exists to maintain AI systems?', 'options' => [1 => 'No internal IT/dev staff', 2 => 'General IT support only', 3 => 'Software engineers ready for upskilling', 4 => 'Dedicated engineers + ML/data specialists']],
        ];
    }

    public function index(): View
    {
        return view('public.assessment.index', [
            'questions' => self::questions(),
        ]);
    }

    public function submit(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return redirect()->route('assessment.index');
        }

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'company' => ['nullable', 'string', 'max:150'],
        ];

        foreach (self::questions() as $q) {
            $rules["answers.{$q['id']}"] = ['required', 'integer', 'between:1,4'];
        }

        $validated = $request->validate($rules);

        $pillarTotals = [];
        $pillarMax = [];
        foreach (self::questions() as $q) {
            $score = (int) $validated['answers'][$q['id']];
            $pillarTotals[$q['pillar']] = ($pillarTotals[$q['pillar']] ?? 0) + $score;
            $pillarMax[$q['pillar']] = ($pillarMax[$q['pillar']] ?? 0) + 4;
        }

        $categoryScores = [];
        foreach ($pillarTotals as $pillar => $sum) {
            $categoryScores[$pillar] = (int) round(($sum / $pillarMax[$pillar]) * 100);
        }

        $totalScore = (int) round(array_sum($categoryScores) / count($categoryScores));
        $maturity = match (true) {
            $totalScore >= 80 => 'Production-Ready',
            $totalScore >= 60 => 'Scaling',
            $totalScore >= 40 => 'Emerging',
            default => 'Explorer',
        };

        $recommendations = $this->buildRecommendations($categoryScores);

        $lead = Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'source' => 'ai_readiness_assessment',
            'stage' => 'new',
            'notes' => "AI Readiness Score: {$totalScore}/100 ({$maturity}). Category scores: ".json_encode($categoryScores),
        ]);

        $assessment = ReadinessAssessment::create([
            'lead_id' => $lead->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'answers' => $validated['answers'],
            'category_scores' => $categoryScores,
            'total_score' => $totalScore,
            'maturity_level' => $maturity,
            'recommendations' => $recommendations,
            'report_token' => Str::random(40),
        ]);

        return redirect()->route('assessment.result', $assessment->report_token);
    }

    public function result(string $token): View
    {
        $assessment = ReadinessAssessment::where('report_token', $token)->firstOrFail();

        return view('public.assessment.result', ['assessment' => $assessment]);
    }

    public function downloadPdf(string $token, PdfRenderer $pdf): Response
    {
        $assessment = ReadinessAssessment::where('report_token', $token)->firstOrFail();

        return $pdf->download(
            'pdf.readiness-report',
            ['assessment' => $assessment],
            'ai-readiness-report-'.Str::slug($assessment->company ?: $assessment->name).'.pdf'
        );
    }

    /** @param array<string, int> $scores */
    private function buildRecommendations(array $scores): array
    {
        $recs = [];
        if (($scores['Strategy'] ?? 0) < 65) {
            $recs[] = 'Start with a 2-week AI Readiness Audit & ROI Roadmap to align leadership on one measurable 30-day PoC.';
        }
        if (($scores['Data'] ?? 0) < 65) {
            $recs[] = 'Consolidate document sources and build a structured data/RAG ingestion pipeline before scaling custom models.';
        }
        if (($scores['Security'] ?? 0) < 65) {
            $recs[] = 'Establish a Responsible AI & PII redaction policy with human-in-the-loop approval gates and spend limits.';
        }
        if (($scores['Operations'] ?? 0) < 65) {
            $recs[] = 'Implement CI/CD, evaluation benchmarks, and token/latency observability to prevent silent production regressions.';
        }

        if ($recs === []) {
            $recs[] = 'Your organization shows strong foundational readiness — prioritize high-ROI production deployments, agentic automation, and MLOps cost optimization.';
        }

        return $recs;
    }
}
