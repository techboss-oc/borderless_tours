<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Destination;
use App\Models\Region;
use Illuminate\Database\Eloquent\Model;

class DestinationResource extends Resource
{
    public function key(): string { return 'destinations'; }
    public function model(): string { return Destination::class; }
    public function permission(): string { return 'destinations'; }
    public function label(): string { return 'Destinations'; }
    public function singular(): string { return 'Destination'; }
    public function icon(): string { return 'map-pin'; }
    public function subtitle(): ?string { return 'Curated countries, cities and islands showcased across Borderless Priority Tours.'; }
    public function searchable(): array { return ['name', 'country', 'slug', 'tagline']; }
    public function with(): array { return ['region']; }
    public function withCount(): array { return ['tours']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function publicUrl(Model $record): ?string
    {
        return $record->slug ? route('destinations.show', $record->slug) : null;
    }

    public function filters(): array
    {
        return [
            'region_id' => [
                'label' => 'All Regions',
                'options' => Region::query()->orderBy('name')->pluck('name', 'id')->all(),
            ],
            'is_published' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Published', '0' => 'Draft'],
            ],
        ];
    }

    public function columns(): array
    {
        return [
            Col::image('image'),
            Col::text('name', 'Destination')->primary(),
            Col::text('country', 'Country'),
            Col::relation('region.name', 'Region'),
            Col::count('tours_count', 'Tours'),
            Col::toggle('is_featured', 'Featured'),
            Col::toggle('is_published', 'Published'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('name', 'Destination Name')->required()->width('half')->section('Overview'),
            Field::slug('slug')->width('half')->section('Overview'),
            Field::belongsTo('region_id', 'Region', Region::class)->width('half')->section('Overview'),
            Field::text('country', 'Country')->width('half')->section('Overview'),
            Field::text('tagline', 'Tagline')->width('half')->section('Overview'),
            Field::text('best_time', 'Best Time to Visit')->placeholder('November to April')->width('half')->section('Overview'),
            Field::textarea('short_description', 'Short Introduction', 3)->rules('max:400')->section('Overview'),
            Field::markdown('description', 'Editorial Guide', 10)->section('Overview'),
            Field::lines('highlights', 'Key Highlights', 5)->section('Overview'),

            Field::gallery('gallery', 'Destination Photo Gallery', 'destinations/gallery')->section('Gallery'),

            Field::text('seo_title', 'SEO Meta Title')->section('Search Engine Optimization'),
            Field::textarea('seo_description', 'SEO Meta Description', 3)->rules('max:320')->section('Search Engine Optimization'),

            Field::toggle('is_published', 'Published')->default(true)->aside(),
            Field::toggle('is_featured', 'Featured Destination')->default(false)->aside(),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
            Field::image('image', 'Featured Image', 'destinations')->aside(),
        ];
    }
}
