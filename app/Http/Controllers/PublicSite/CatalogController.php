<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Industry;
use App\Models\PricingPlan;
use App\Models\Service;
use App\Models\Solution;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function solutions(): View
    {
        return view('public.solutions.index', [
            'solutions' => Solution::published()->get(),
        ]);
    }

    public function caseStudies(Request $request): View
    {
        $industrySlug = $request->string('industry')->toString();
        $serviceSlug = $request->string('service')->toString();

        $caseStudies = CaseStudy::published()
            ->with(['industry', 'service'])
            ->when($industrySlug !== '', fn ($q) => $q->whereHas('industry', fn ($iq) => $iq->where('slug', $industrySlug)))
            ->when($serviceSlug !== '', fn ($q) => $q->whereHas('service', fn ($sq) => $sq->where('slug', $serviceSlug)))
            ->paginate(9)
            ->withQueryString();

        return view('public.case-studies.index', [
            'caseStudies' => $caseStudies,
            'industries' => Industry::published()->get(),
            'services' => Service::published()->get(),
            'industrySlug' => $industrySlug,
            'serviceSlug' => $serviceSlug,
        ]);
    }

    public function showCaseStudy(string $slug): View
    {
        $caseStudy = CaseStudy::published()->with(['industry', 'service'])->where('slug', $slug)->firstOrFail();

        return view('public.case-studies.show', ['caseStudy' => $caseStudy]);
    }

    public function pricing(): View
    {
        return view('public.pricing.index', [
            'plans' => PricingPlan::published()->get(),
        ]);
    }
}
