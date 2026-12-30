<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Region;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $regions = Region::published()
            ->withCount(['destinations' => fn ($q) => $q->where('is_published', true)])
            ->get();

        $query = Destination::published()
            ->with('region')
            ->withCount(['tours' => fn ($q) => $q->where('is_published', true)]);

        if ($regionSlug = $request->string('region')->toString()) {
            $query->whereHas('region', fn ($rq) => $rq->where('slug', $regionSlug));
        }

        if ($q = trim((string) $request->input('q'))) {
            $escaped = '%'.addcslashes($q, '%_\\').'%';
            $query->where(fn ($w) => $w->where('name', 'like', $escaped)->orWhere('country', 'like', $escaped)->orWhere('tagline', 'like', $escaped));
        }

        $destinations = $query->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('name')->paginate(12)->withQueryString();

        return view('destinations.index', compact('regions', 'destinations'));
    }

    public function show(Destination $destination)
    {
        abort_unless($destination->is_published || auth()->user()?->canAccessAdmin(), 404);

        $destination->load('region');

        $tours = $destination->tours()
            ->published()
            ->with(['destination', 'category'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->paginate(9);

        $relatedDestinations = Destination::published()
            ->whereKeyNot($destination->id)
            ->when($destination->region_id, fn ($q) => $q->where('region_id', $destination->region_id))
            ->withCount(['tours' => fn ($q) => $q->where('is_published', true)])
            ->limit(4)
            ->get();

        return view('destinations.show', compact('destination', 'tours', 'relatedDestinations'));
    }
}

