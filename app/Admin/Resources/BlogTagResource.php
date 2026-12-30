<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\BlogTag;
use Illuminate\Database\Eloquent\Model;

class BlogTagResource extends Resource
{
    public function key(): string { return 'blog-tags'; }
    public function model(): string { return BlogTag::class; }
    public function permission(): string { return 'content'; }
    public function label(): string { return 'Blog Tags'; }
    public function singular(): string { return 'Blog Tag'; }
    public function icon(): string { return 'tag'; }
    public function searchable(): array { return ['name', 'slug']; }
    public function withCount(): array { return ['posts']; }
    public function defaultSort(): array { return ['name', 'asc']; }

    public function columns(): array
    {
        return [
            Col::text('name', 'Tag')->primary(),
            Col::text('slug', 'Slug'),
            Col::count('posts_count', 'Articles'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('name', 'Tag Name')->required()->width('half')->section('Tag Details'),
            Field::slug('slug')->width('half')->section('Tag Details'),
        ];
    }
}
