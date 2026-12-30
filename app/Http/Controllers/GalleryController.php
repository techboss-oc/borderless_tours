<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $albums = Gallery::query()
            ->where('is_published', true)
            ->whereNotNull('album')
            ->distinct()
            ->orderBy('album')
            ->pluck('album');
        $activeAlbum = $request->string('album')->toString();

        $items = Gallery::published()
            ->when($activeAlbum !== '', fn ($q) => $q->where('album', $activeAlbum))
            ->paginate(18)
            ->withQueryString();

        return view('gallery', compact('items', 'albums', 'activeAlbum'));
    }
}

