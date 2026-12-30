<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\Region;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Services\SubmissionNotifier;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::published()->with(['destination', 'category']);

        if ($search = trim((string) ($request->input('where') ?: $request->input('q')))) {
            $escaped = addcslashes($search, '%_\\');
            $like = '%'.$escaped.'%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('country', 'like', $like)
                    ->orWhere('short_description', 'like', $like)
                    ->orWhereHas('destination', fn ($dq) => $dq->where('name', 'like', $like)->orWhere('country', 'like', $like));
            });
        }

        if ($destSlug = $request->string('destination')->toString()) {
            $query->whereHas('destination', fn ($dq) => $dq->where('slug', $destSlug));
        }

        if ($catSlug = $request->string('category')->toString()) {
            $query->whereHas('category', fn ($cq) => $cq->where('slug', $catSlug));
        }

        if ($regionSlug = $request->string('region')->toString()) {
            $query->whereHas('destination.region', fn ($rq) => $rq->where('slug', $regionSlug));
        }

        if ($travellers = $request->integer('travellers')) {
            $query->where(fn ($q) => $q->whereNull('max_travellers')->orWhere('max_travellers', '>=', $travellers));
        }

        if ($request->filled('price_max') && is_numeric($request->input('price_max'))) {
            $max = (float) $request->input('price_max');
            $query->whereRaw('COALESCE(discount_price, price, 0) <= ?', [$max]);
        }

        if ($request->filled('price_min') && is_numeric($request->input('price_min'))) {
            $min = (float) $request->input('price_min');
            $query->whereRaw('COALESCE(discount_price, price, 0) >= ?', [$min]);
        }

        match ($request->string('sort')->toString()) {
            'price_asc' => $query->orderByRaw('COALESCE(discount_price, price, 999999999) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(discount_price, price, 0) DESC'),
            'latest' => $query->latest('id'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order')->latest('id'),
        };

        $tours = $query->paginate(9)->withQueryString();
        $destinations = Destination::published()->orderBy('name')->get(['id', 'name', 'slug', 'country']);
        $categories = TourCategory::active()->get(['id', 'name', 'slug']);
        $regions = Region::published()->get(['id', 'name', 'slug']);

        return view('tours.index', compact('tours', 'destinations', 'categories', 'regions'));
    }

    public function show(Tour $tour)
    {
        abort_unless($tour->is_published || auth()->user()?->canAccessAdmin(), 404);

        $tour->load(['destination.region', 'category', 'images', 'itineraries', 'upcomingDepartures']);

        $similarTours = Tour::published()
            ->with(['destination', 'category'])
            ->whereKeyNot($tour->id)
            ->where(function ($q) use ($tour) {
                $q->when($tour->destination_id, fn ($w) => $w->orWhere('destination_id', $tour->destination_id))
                    ->when($tour->tour_category_id, fn ($w) => $w->orWhere('tour_category_id', $tour->tour_category_id));
            })
            ->orderByDesc('is_featured')
            ->limit(3)
            ->get();

        if ($similarTours->count() < 3) {
            $more = Tour::published()
                ->with(['destination', 'category'])
                ->whereNotIn('id', [$tour->id, ...$similarTours->pluck('id')->all()])
                ->limit(3 - $similarTours->count())
                ->get();
            $similarTours = $similarTours->concat($more);
        }

        $galleryItems = collect();
        if ($tour->featured_image) {
            $galleryItems->push(['url' => media_url($tour->featured_image), 'alt' => $tour->title]);
        }
        foreach ($tour->images as $img) {
            $galleryItems->push(['url' => media_url($img->path), 'alt' => $img->alt ?: $tour->title]);
        }

        $tripSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $tour->title,
            'description' => $tour->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $tour->description), 220),
            'image' => $tour->featured_image ? media_url($tour->featured_image) : null,
            'touristType' => $tour->category?->name,
            'offers' => $tour->current_price !== null ? [
                '@type' => 'Offer',
                'price' => number_format($tour->current_price, 2, '.', ''),
                'priceCurrency' => $tour->currency ?: 'USD',
                'availability' => 'https://schema.org/InStock',
                'url' => route('tours.show', $tour),
            ] : null,
        ]);

        $schemas = [$tripSchema];
        if (! empty($tour->faqs)) {
            $faqEntities = collect($tour->faqs)
                ->filter(fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null))
                ->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
                ])->values()->all();
            if ($faqEntities) {
                $schemas[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqEntities];
            }
        }

        return view('tours.show', compact('tour', 'similarTours', 'galleryItems', 'schemas'));
    }

    public function enquire(Request $request, Tour $tour, SubmissionNotifier $notifier)
    {
        abort_unless($tour->is_published, 404);

        if ($request->filled('website_url')) {
            return back()->with('success', 'Thank you! Our travel specialists have received your tour enquiry.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'travel_date' => ['nullable', 'date'],
            'travellers' => ['nullable', 'integer', 'min:1', 'max:200'],
            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        $enquiry = Enquiry::create([
            ...$data,
            'type' => 'tour',
            'tour_id' => $tour->id,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $notifier->send('New Tour Booking Enquiry', $enquiry, [
            'Tour Package' => $tour->title,
            'Destination' => $tour->destination?->name ?? $tour->country,
            'Customer Name' => $enquiry->name,
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Preferred Date' => $enquiry->travel_date?->format('d M Y'),
            'Travellers' => $enquiry->travellers,
            'Notes' => $enquiry->message,
        ], $enquiry->email, $enquiry->name);

        return back()->with('success', 'Thank you! Your booking enquiry for "'.$tour->title.'" has been received. A travel advisor will contact you shortly.');
    }
}

