<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\PrivateTransfer;
use App\Models\Tour;
use App\Models\VisaService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $tours = collect();
        $destinations = collect();
        $visas = collect();
        $transfers = collect();
        $posts = collect();

        if ($q !== '') {
            $like = '%'.addcslashes($q, '%_\\').'%';

            $tours = Tour::published()
                ->with(['destination', 'category'])
                ->where(fn ($w) => $w->where('title', 'like', $like)
                    ->orWhere('country', 'like', $like)
                    ->orWhere('short_description', 'like', $like)
                    ->orWhereHas('destination', fn ($d) => $d->where('name', 'like', $like)->orWhere('country', 'like', $like)))
                ->limit(9)
                ->get();

            $destinations = Destination::published()
                ->with('region')
                ->withCount(['tours' => fn ($t) => $t->where('is_published', true)])
                ->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('country', 'like', $like)->orWhere('tagline', 'like', $like))
                ->limit(6)
                ->get();

            $visas = VisaService::published()
                ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('country', 'like', $like)->orWhere('category', 'like', $like))
                ->limit(6)
                ->get();

            $transfers = PrivateTransfer::published()
                ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('vehicle_type', 'like', $like)->orWhere('short_description', 'like', $like))
                ->limit(4)
                ->get();

            $posts = BlogPost::published()
                ->with('category')
                ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like))
                ->limit(6)
                ->get();
        }

        $totalCount = $tours->count() + $destinations->count() + $visas->count() + $transfers->count() + $posts->count();

        return view('search', compact('q', 'tours', 'destinations', 'visas', 'transfers', 'posts', 'totalCount'));
    }
}

