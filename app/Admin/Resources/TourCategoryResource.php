<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\TourCategory;
use Illuminate\Database\Eloquent\Model;

class TourCategoryResource extends Resource
{
    public function key(): string { return 'tour-categories'; }
    public function model(): string { return TourCategory::class; }
    public function permission(): string { return 'tours'; }
    public function label(): string { return 'Tour Categories'; }
    public function singular(): string { return 'Tour Category'; }
    public function icon(): string { return 'compass'; }
    public function subtitle(): ?string { return 'Experience collections featured across tour filters and the homepage showcase.'; }
    public function searchable(): array { return ['name', 'slug', 'short_description']; }
    public function withCount(): array { return ['tours']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function publicUrl(Model $record): ?string
    {
        return $record->slug ? route('experiences.show', $record->slug) : null;
    }

    public function filters(): array
    {
        return [
            'is_active' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Active', '0' => 'Hidden'],
            ],
            'is_featured' => [
                'label' => 'All Placement',
                'options' => ['1' => 'Homepage Featured', '0' => 'Standard'],
            ],
        ];
    }

    public function columns(): array
    {
        return [
            Col::image('image'),
            Col::text('name', 'Category')->primary(),
            Col::text('slug', 'Slug'),
            Col::count('tours_count', 'Tours'),
            Col::toggle('is_featured', 'Featured'),
            Col::toggle('is_active', 'Active'),
            Col::text('sort_order', 'Order'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('name', 'Category Name')->required()->width('half')->section('Category Details'),
            Field::slug('slug')->width('half')->section('Category Details'),
            Field::text('icon', 'Lucide Icon Name')->placeholder('compass')->help('Optional icon identifier (e.g. compass, ship, sparkles, mountain).')->width('half')->section('Category Details'),
            Field::number('sort_order', 'Sort Order')->default(0)->width('half')->section('Category Details'),
            Field::textarea('short_description', 'Short Summary', 3)->rules('max:400')->section('Category Details'),
            Field::markdown('description', 'Full Description', 8)->section('Category Details'),

            Field::text('seo_title', 'SEO Meta Title')->section('Search Engine Optimization'),
            Field::textarea('seo_description', 'SEO Meta Description', 3)->rules('max:320')->section('Search Engine Optimization'),

            Field::toggle('is_active', 'Active (visible on site)')->default(true)->aside(),
            Field::toggle('is_featured', 'Featured on Homepage')->default(false)->help('Appears in "Find Your Kind of Extraordinary".')->aside(),
            Field::image('image', 'Cover Image', 'categories')->aside(),
        ];
    }
}
