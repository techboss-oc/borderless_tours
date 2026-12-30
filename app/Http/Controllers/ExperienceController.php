<?php

namespace App\Http\Controllers;

use App\Models\TourCategory;

class ExperienceController extends Controller
{
    public function show(TourCategory $category)
    {
        abort_unless($category->is_active, 404);

        $tours = $category->tours()
            ->published()
            ->with(['destination', 'category'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->paginate(9);

        $otherCategories = TourCategory::active()
            ->whereKeyNot($category->id)
            ->limit(7)
            ->get();

        return view('tours.experience', compact('category', 'tours', 'otherCategories'));
    }
}

