<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\NewsletterSubscriber;
use App\Models\ResourceItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->string('category')->toString();

        $posts = BlogPost::published()
            ->with(['category', 'author'])
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $categorySlug)))
            ->paginate(9)
            ->withQueryString();

        return view('public.blog.index', [
            'posts' => $posts,
            'categories' => BlogCategory::query()->withCount(['posts' => fn ($q) => $q->published()])->get(),
            'resources' => ResourceItem::published()->get(),
            'categorySlug' => $categorySlug,
        ]);
    }

    public function show(string $slug): View
    {
        $post = BlogPost::published()->with(['category', 'author'])->where('slug', $slug)->firstOrFail();

        return view('public.blog.show', ['post' => $post]);
    }

    public function downloadResource(Request $request, string $slug): StreamedResponse|RedirectResponse
    {
        $resource = ResourceItem::published()->where('slug', $slug)->firstOrFail();

        if ($resource->requires_email) {
            $data = $request->validate([
                'email' => ['required', 'email', 'max:190'],
                'name' => ['nullable', 'string', 'max:120'],
            ]);

            Lead::create([
                'name' => $data['name'] ?: 'Resource Download Lead',
                'email' => $data['email'],
                'source' => 'resource_download',
                'stage' => 'new',
                'notes' => 'Downloaded resource: '.$resource->tr('title', 'en'),
            ]);
        }

        $resource->increment('download_count');

        if ($resource->file_path && Storage::disk($resource->disk)->exists($resource->file_path)) {
            return Storage::disk($resource->disk)->download($resource->file_path);
        }

        return back()->with('status', 'Thank you! Download link registered. (Attach a PDF file to this resource in Admin > Resources to serve binary downloads.)');
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('status', 'Subscribed.');
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => strtolower($validated['email'])],
            [
                'name' => $validated['name'] ?? null,
                'locale' => app()->getLocale(),
                'status' => 'subscribed',
                'unsubscribe_token' => Str::random(40),
                'subscribed_at' => now(),
            ]
        );

        return back()->with('status', 'You are subscribed to our AI Engineering Briefings.');
    }

    public function unsubscribeNewsletter(string $token): View
    {
        $sub = NewsletterSubscriber::query()->where('unsubscribe_token', $token)->first();
        if ($sub) {
            $sub->update(['status' => 'unsubscribed']);
        }

        return view('public.newsletter-unsubscribed', ['found' => (bool) $sub]);
    }
}
