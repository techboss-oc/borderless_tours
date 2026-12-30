<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourImage;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TourController extends Controller
{
    protected function findTour(int|string $id, bool $withTrashed = false): Tour
    {
        $base = $withTrashed ? Tour::withTrashed() : Tour::query();

        if (ctype_digit((string) $id)) {
            $tour = (clone $base)->whereKey($id)->first();
            if ($tour) {
                return $tour;
            }
        }

        return (clone $base)->where('slug', (string) $id)->firstOrFail();
    }

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('tour_category_id');
        $destinationId = $request->query('destination_id');

        $query = Tour::query()->with(['destination', 'category'])->withCount(['images', 'itineraries', 'departures']);

        if ($status === 'trashed') {
            $query->onlyTrashed();
        } elseif ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        } elseif ($status === 'featured') {
            $query->where('is_featured', true);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($sub) use ($like) {
                $sub->where('title', 'like', $like)
                    ->orWhere('country', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhere('short_description', 'like', $like);
            });
        }

        if ($categoryId !== null && $categoryId !== '') {
            $query->where('tour_category_id', $categoryId);
        }
        if ($destinationId !== null && $destinationId !== '') {
            $query->where('destination_id', $destinationId);
        }

        $tours = $query->orderBy('sort_order')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.tours.index', [
            'tours' => $tours,
            'categories' => TourCategory::query()->orderBy('name')->pluck('name', 'id'),
            'destinations' => Destination::query()->orderBy('name')->pluck('name', 'id'),
            'trashedCount' => Tour::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tours.form', [
            'tour' => new Tour([
                'currency' => setting('default_currency', 'USD'),
                'is_published' => true,
                'is_featured' => false,
                'sort_order' => 0,
            ]),
            'categories' => TourCategory::query()->orderBy('name')->pluck('name', 'id'),
            'destinations' => Destination::query()->orderBy('name')->pluck('name', 'id'),
            'currencies' => array_keys(config('borderless.currencies', ['USD' => '$'])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tour = new Tour;
        $this->saveTour($tour, $request);

        ActivityLog::record('tours.created', "Created tour package: {$tour->title}", $tour);

        return redirect()->route('admin.tours.index')->with('success', 'Tour package created successfully.');
    }

    public function edit(string $id): View
    {
        $tour = $this->findTour($id)->load(['images', 'itineraries', 'departures']);

        return view('admin.tours.form', [
            'tour' => $tour,
            'categories' => TourCategory::query()->orderBy('name')->pluck('name', 'id'),
            'destinations' => Destination::query()->orderBy('name')->pluck('name', 'id'),
            'currencies' => array_keys(config('borderless.currencies', ['USD' => '$'])),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $tour = $this->findTour($id)->load(['images', 'itineraries', 'departures']);
        $this->saveTour($tour, $request);

        ActivityLog::record('tours.updated', "Updated tour package: {$tour->title}", $tour);

        if ($request->boolean('_stay')) {
            return redirect()->route('admin.tours.edit', $tour->id)->with('success', 'Tour changes saved.');
        }

        return redirect()->route('admin.tours.index')->with('success', 'Tour package updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $tour = $this->findTour($id);
        $title = $tour->title;
        $tour->delete();

        ActivityLog::record('tours.deleted', "Archived (soft-deleted) tour package: {$title}");

        return redirect()->route('admin.tours.index')->with('success', 'Tour package moved to trash.');
    }

    public function restore(string $id): RedirectResponse
    {
        $tour = $this->findTour($id, true);
        if ($tour->trashed()) {
            $tour->restore();
            ActivityLog::record('tours.restored', "Restored tour package: {$tour->title}", $tour);
        }

        return redirect()->route('admin.tours.index')->with('success', 'Tour package restored.');
    }

    public function toggle(Request $request, string $id): RedirectResponse
    {
        $tour = $this->findTour($id);
        $column = (string) $request->input('column', 'is_published');
        abort_unless(in_array($column, ['is_published', 'is_featured'], true), 422);

        $tour->{$column} = ! (bool) $tour->{$column};
        $tour->save();

        ActivityLog::record('tours.toggled', "Toggled {$column} on tour: {$tour->title}", $tour);

        return back()->with('success', 'Tour status updated.');
    }

    public function destroyImage(string $id, int $imageId): RedirectResponse
    {
        $tour = $this->findTour($id);
        /** @var TourImage $image */
        $image = $tour->images()->whereKey($imageId)->firstOrFail();

        app(ImageService::class)->delete($image->path);
        $image->delete();

        ActivityLog::record('tours.image_deleted', "Removed gallery image from tour: {$tour->title}", $tour);

        return back()->with('success', 'Gallery image deleted.');
    }

    protected function saveTour(Tour $tour, Request $request): void
    {
        foreach (['inclusions', 'exclusions'] as $lineKey) {
            if (is_array($request->input($lineKey))) {
                $request->merge([$lineKey => implode("\n", $request->input($lineKey))]);
            }
        }

        $currencies = array_keys(config('borderless.currencies', ['USD' => '$']));

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('tours', 'slug')->ignore($tour->id)],
            'destination_id' => ['nullable', 'integer', 'exists:destinations,id'],
            'tour_category_id' => ['nullable', 'integer', 'exists:tour_categories,id'],
            'country' => ['nullable', 'string', 'max:255'],
            'featured_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'remove_featured_image' => ['nullable', 'boolean'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:65000'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'currency' => ['nullable', 'string', Rule::in($currencies)],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'duration' => ['nullable', 'string', 'max:255'],
            'days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'accommodation' => ['nullable', 'string', 'max:10000'],
            'inclusions' => ['nullable', 'string', 'max:30000'],
            'exclusions' => ['nullable', 'string', 'max:30000'],
            'important_info' => ['nullable', 'string', 'max:30000'],
            'terms' => ['nullable', 'string', 'max:65000'],
            'max_travellers' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],

            'faqs' => ['nullable', 'array', 'max:50'],
            'faqs.*.question' => ['nullable', 'string', 'max:500'],
            'faqs.*.answer' => ['nullable', 'string', 'max:5000'],

            'gallery_files' => ['nullable', 'array', 'max:30'],
            'gallery_files.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'gallery_alts' => ['nullable', 'array'],
            'gallery_alts.*' => ['nullable', 'string', 'max:255'],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'images' => ['nullable', 'array', 'max:30'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],

            'existing_images' => ['nullable', 'array'],
            'existing_images.*.alt' => ['nullable', 'string', 'max:255'],
            'existing_images.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],

            'itineraries' => ['nullable', 'array', 'max:100'],
            'itineraries.*.day_number' => ['nullable', 'integer', 'min:1', 'max:365'],
            'itineraries.*.title' => ['nullable', 'string', 'max:255'],
            'itineraries.*.description' => ['nullable', 'string', 'max:10000'],
            'itineraries.*.meals' => ['nullable', 'string', 'max:255'],
            'itineraries.*.overnight' => ['nullable', 'string', 'max:255'],

            'departures' => ['nullable', 'array', 'max:100'],
            'departures.*.departs_on' => ['nullable', 'date'],
            'departures.*.returns_on' => ['nullable', 'date'],
            'departures.*.price' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'departures.*.seats' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'departures.*.status' => ['nullable', 'string', Rule::in(['open', 'limited', 'sold_out'])],
        ]);

        $images = app(ImageService::class);
        $isNew = ! $tour->exists;

        DB::transaction(function () use ($tour, $request, $validated, $images, $isNew) {
            $scalarCols = [
                'title', 'slug', 'destination_id', 'tour_category_id', 'country',
                'short_description', 'description', 'price', 'currency', 'discount_price',
                'duration', 'days', 'nights', 'accommodation', 'important_info', 'terms',
                'max_travellers', 'sort_order', 'seo_title', 'seo_description',
            ];

            foreach ($scalarCols as $col) {
                if (array_key_exists($col, $validated)) {
                    $tour->{$col} = $validated[$col];
                }
            }

            if (empty($tour->currency)) {
                $tour->currency = setting('default_currency', 'USD');
            }
            if ($tour->sort_order === null) {
                $tour->sort_order = 0;
            }

            if ($request->has('is_featured')) {
                $tour->is_featured = $request->boolean('is_featured');
            } elseif ($isNew) {
                $tour->is_featured = false;
            }

            if ($request->has('is_published')) {
                $tour->is_published = $request->boolean('is_published');
            } elseif ($isNew) {
                $tour->is_published = false;
            }

            if ($request->exists('inclusions')) {
                $tour->inclusions = lines($request->input('inclusions'));
            } elseif ($isNew) {
                $tour->inclusions = [];
            }

            if ($request->exists('exclusions')) {
                $tour->exclusions = lines($request->input('exclusions'));
            } elseif ($isNew) {
                $tour->exclusions = [];
            }

            if ($request->exists('faqs')) {
                $cleanFaqs = [];
                foreach ((array) $request->input('faqs', []) as $item) {
                    $q = trim((string) ($item['question'] ?? ''));
                    $a = trim((string) ($item['answer'] ?? ''));
                    if ($q !== '' || $a !== '') {
                        $cleanFaqs[] = ['question' => $q, 'answer' => $a];
                    }
                }
                $tour->faqs = $cleanFaqs;
            } elseif ($isNew) {
                $tour->faqs = [];
            }

            if ($request->boolean('remove_featured_image') && $tour->featured_image) {
                $images->delete($tour->featured_image);
                $tour->featured_image = null;
            }
            if ($request->hasFile('featured_image')) {
                if ($tour->featured_image) {
                    $images->delete($tour->featured_image);
                }
                $tour->featured_image = $images->store($request->file('featured_image'), 'tours');
            }

            $tour->save();

            // Delete marked existing gallery images
            $deleteIds = array_map('intval', (array) $request->input('delete_images', []));
            if ($deleteIds) {
                $toDelete = $tour->images()->whereIn('id', $deleteIds)->get();
                foreach ($toDelete as $img) {
                    $images->delete($img->path);
                    $img->delete();
                }
            }

            // Update alt & sort_order on kept gallery images
            if ($request->has('existing_images')) {
                foreach ((array) $request->input('existing_images', []) as $imgId => $meta) {
                    if (in_array((int) $imgId, $deleteIds, true)) {
                        continue;
                    }
                    $tour->images()->whereKey($imgId)->update([
                        'alt' => $meta['alt'] ?? null,
                        'sort_order' => (int) ($meta['sort_order'] ?? 0),
                    ]);
                }
            }

            // Store newly uploaded gallery images
            $nextSort = (int) ($tour->images()->max('sort_order') ?? 0) + 1;
            $galleryAlts = (array) $request->input('gallery_alts', []);
            foreach (['gallery_files', 'gallery', 'images'] as $uploadKey) {
                if ($request->hasFile($uploadKey)) {
                    foreach ((array) $request->file($uploadKey) as $idx => $file) {
                        if (! $file) {
                            continue;
                        }
                        $path = $images->store($file, 'tours/gallery');
                        $tour->images()->create([
                            'path' => $path,
                            'alt' => $galleryAlts[$idx] ?? $tour->title,
                            'sort_order' => $nextSort++,
                        ]);
                    }
                }
            }

            // Sync day-by-day itineraries
            if ($request->exists('itineraries')) {
                $tour->itineraries()->delete();
                $order = 1;
                foreach ((array) $request->input('itineraries', []) as $idx => $row) {
                    $title = trim((string) ($row['title'] ?? ''));
                    $desc = trim((string) ($row['description'] ?? ''));
                    if ($title === '' && $desc === '') {
                        continue;
                    }
                    $dayNum = ! empty($row['day_number']) ? (int) $row['day_number'] : $order;
                    $tour->itineraries()->create([
                        'day_number' => $dayNum,
                        'title' => $title !== '' ? $title : "Day {$dayNum}",
                        'description' => $desc !== '' ? $desc : null,
                        'meals' => ! empty($row['meals']) ? trim((string) $row['meals']) : null,
                        'overnight' => ! empty($row['overnight']) ? trim((string) $row['overnight']) : null,
                        'sort_order' => $order++,
                    ]);
                }
            }

            // Sync scheduled departures
            if ($request->exists('departures')) {
                $tour->departures()->delete();
                foreach ((array) $request->input('departures', []) as $row) {
                    if (empty($row['departs_on'])) {
                        continue;
                    }
                    $tour->departures()->create([
                        'departs_on' => $row['departs_on'],
                        'returns_on' => ! empty($row['returns_on']) ? $row['returns_on'] : null,
                        'price' => isset($row['price']) && $row['price'] !== '' ? $row['price'] : null,
                        'seats' => isset($row['seats']) && $row['seats'] !== '' ? (int) $row['seats'] : null,
                        'status' => ! empty($row['status']) ? $row['status'] : 'open',
                    ]);
                }
            }
        });
    }
}
