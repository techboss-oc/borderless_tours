<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Model;

class BlogCategoryResource extends Resource
{
    public function key(): string { return 'blog-categories'; }
    public function model(): string { return BlogCategory::class; }
    public function permission(): string { return 'content'; }
    public function label(): string { return 'Blog Categories'; }
    public function singular(): string { return 'Blog Category'; }
    public function icon(): string { return 'folder'; }
    public function searchable(): array { return ['name', 'slug', 'description']; }
    public function withCount(): array { return ['posts']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function columns(): array
    {
        return [
            Col::text('name', 'Category')->primary(),
            Col::text('slug', 'Slug'),
            Col::count('posts_count', 'Articles'),
            Col::text('sort_order', 'Order'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('name', 'Category Name')->required()->width('half')->section('Category Details'),
            Field::slug('slug')->width('half')->section('Category Details'),
            Field::textarea('description', 'Description', 3)->rules('max:400')->section('Category Details'),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
        ];
    }
}
