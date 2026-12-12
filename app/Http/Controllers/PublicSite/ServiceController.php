<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = $request->string('category')->toString();
        $search = trim($request->string('q')->toString());

        $categories = ServiceCategory::published()
            ->with(['services' => function ($query) use ($search) {
                $query->published();
                if ($search !== '') {
                    $query->where(function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('short_description', 'like', "%{$search}%");
                    });
                }
            }])
            ->when($selectedCategory !== '', fn ($q) => $q->where('slug', $selectedCategory))
            ->get();

        $allCategories = ServiceCategory::published()->get();

        return view('public.services.index', [
            'categories' => $categories,
            'allCategories' => $allCategories,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::published()
            ->with(['category', 'caseStudies' => fn ($q) => $q->published()->with('industry')])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedServices = Service::published()
            ->where('service_category_id', $service->service_category_id)
            ->where('id', '!=', $service->id)
            ->take(4)
            ->get();

        return view('public.services.show', [
            'service' => $service,
            'relatedServices' => $relatedServices,
        ]);
    }

    public function inquire(Request $request, string $slug): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('status', 'Thank you for your inquiry.');
        }

        $service = Service::published()->where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_id' => $service->id,
            'source' => 'service_inquiry',
            'stage' => 'new',
            'estimated_value' => $service->starting_price,
            'notes' => $validated['message'],
        ]);

        return back()->with('status', 'Your inquiry for '.$service->tr('name').' has been received. Our engineering consultants will follow up shortly.');
    }
}
