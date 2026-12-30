<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Tour;

class RegionController extends Controller
{
    public function show(Region $region)
    {
        abort_unless($region->is_published, 404);

        $destinations = $region->destinations()
            ->published()
            ->withCount(['tours' => fn ($q) => $q->where('is_published', true)])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        $tours = Tour::published()
            ->with(['destination', 'category'])
            ->whereHas('destination', fn ($q) => $q->where('region_id', $region->id)->where('is_published', true))
            ->orderByDesc('is_featured')
            ->paginate(9);

        $otherRegions = Region::published()->whereKeyNot($region->id)->get(['id', 'name', 'slug', 'image']);

        return view('destinations.region', compact('region', 'destinations', 'tours', 'otherRegions'));
    }
}

