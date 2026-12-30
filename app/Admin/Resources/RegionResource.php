<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Region;
use Illuminate\Database\Eloquent\Model;

class RegionResource extends Resource
{
    public function key(): string { return 'regions'; }
    public function model(): string { return Region::class; }
    public function permission(): string { return 'destinations'; }
    public function label(): string { return 'World Regions'; }
    public function singular(): string { return 'Region'; }
    public function icon(): string { return 'globe'; }
    public function subtitle(): ?string { return 'Continental and geographical regions organizing destinations globally.'; }
    public function searchable(): array { return ['name', 'slug', 'tagline']; }
    public function withCount(): array { return ['destinations']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function publicUrl(Model $record): ?string
    {
        return $record->slug ? route('regions.show', $record->slug) : null;
    }

    public function columns(): array
    {
        return [
            Col::image('image'),
            Col::text('name', 'Region')->primary(),
            Col::text('tagline', 'Tagline'),
            Col::count('destinations_count', 'Destinations'),
            Col::toggle('is_published', 'Published'),
            Col::text('sort_order', 'Order'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('name', 'Region Name')->required()->width('half')->section('Region Overview'),
            Field::slug('slug')->width('half')->section('Region Overview'),
            Field::text('tagline', 'Editorial Tagline')->placeholder('Ancient capitals, alpine lakes & timeless culture')->section('Region Overview'),
            Field::markdown('description', 'Description', 8)->section('Region Overview'),

            Field::text('seo_title', 'SEO Meta Title')->section('Search Engine Optimization'),
            Field::textarea('seo_description', 'SEO Meta Description', 3)->rules('max:320')->section('Search Engine Optimization'),

            Field::toggle('is_published', 'Published')->default(true)->aside(),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
            Field::image('image', 'Hero Image', 'regions')->aside(),
        ];
    }
}
