<?php

namespace App\Livewire;

use App\Models\Lead;
use App\Models\RoiCalculation;
use Illuminate\View\View;
use Livewire\Component;

class RoiCostCalculator extends Component
{
    public string $activeTab = 'roi';

    // ROI inputs
    public int $teamSize = 8;

    public float $hoursSavedPerPersonPerWeek = 6;

    public float $hourlyRate = 25;

    public float $implementationBudget = 12000;

    public float $monthlyAiOpsCost = 350;

    // Project Cost Estimator inputs
    public string $solutionType = 'rag_assistant';

    public string $complexity = 'standard';

    public string $deployment = 'cloud_api';

    public bool $banglaNlp = true;

    public int $integrations = 2;

    public bool $enterpriseCompliance = false;

    // Lead capture
    public string $leadEmail = '';

    public string $leadCompany = '';

    public bool $saved = false;

    public function getRoiMetricsProperty(): array
    {
        $monthlyGrossSavings = $this->teamSize * $this->hoursSavedPerPersonPerWeek * 4.33 * $this->hourlyRate;
        $monthlyNetSavings = max(0, $monthlyGrossSavings - $this->monthlyAiOpsCost);
        $annualNetSavings = $monthlyNetSavings * 12;
        $yearOneNetBenefit = $annualNetSavings - $this->implementationBudget;
        $roiPercent = $this->implementationBudget > 0
            ? round(($yearOneNetBenefit / $this->implementationBudget) * 100, 1)
            : 0;
        $paybackMonths = $monthlyNetSavings > 0
            ? round($this->implementationBudget / $monthlyNetSavings, 1)
            : 0;

        return [
            'monthly_gross' => round($monthlyGrossSavings, 2),
            'monthly_net' => round($monthlyNetSavings, 2),
            'annual_net' => round($annualNetSavings, 2),
            'year_one_net_benefit' => round($yearOneNetBenefit, 2),
            'roi_percent' => $roiPercent,
            'payback_months' => $paybackMonths,
        ];
    }

    public function getCostEstimateProperty(): array
    {
        $base = match ($this->solutionType) {
            'chatbot' => 2800,
            'rag_assistant' => 4500,
            'ocr_pipeline' => 4200,
            'ai_agent' => 6500,
            'vision_qa' => 8500,
            'ai_saas' => 14000,
            default => 4000,
        };

        $complexityMultiplier = match ($this->complexity) {
            'poc' => 0.65,
            'enterprise' => 1.75,
            default => 1.0,
        };

        $deploymentAdd = match ($this->deployment) {
            'private_vpc' => 2000,
            'on_premise' => 4500,
            default => 0,
        };

        $nlpAdd = $this->banglaNlp ? 1200 : 0;
        $integrationsAdd = max(0, $this->integrations) * 900;
        $complianceAdd = $this->enterpriseCompliance ? 2500 : 0;

        $mid = ($base * $complexityMultiplier) + $deploymentAdd + $nlpAdd + $integrationsAdd + $complianceAdd;
        $low = (int) round($mid * 0.85 / 100) * 100;
        $high = (int) round($mid * 1.2 / 100) * 100;
        $weeks = (int) max(2, round($mid / 1800));

        return [
            'low' => $low,
            'high' => $high,
            'mid' => (int) round($mid),
            'weeks_low' => $weeks,
            'weeks_high' => $weeks + 2,
        ];
    }

    public function saveEstimate(): void
    {
        $this->validate([
            'leadEmail' => ['required', 'email', 'max:190'],
            'leadCompany' => ['nullable', 'string', 'max:150'],
        ]);

        $isRoi = $this->activeTab === 'roi';
        $inputs = $isRoi
            ? [
                'team_size' => $this->teamSize,
                'hours_saved_per_week' => $this->hoursSavedPerPersonPerWeek,
                'hourly_rate' => $this->hourlyRate,
                'implementation_budget' => $this->implementationBudget,
                'monthly_ops_cost' => $this->monthlyAiOpsCost,
            ]
            : [
                'solution_type' => $this->solutionType,
                'complexity' => $this->complexity,
                'deployment' => $this->deployment,
                'bangla_nlp' => $this->banglaNlp,
                'integrations' => $this->integrations,
                'enterprise_compliance' => $this->enterpriseCompliance,
            ];

        $results = $isRoi ? $this->roiMetrics : $this->costEstimate;

        $lead = Lead::create([
            'name' => $this->leadCompany ?: 'Calculator Inquiry',
            'email' => $this->leadEmail,
            'company' => $this->leadCompany ?: null,
            'source' => $isRoi ? 'roi_calculator' : 'cost_estimator',
            'stage' => 'new',
            'estimated_value' => $isRoi ? $this->implementationBudget : $this->costEstimate['mid'],
            'notes' => strtoupper($this->activeTab).' Estimate: '.json_encode($results),
        ]);

        RoiCalculation::create([
            'lead_id' => $lead->id,
            'calculator_type' => $isRoi ? 'roi' : 'cost_estimator',
            'email' => $this->leadEmail,
            'company' => $this->leadCompany ?: null,
            'inputs' => $inputs,
            'results' => $results,
        ]);

        $this->saved = true;
    }

    public function render(): View
    {
        return view('livewire.roi-cost-calculator');
    }
}
