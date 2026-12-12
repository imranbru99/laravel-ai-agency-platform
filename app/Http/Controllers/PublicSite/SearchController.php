<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());

        $results = [
            'services' => collect(),
            'industries' => collect(),
            'case_studies' => collect(),
            'blog_posts' => collect(),
            'faqs' => collect(),
        ];

        if ($q !== '' && mb_strlen($q) >= 2) {
            if (module_enabled('services')) {
                $results['services'] = Service::published()
                    ->where(fn ($b) => $b->where('name', 'like', "%{$q}%")->orWhere('short_description', 'like', "%{$q}%"))
                    ->take(12)->get();
            }

            if (module_enabled('industries')) {
                $results['industries'] = Industry::published()
                    ->where(fn ($b) => $b->where('name', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%"))
                    ->take(8)->get();
            }

            if (module_enabled('case_studies')) {
                $results['case_studies'] = CaseStudy::published()
                    ->where(fn ($b) => $b->where('title', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%"))
                    ->take(8)->get();
            }

            if (module_enabled('blog')) {
                $results['blog_posts'] = BlogPost::published()
                    ->where(fn ($b) => $b->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%"))
                    ->take(8)->get();
            }

            $results['faqs'] = Faq::published()
                ->where(fn ($b) => $b->where('question', 'like', "%{$q}%")->orWhere('answer', 'like', "%{$q}%"))
                ->take(8)->get();
        }

        return view('public.search', [
            'q' => $q,
            'results' => $results,
        ]);
    }
}
