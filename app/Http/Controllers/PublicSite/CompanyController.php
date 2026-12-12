<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Lead;
use App\Models\Page;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function about(): View
    {
        $page = Page::published()->with('sections')->where('slug', 'about')->first();

        return view('public.about', [
            'page' => $page,
            'team' => module_enabled('careers') ? TeamMember::published()->take(6)->get() : collect(),
        ]);
    }

    public function team(): View
    {
        return view('public.team', [
            'team' => TeamMember::published()->get(),
        ]);
    }

    public function careers(): View
    {
        return view('public.careers.index', [
            'jobs' => JobPosting::published()->latest()->get(),
        ]);
    }

    public function showCareer(string $slug): View
    {
        $job = JobPosting::published()->where('slug', $slug)->firstOrFail();

        return view('public.careers.show', ['job' => $job]);
    }

    public function applyCareer(Request $request, string $slug): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('status', 'Application received.');
        }

        $job = JobPosting::published()->where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'cover_letter' => ['required', 'string', 'min:20', 'max:5000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $path = $request->file('cv')->store('careers/cvs', 'private');

        JobApplication::create([
            'job_posting_id' => $job->id,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'cover_letter' => $validated['cover_letter'],
            'cv_path' => $path,
            'status' => 'new',
        ]);

        return back()->with('status', 'Your application has been submitted. Our hiring team will review it shortly.');
    }

    public function faq(): View
    {
        return view('public.faq', [
            'faqs' => Faq::published()->get()->groupBy('category'),
        ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('status', 'Message received.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'source' => 'contact_form',
            'stage' => 'new',
            'notes' => "[{$validated['subject']}]\n".$validated['message'],
        ]);

        return back()->with('status', 'Thank you for reaching out. Your inquiry has been logged and our team will respond shortly.');
    }

    public function legal(string $slug): View
    {
        $allowed = ['privacy-policy', 'terms-of-service', 'refund-policy', 'cookie-policy', 'responsible-ai-policy'];
        abort_unless(in_array($slug, $allowed, true), 404);

        $page = Page::published()->where('slug', $slug)->firstOrFail();

        return view('public.legal', ['page' => $page]);
    }

    public function page(string $slug): View
    {
        $page = Page::published()->with('sections')->where('slug', $slug)->firstOrFail();

        return view('public.page', ['page' => $page]);
    }
}
