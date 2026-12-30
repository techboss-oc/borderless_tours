<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Region;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\VisaService;

class HomeController extends Controller
{
    public function index()
    {
        $experiences = TourCategory::active()
            ->where('is_featured', true)
            ->limit(8)
            ->get();

        if ($experiences->isEmpty()) {
            $experiences = TourCategory::active()->limit(8)->get();
        }

        $featuredTours = Tour::published()
            ->with(['destination', 'category'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('id')
            ->limit(9)
            ->get();

        $regions = Region::published()
            ->withCount(['destinations' => fn ($q) => $q->where('is_published', true)])
            ->limit(8)
            ->get();

        $destinations = Destination::published()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'country', 'image', 'tagline']);

        $allCategories = TourCategory::active()->get(['id', 'name', 'slug']);

        $globalVisas = VisaService::published()
            ->where('is_uae_deal', false)
            ->limit(10)
            ->get();

        $uaeDeals = VisaService::published()
            ->where('is_uae_deal', true)
            ->limit(7)
            ->get();

        $stats = Stat::visible()->get();
        $banners = Banner::active()->where('position', 'home')->get();
        $testimonials = Testimonial::published()
            ->orderByDesc('is_featured')
            ->limit(6)
            ->get();

        $posts = BlogPost::published()
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        // Build cinematic hero slideshow frames
        $heroSlides = collect();
        if (filled(setting('hero_image'))) {
            $heroSlides->push([
                'image' => setting('hero_image'),
                'label' => setting('company_name'),
            ]);
        }
        foreach ($destinations->whereNotNull('image')->take(4) as $d) {
            $heroSlides->push([
                'image' => $d->image,
                'label' => trim($d->name.($d->country ? ', '.$d->country : '')),
            ]);
        }

        return view('home', compact(
            'experiences',
            'featuredTours',
            'regions',
            'destinations',
            'allCategories',
            'globalVisas',
            'uaeDeals',
            'stats',
            'banners',
            'testimonials',
            'posts',
            'heroSlides',
        ));
    }
}

