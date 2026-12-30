<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MedicalController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\VisaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->middleware('throttle:8,1')->name('contact.send');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->middleware('throttle:6,1')->name('newsletter.subscribe');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

// Tours & experiences
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{tour:slug}', [TourController::class, 'show'])->name('tours.show');
Route::post('/tours/{tour:slug}/enquire', [TourController::class, 'enquire'])->middleware('throttle:8,1')->name('tours.enquire');
Route::get('/experiences/{category:slug}', [ExperienceController::class, 'show'])->name('experiences.show');

// Destinations
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/region/{region:slug}', [RegionController::class, 'show'])->name('regions.show');
Route::get('/destinations/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');

// Visa services
Route::get('/visa-services', [VisaController::class, 'index'])->name('visa.index');
Route::get('/visa-services/uae-visa-deals', [VisaController::class, 'uae'])->name('uae-visa.index');
Route::post('/visa-services/enquire', [VisaController::class, 'enquire'])->middleware('throttle:8,1')->name('visa.enquire');
Route::get('/visa-services/{visaService:slug}', [VisaController::class, 'show'])->name('visa.show');

// Private transfers & flights
Route::get('/private-transfers', [TransferController::class, 'index'])->name('transfers.index');
Route::post('/private-transfers/enquire', [TransferController::class, 'enquire'])->middleware('throttle:8,1')->name('transfers.enquire');
Route::get('/private-transfers/{transfer:slug}', [TransferController::class, 'show'])->name('transfers.show');
Route::get('/flight-booking', [FlightController::class, 'index'])->name('flights.index');
Route::post('/flight-booking', [FlightController::class, 'send'])->middleware('throttle:8,1')->name('flights.send');

// Borderless Priority Care (medical tourism)
Route::get('/medical-tourism', [MedicalController::class, 'index'])->name('medical.index');
Route::post('/medical-tourism', [MedicalController::class, 'send'])->middleware('throttle:8,1')->name('medical.send');

// Blog & travel guides
Route::get('/travel-guides', [BlogController::class, 'index'])->name('blog.index');
Route::get('/travel-guides/category/{category:slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/travel-guides/tag/{tag:slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/travel-guides/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// Legal pages (editable in admin)
foreach (array_keys(config('borderless.legal_pages')) as $slug) {
    Route::get('/'.$slug, [PageController::class, 'legal'])->defaults('slug', $slug)->name('legal.'.$slug);
}

// SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Media serving routes (work on cPanel/shared hosting without requiring a public/storage symlink)
Route::get('/media/{path}', [\App\Http\Controllers\MediaController::class, 'show'])->where('path', '.*')->name('media.serve');
Route::get('/storage/{path}', [\App\Http\Controllers\MediaController::class, 'show'])->where('path', '.*')->name('media.fallback');
