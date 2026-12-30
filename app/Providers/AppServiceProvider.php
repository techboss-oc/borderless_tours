<?php

namespace App\Providers;

use App\Models\Destination;
use App\Models\Region;
use App\Models\TourCategory;
use App\Models\VisaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction() && env('STRICT_MODELS', false));
        Paginator::defaultView('vendor.pagination.borderless');

        // Share lightweight navigation collections with the public header & footer once per request.
        View::composer(['components.site.header', 'components.site.footer'], function ($view) {
            static $navData = null;

            if ($navData === null) {
                try {
                    $navData = [
                        'navRegions' => Region::published()->limit(8)->get(['id', 'name', 'slug', 'tagline', 'image']),
                        'navDestinations' => Destination::published()->featured()->orderBy('sort_order')->limit(6)->get(['id', 'name', 'slug', 'country', 'image']),
                        'navCategories' => TourCategory::active()->limit(8)->get(['id', 'name', 'slug', 'icon', 'short_description']),
                        'navVisas' => VisaService::published()->where('is_uae_deal', false)->limit(6)->get(['id', 'title', 'slug', 'country']),
                    ];
                } catch (\Throwable $e) {
                    $navData = [
                        'navRegions' => collect(),
                        'navDestinations' => collect(),
                        'navCategories' => collect(),
                        'navVisas' => collect(),
                    ];
                }
            }

            $view->with($navData);
        });
    }
}
