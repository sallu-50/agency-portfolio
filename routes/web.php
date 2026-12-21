<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CareersController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FreeTrialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IndustriesController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TermsOfServiceController;
use Illuminate\Support\Facades\Route;

// SEO Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Main Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');

// Industries
Route::get('/industries', [IndustriesController::class, 'index'])->name('industries');
Route::permanentRedirect('/industries.html', '/industries');

// About Us
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::permanentRedirect('/about-us', '/about');
Route::permanentRedirect('/about.html', '/about');
Route::permanentRedirect('/about-us.html', '/about');

// Services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Team
Route::get('/team', [TeamController::class, 'index'])->name('team');

// Careers
Route::get('/careers', [CareersController::class, 'index'])->name('careers');
Route::post('/careers', [CareersController::class, 'store'])->name('careers.store');
Route::permanentRedirect('/careers.html', '/careers');

// Portfolio (Public)
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Resources & Articles
Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/{slug}', [ResourceController::class, 'show'])->name('resources.show');
Route::permanentRedirect('/articles', '/resources');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Free Trial Pilot
Route::get('/free-trial', [FreeTrialController::class, 'index'])->name('free-trial');
Route::post('/free-trial', [FreeTrialController::class, 'store'])->name('free-trial.store');

// Privacy Policy
Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index'])->name('privacy-policy');
Route::permanentRedirect('/privacy', '/privacy-policy');
Route::permanentRedirect('/privacy-policy.html', '/privacy-policy');

// Terms of Service
Route::get('/terms-of-service', [TermsOfServiceController::class, 'index'])->name('terms-of-service');
Route::permanentRedirect('/terms', '/terms-of-service');
Route::permanentRedirect('/terms-of-service.html', '/terms-of-service');
Route::permanentRedirect('/terms.html', '/terms-of-service');

// Authentication & Admin Redirects to Filament Panel
Route::get('/login', fn () => redirect()->to('/admin/login'))->name('login');
Route::get('/admin/portfolio', fn () => redirect()->route('filament.admin.resources.portfolio-items.index'))->name('admin.portfolio.index');

// Legacy URL Redirects (301 permanent redirects for SEO)
Route::permanentRedirect('/index.html', '/');
Route::permanentRedirect('/team.html', '/team');
Route::permanentRedirect('/portfolio.html', '/portfolio');
Route::permanentRedirect('/contact.html', '/contact');
Route::permanentRedirect('/data-collection.html', '/services/data-collection');
Route::permanentRedirect('/computer-vision.html', '/services/computer-vision');
Route::permanentRedirect('/nlp.html', '/services/nlp');
Route::permanentRedirect('/audio-annotation.html', '/services/audio-annotation');
Route::permanentRedirect('/video-annotation.html', '/services/video-annotation');
