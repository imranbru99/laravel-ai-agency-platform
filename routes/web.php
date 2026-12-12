<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Payments\PaymentCallbackController;
use App\Http\Controllers\Portal\ClientPortalController;
use App\Http\Controllers\PublicSite\AssessmentController;
use App\Http\Controllers\PublicSite\BlogController;
use App\Http\Controllers\PublicSite\BookingController;
use App\Http\Controllers\PublicSite\CatalogController;
use App\Http\Controllers\PublicSite\CompanyController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\IndustryController;
use App\Http\Controllers\PublicSite\LiveAiDemoController;
use App\Http\Controllers\PublicSite\QuoteController;
use App\Http\Controllers\PublicSite\SearchController;
use App\Http\Controllers\PublicSite\ServiceController;
use App\Http\Controllers\Seo\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:public-forms')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:public-forms')->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public Home & Core Company Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [CompanyController::class, 'about'])->name('about');
Route::get('/faq', [CompanyController::class, 'faq'])->name('faq.index');
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact.index');
Route::post('/contact', [CompanyController::class, 'submitContact'])->middleware('throttle:public-forms')->name('contact.submit');
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/legal/{slug}', [CompanyController::class, 'legal'])->name('legal.show');
Route::get('/pages/{slug}', [CompanyController::class, 'page'])->middleware('module:cms')->name('pages.show');

// Services (11 categories, 48 services)
Route::middleware('module:services')->group(function () {
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
    Route::post('/services/{slug}/inquire', [ServiceController::class, 'inquire'])->middleware('throttle:public-forms')->name('services.inquire');
});

// Industries (10 verticals)
Route::middleware('module:industries')->group(function () {
    Route::get('/industries', [IndustryController::class, 'index'])->name('industries.index');
    Route::get('/industries/{slug}', [IndustryController::class, 'show'])->name('industries.show');
});

// Solutions, Case Studies, Pricing
Route::get('/solutions', [CatalogController::class, 'solutions'])->middleware('module:solutions')->name('solutions.index');

Route::middleware('module:case_studies')->group(function () {
    Route::get('/case-studies', [CatalogController::class, 'caseStudies'])->name('case-studies.index');
    Route::get('/case-studies/{slug}', [CatalogController::class, 'showCaseStudy'])->name('case-studies.show');
});

Route::get('/pricing', [CatalogController::class, 'pricing'])->middleware('module:pricing')->name('pricing.index');

// Blog, Resources & Newsletter
Route::middleware('module:blog')->group(function () {
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
    Route::post('/resources/{slug}/download', [BlogController::class, 'downloadResource'])->middleware('throttle:public-forms')->name('resources.download');
    Route::post('/newsletter/subscribe', [BlogController::class, 'subscribeNewsletter'])->middleware('throttle:public-forms')->name('newsletter.subscribe');
    Route::get('/newsletter/unsubscribe/{token}', [BlogController::class, 'unsubscribeNewsletter'])->name('newsletter.unsubscribe');
});

// Team & Careers
Route::middleware('module:careers')->group(function () {
    Route::get('/team', [CompanyController::class, 'team'])->name('team.index');
    Route::get('/careers', [CompanyController::class, 'careers'])->name('careers.index');
    Route::get('/careers/{slug}', [CompanyController::class, 'showCareer'])->name('careers.show');
    Route::post('/careers/{slug}/apply', [CompanyController::class, 'applyCareer'])->middleware('throttle:public-forms')->name('careers.apply');
});

// AI Readiness Assessment (Quiz + Score + PDF Report + Lead Capture)
Route::middleware('module:assessment')->group(function () {
    Route::get('/assessment', [AssessmentController::class, 'index'])->name('assessment.index');
    Route::post('/assessment', [AssessmentController::class, 'submit'])->middleware('throttle:public-forms')->name('assessment.submit');
    Route::get('/assessment/result/{token}', [AssessmentController::class, 'result'])->name('assessment.result');
    Route::get('/assessment/report/{token}/pdf', [AssessmentController::class, 'downloadPdf'])->name('assessment.pdf');
});

// ROI Calculator & Project Cost Estimator
Route::view('/calculators', 'public.calculators.index')->middleware('module:calculators')->name('calculators.index');

// Consultation Bookings
Route::middleware('module:bookings')->group(function () {
    Route::get('/book-consultation', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/book-consultation', [BookingController::class, 'store'])->middleware('throttle:public-forms')->name('bookings.store');
    Route::get('/book-consultation/confirmed/{token}', [BookingController::class, 'confirmed'])->name('bookings.confirmed');
});

// Multi-step Request a Quote
Route::middleware('module:quotes')->group(function () {
    Route::get('/request-quote', [QuoteController::class, 'index'])->name('quotes.index');
    Route::post('/request-quote', [QuoteController::class, 'store'])->middleware('throttle:public-forms')->name('quotes.store');
    Route::get('/request-quote/submitted/{referenceCode}', [QuoteController::class, 'submitted'])->name('quotes.submitted');
});

// Live AI Demos (RAG Chatbot, OCR, Text Summarizer — rate limited + spend capped)
Route::middleware('module:ai_demos')->group(function () {
    Route::get('/ai-demos', [LiveAiDemoController::class, 'index'])->name('demos.index');
    Route::post('/ai-demos/chat', [LiveAiDemoController::class, 'chat'])->middleware('throttle:ai-demos')->name('demos.chat');
    Route::post('/ai-demos/summarize', [LiveAiDemoController::class, 'summarize'])->middleware('throttle:ai-demos')->name('demos.summarize');
    Route::post('/ai-demos/ocr', [LiveAiDemoController::class, 'ocr'])->middleware('throttle:ai-demos')->name('demos.ocr');
});

// Client Portal (Authenticated & ownership-scoped)
Route::prefix('portal')->name('portal.')->middleware(['auth', 'module:client_portal'])->group(function () {
    Route::get('/', [ClientPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects/{project}', [ClientPortalController::class, 'showProject'])->name('projects.show');
    Route::post('/projects/{project}/messages', [ClientPortalController::class, 'postProjectMessage'])->name('projects.messages.store');
    Route::post('/projects/{project}/files', [ClientPortalController::class, 'uploadProjectFile'])->name('projects.files.store');
    Route::get('/files/{file}/download', [ClientPortalController::class, 'downloadProjectFile'])->middleware('signed')->name('files.download');

    Route::get('/quotes-contracts', [ClientPortalController::class, 'quotesAndContracts'])->name('contracts');
    Route::get('/proposals/{proposal}/pdf', [ClientPortalController::class, 'downloadProposalPdf'])->name('proposals.pdf');
    Route::post('/contracts/{contract}/sign', [ClientPortalController::class, 'signContract'])->name('contracts.sign');

    Route::middleware('module:billing')->group(function () {
        Route::get('/invoices/{invoice}', [ClientPortalController::class, 'showInvoice'])->name('invoices.show');
        Route::get('/invoices/{invoice}/pdf', [ClientPortalController::class, 'downloadInvoicePdf'])->name('invoices.pdf');
        Route::post('/invoices/{invoice}/pay', [ClientPortalController::class, 'payInvoice'])->name('invoices.pay');
    });

    Route::middleware('module:support')->group(function () {
        Route::get('/tickets', [ClientPortalController::class, 'tickets'])->name('tickets.index');
        Route::post('/tickets', [ClientPortalController::class, 'storeTicket'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [ClientPortalController::class, 'showTicket'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [ClientPortalController::class, 'replyTicket'])->name('tickets.reply');
    });
});

// SEO Endpoints (Sitemap filtered by enabled modules, dynamic robots.txt & llms.txt)
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');

// Payment Gateway Webhooks & Callbacks
Route::post('/payments/stripe/webhook', [PaymentCallbackController::class, 'stripeWebhook'])->name('payments.stripe.webhook');
Route::post('/payments/sslcommerz/success', [PaymentCallbackController::class, 'sslCommerzSuccess'])->name('payments.sslcommerz.success');
Route::post('/payments/sslcommerz/fail', [PaymentCallbackController::class, 'sslCommerzFail'])->name('payments.sslcommerz.fail');
Route::post('/payments/sslcommerz/cancel', [PaymentCallbackController::class, 'sslCommerzCancel'])->name('payments.sslcommerz.cancel');
Route::post('/payments/sslcommerz/ipn', [PaymentCallbackController::class, 'sslCommerzIpn'])->name('payments.sslcommerz.ipn');
