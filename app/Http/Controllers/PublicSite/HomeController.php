<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Slider;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'sliders' => Slider::query()->where('is_active', true)->where('is_sample', false)->orderBy('sort_order')->get(),
            'categories' => module_enabled('services')
                ? ServiceCategory::published()->withCount(['services' => fn ($q) => $q->published()])->get()
                : collect(),
            'featuredServices' => module_enabled('services')
                ? Service::published()->with('category')->where('is_featured', true)->take(6)->get()
                : collect(),
            'industries' => module_enabled('industries')
                ? Industry::published()->get()
                : collect(),
            'caseStudies' => module_enabled('case_studies')
                ? CaseStudy::published()->with(['industry', 'service'])->take(3)->get()
                : collect(),
            'testimonials' => Testimonial::published()->take(3)->get(),
            'faqs' => Faq::published()->whereNull('service_id')->take(6)->get(),
        ]);
    }
}
