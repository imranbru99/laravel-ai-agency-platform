<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PublicSite\BlogController;
use App\Http\Controllers\PublicSite\CatalogController;
use App\Http\Controllers\PublicSite\CompanyController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\IndustryController;
use App\Http\Controllers\PublicSite\SearchController;
use App\Http\Controllers\PublicSite\ServiceController;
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

// Interactive Tools & Portal placeholders (implemented in Phases 4, 5 & 6)
Route::get('/assessment', fn () => redirect()->route('home'))->middleware('module:assessment')->name('assessment.index');
Route::get('/calculators', fn () => redirect()->route('home'))->middleware('module:calculators')->name('calculators.index');
Route::get('/ai-demos', fn () => redirect()->route('home'))->middleware('module:ai_demos')->name('demos.index');
Route::get('/book-consultation', fn () => redirect()->route('home'))->middleware('module:bookings')->name('bookings.index');
Route::get('/request-quote', fn () => redirect()->route('home'))->middleware('module:quotes')->name('quotes.index');
Route::get('/portal', fn () => redirect()->route('login'))->middleware(['auth', 'module:client_portal'])->name('portal.dashboard');
