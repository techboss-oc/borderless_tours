<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TourController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest authentication routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    });

    // Authenticated administrative area
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard & Own Profile
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::match(['put', 'patch', 'post'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::match(['put', 'patch', 'post'], '/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // Tours (full multi-relation catalog module)
        Route::middleware('permission:tours')->prefix('tours')->name('tours.')->group(function () {
            Route::get('/', [TourController::class, 'index'])->name('index');
            Route::get('/create', [TourController::class, 'create'])->name('create');
            Route::post('/', [TourController::class, 'store'])->name('store');
            Route::get('/{tour}/edit', [TourController::class, 'edit'])->name('edit');
            Route::match(['put', 'patch'], '/{tour}', [TourController::class, 'update'])->name('update');
            Route::delete('/{tour}', [TourController::class, 'destroy'])->name('destroy');
            Route::post('/{tour}/restore', [TourController::class, 'restore'])->name('restore');
            Route::post('/{tour}/toggle', [TourController::class, 'toggle'])->name('toggle');
            Route::delete('/{tour}/images/{image}', [TourController::class, 'destroyImage'])->whereNumber('image')->name('images.destroy');
        });

        // Customer Enquiries across all 5 channels
        $enquiryTypes = array_keys(EnquiryController::TYPES);
        Route::middleware('permission:enquiries')->prefix('enquiries')->name('enquiries.')->group(function () use ($enquiryTypes) {
            Route::get('/{type}/export', [EnquiryController::class, 'export'])->whereIn('type', $enquiryTypes)->name('export');
            Route::get('/{type}/{id}', [EnquiryController::class, 'show'])->whereIn('type', $enquiryTypes)->whereNumber('id')->name('show');
            Route::match(['put', 'patch', 'post'], '/{type}/{id}', [EnquiryController::class, 'update'])->whereIn('type', $enquiryTypes)->whereNumber('id')->name('update');
            Route::delete('/{type}/{id}', [EnquiryController::class, 'destroy'])->whereIn('type', $enquiryTypes)->whereNumber('id')->name('destroy');
            Route::get('/{type?}', [EnquiryController::class, 'index'])->whereIn('type', $enquiryTypes)->defaults('type', 'enquiries')->name('index');
        });

        // Grouped Settings (company, website, homepage, seo)
        $settingGroups = array_keys(SettingsController::GROUP_PERMISSIONS);
        Route::prefix('settings')->name('settings.')->group(function () use ($settingGroups) {
            Route::get('/{group}', [SettingsController::class, 'edit'])->whereIn('group', $settingGroups)->name('edit');
            Route::match(['put', 'patch', 'post'], '/{group}', [SettingsController::class, 'update'])->whereIn('group', $settingGroups)->name('update');
        });

        // Newsletter Subscribers
        Route::middleware('permission:enquiries,content')->prefix('newsletter')->name('newsletter.')->group(function () {
            Route::get('/', [NewsletterController::class, 'index'])->name('index');
            Route::get('/export', [NewsletterController::class, 'export'])->name('export');
            Route::delete('/{subscriber}', [NewsletterController::class, 'destroy'])->whereNumber('subscriber')->name('destroy');
        });

        // Audit / Activity Logs
        Route::middleware('permission:settings')->get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Declarative Resource CRUD Engine (/admin/r/{resource})
        Route::prefix('r/{resource}')->name('resources.')->group(function () {
            Route::get('/', [ResourceController::class, 'index'])->name('index');
            Route::get('/create', [ResourceController::class, 'create'])->name('create');
            Route::post('/', [ResourceController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ResourceController::class, 'edit'])->name('edit');
            Route::match(['put', 'patch'], '/{id}', [ResourceController::class, 'update'])->name('update');
            Route::delete('/{id}', [ResourceController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/toggle', [ResourceController::class, 'toggle'])->name('toggle');
        });
    });
});
