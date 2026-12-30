<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPostResource extends Resource
{
    public function key(): string { return 'blog-posts'; }
    public function model(): string { return BlogPost::class; }
    public function permission(): string { return 'content'; }
    public function label(): string { return 'Travel Guides & Blog'; }
    public function singular(): string { return 'Article'; }
    public function icon(): string { return 'newspaper'; }
    public function subtitle(): ?string { return 'Destination stories, visa tips and curated travel journalism.'; }
    public function searchable(): array { return ['title', 'slug', 'excerpt']; }
    public function with(): array { return ['category', 'author', 'tags']; }
    public function defaultSort(): array { return ['id', 'desc']; }

    public function publicUrl(Model $record): ?string
    {
        return $record->slug ? route('blog.show', $record->slug) : null;
    }

    public function filters(): array
    {
        return [
            'status' => [
                'label' => 'All Statuses',
                'options' => ['published' => 'Published', 'draft' => 'Draft'],
            ],
            'blog_category_id' => [
                'label' => 'All Categories',
                'options' => BlogCategory::query()->orderBy('name')->pluck('name', 'id')->all(),
            ],
        ];
    }

    public function columns(): array
    {
        return [
            Col::image('featured_image'),
            Col::text('title', 'Article')->primary(),
            Col::relation('category.name', 'Category'),
            Col::badgeFn('Status', function (BlogPost $post) {
                if ($post->status !== 'published') {
                    return ['Draft', 'slate'];
                }
                if ($post->published_at && $post->published_at->isFuture()) {
                    return ['Scheduled', 'amber'];
                }

                return ['Published', 'emerald'];
            }),
            Col::date('published_at', 'Publish Date', true),
            Col::toggle('is_featured', 'Featured'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Headline')->required()->width('half')->section('Article Content'),
            Field::slug('slug')->width('half')->section('Article Content'),
            Field::textarea('excerpt', 'Editorial Standfirst / Excerpt', 3)->rules('max:500')->section('Article Content'),
            Field::markdown('content', 'Article Body', 16)->section('Article Content'),

            Field::text('seo_title', 'SEO Meta Title')->section('Search Engine Optimization'),
            Field::textarea('seo_description', 'SEO Meta Description', 3)->rules('max:320')->section('Search Engine Optimization'),

            Field::select('status', 'Publication Status', [
                'draft' => 'Draft',
                'published' => 'Published',
            ])->default('draft')->required()->aside(),
            Field::datetime('published_at', 'Publish / Schedule At')->help('Leave blank to publish immediately, or choose a future date/time to schedule.')->aside(),
            Field::belongsTo('blog_category_id', 'Category', BlogCategory::class)->aside(),
            Field::tags('tags', 'Tags')->aside(),
            Field::toggle('is_featured', 'Featured Article')->default(false)->aside(),
            Field::image('featured_image', 'Featured Image', 'blog')->aside(),
        ];
    }

    public function fieldValue(Field $field, ?Model $record): mixed
    {
        if ($field->name === 'tags' && $record && $record->exists) {
            return $record->tags()->orderBy('name')->pluck('name')->implode(', ');
        }

        return parent::fieldValue($field, $record);
    }

    public function beforeSave(Model $record, Request $request, array &$validated): void
    {
        if (! $record->exists && empty($record->user_id)) {
            $record->user_id = auth()->id();
        }
        if (($validated['status'] ?? $record->status) === 'published' && empty($validated['published_at']) && empty($record->published_at)) {
            $validated['published_at'] = now();
        }
    }

    public function saved(Model $record, Request $request, array $validated): void
    {
        if (! $request->exists('tags')) {
            return;
        }

        $rawTags = array_values(array_unique(array_filter(
            array_map('trim', explode(',', (string) $request->input('tags'))),
            fn ($v) => $v !== ''
        )));

        $tagIds = [];
        foreach ($rawTags as $tagName) {
            $slug = Str::slug($tagName);
            if ($slug === '') {
                continue;
            }
            $tag = BlogTag::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $tagName]
            );
            $tagIds[] = $tag->id;
        }

        $record->tags()->sync($tagIds);
    }
}
