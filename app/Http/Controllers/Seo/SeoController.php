<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Industry;
use App\Models\JobPosting;
use App\Models\Page;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('about'), 'priority' => '0.7'],
            ['loc' => route('faq.index'), 'priority' => '0.6'],
            ['loc' => route('contact.index'), 'priority' => '0.7'],
        ];

        foreach (['privacy-policy', 'terms-of-service', 'refund-policy', 'cookie-policy', 'responsible-ai-policy'] as $legalSlug) {
            $urls[] = ['loc' => route('legal.show', $legalSlug), 'priority' => '0.3'];
        }

        if (module_enabled('services')) {
            $urls[] = ['loc' => route('services.index'), 'priority' => '0.9'];
            foreach (Service::published()->get(['slug', 'updated_at']) as $svc) {
                $urls[] = ['loc' => route('services.show', $svc->slug), 'lastmod' => $svc->updated_at->toAtomString(), 'priority' => '0.8'];
            }
        }

        if (module_enabled('industries')) {
            $urls[] = ['loc' => route('industries.index'), 'priority' => '0.8'];
            foreach (Industry::published()->get(['slug', 'updated_at']) as $ind) {
                $urls[] = ['loc' => route('industries.show', $ind->slug), 'lastmod' => $ind->updated_at->toAtomString(), 'priority' => '0.7'];
            }
        }

        if (module_enabled('solutions')) {
            $urls[] = ['loc' => route('solutions.index'), 'priority' => '0.7'];
        }

        if (module_enabled('case_studies')) {
            $urls[] = ['loc' => route('case-studies.index'), 'priority' => '0.7'];
            foreach (CaseStudy::published()->get(['slug', 'updated_at']) as $cs) {
                $urls[] = ['loc' => route('case-studies.show', $cs->slug), 'lastmod' => $cs->updated_at->toAtomString(), 'priority' => '0.7'];
            }
        }

        if (module_enabled('pricing')) {
            $urls[] = ['loc' => route('pricing.index'), 'priority' => '0.7'];
        }

        if (module_enabled('assessment')) {
            $urls[] = ['loc' => route('assessment.index'), 'priority' => '0.8'];
        }

        if (module_enabled('calculators')) {
            $urls[] = ['loc' => route('calculators.index'), 'priority' => '0.8'];
        }

        if (module_enabled('ai_demos')) {
            $urls[] = ['loc' => route('demos.index'), 'priority' => '0.8'];
        }

        if (module_enabled('bookings')) {
            $urls[] = ['loc' => route('bookings.index'), 'priority' => '0.8'];
        }

        if (module_enabled('quotes')) {
            $urls[] = ['loc' => route('quotes.index'), 'priority' => '0.8'];
        }

        if (module_enabled('blog')) {
            $urls[] = ['loc' => route('blog.index'), 'priority' => '0.7'];
            foreach (BlogPost::published()->get(['slug', 'updated_at']) as $post) {
                $urls[] = ['loc' => route('blog.show', $post->slug), 'lastmod' => $post->updated_at->toAtomString(), 'priority' => '0.6'];
            }
        }

        if (module_enabled('careers')) {
            $urls[] = ['loc' => route('team.index'), 'priority' => '0.5'];
            $urls[] = ['loc' => route('careers.index'), 'priority' => '0.6'];
            foreach (JobPosting::published()->get(['slug', 'updated_at']) as $job) {
                $urls[] = ['loc' => route('careers.show', $job->slug), 'lastmod' => $job->updated_at->toAtomString(), 'priority' => '0.6'];
            }
        }

        if (module_enabled('cms')) {
            foreach (Page::published()->where('template', 'default')->where('slug', '!=', 'about')->get(['slug', 'updated_at']) as $p) {
                $urls[] = ['loc' => route('pages.show', $p->slug), 'lastmod' => $p->updated_at->toAtomString(), 'priority' => '0.5'];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($item['loc'])."</loc>\n";
            if (! empty($item['lastmod'])) {
                $xml .= '    <lastmod>'.e($item['lastmod'])."</lastmod>\n";
            }
            $xml .= '    <priority>'.e($item['priority'])."</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $default = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /portal\nSitemap: ".url('/sitemap.xml')."\n";
        $content = (string) setting('seo.robots_txt', $default);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llms(): Response
    {
        $brand = setting_tr('brand.name', 'en', config('app.name'));
        $intro = (string) setting('seo.llms_txt_intro', setting_tr('brand.tagline', 'en'));

        $lines = [
            "# {$brand}",
            '',
            "> {$intro}",
            '',
            '## Key Pages',
            '- Home: '.route('home'),
            '- About: '.route('about'),
            '- Contact: '.route('contact.index'),
            '- Responsible AI Policy: '.route('legal.show', 'responsible-ai-policy'),
        ];

        if (module_enabled('assessment')) {
            $lines[] = '- AI Readiness Assessment: '.route('assessment.index');
        }
        if (module_enabled('calculators')) {
            $lines[] = '- ROI & Cost Estimator: '.route('calculators.index');
        }
        if (module_enabled('ai_demos')) {
            $lines[] = '- Live AI Demos: '.route('demos.index');
        }
        if (module_enabled('bookings')) {
            $lines[] = '- Book Consultation: '.route('bookings.index');
        }
        if (module_enabled('quotes')) {
            $lines[] = '- Request a Quote: '.route('quotes.index');
        }

        if (module_enabled('services')) {
            $lines[] = '';
            $lines[] = '## AI Implementation Services';
            foreach (ServiceCategory::published()->with(['services' => fn ($q) => $q->published()])->get() as $cat) {
                $lines[] = "### {$cat->tr('name', 'en')}";
                foreach ($cat->services as $svc) {
                    $lines[] = "- [{$svc->tr('name', 'en')}]( ".route('services.show', $svc->slug).' ): '.$svc->tr('short_description', 'en');
                }
            }
        }

        if (module_enabled('industries')) {
            $lines[] = '';
            $lines[] = '## Industries';
            foreach (Industry::published()->get() as $ind) {
                $lines[] = "- [{$ind->tr('name', 'en')}]( ".route('industries.show', $ind->slug).' ): '.$ind->tr('summary', 'en');
            }
        }

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
