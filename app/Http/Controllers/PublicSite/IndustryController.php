<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\Service;
use Illuminate\View\View;

class IndustryController extends Controller
{
    public function index(): View
    {
        return view('public.industries.index', [
            'industries' => Industry::published()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $industry = Industry::published()
            ->with(['caseStudies' => fn ($q) => $q->published()])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.industries.show', [
            'industry' => $industry,
            'featuredServices' => module_enabled('services') ? Service::published()->where('is_featured', true)->take(4)->get() : collect(),
        ]);
    }
}
