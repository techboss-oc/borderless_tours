<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Page;
use App\Models\Stat;
use App\Models\TourCategory;

class PageController extends Controller
{
    public function about()
    {
        $stats = Stat::visible()->get();
        $categories = TourCategory::active()->limit(8)->get();
        $featuredDestination = Destination::published()->whereNotNull('image')->orderByDesc('is_featured')->first();

        return view('about', compact('stats', 'categories', 'featuredDestination'));
    }

    public function legal(string $slug)
    {
        $titles = config('borderless.legal_pages', []);
        abort_unless(array_key_exists($slug, $titles), 404);

        $page = Page::query()->where('slug', $slug)->first();
        if ($page && ! $page->is_published && ! auth()->user()?->canAccessAdmin()) {
            abort(404);
        }

        if (! $page) {
            $page = new Page([
                'slug' => $slug,
                'title' => $titles[$slug],
                'content' => "This policy page applies to services provided by **".setting('company_name')."** (".setting('registration_rc')." · ".setting('registration_licence').").\n\nFor assistance or enquiries regarding this policy, please contact our team at **".setting('email_enquiry')."** or call **".setting('phone_primary')."**.",
                'is_published' => true,
            ]);
        }

        return view('legal', compact('page'));
    }
}

