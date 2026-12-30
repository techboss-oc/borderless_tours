<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;

class LegalPageResource extends Resource
{
    public function key(): string { return 'legal-pages'; }
    public function model(): string { return Page::class; }
    public function permission(): string { return 'content'; }
    public function label(): string { return 'Legal & Policy Pages'; }
    public function singular(): string { return 'Legal Page'; }
    public function icon(): string { return 'scale'; }
    public function subtitle(): ?string { return 'Privacy policy, terms & conditions, cookie notice, visa disclaimer and booking policies.'; }
    public function searchable(): array { return ['title', 'slug', 'content']; }
    public function defaultSort(): array { return ['title', 'asc']; }

    public function notice(): ?string
    {
        $slugs = implode(', ', array_map(fn ($s) => "/{$s}", array_keys(config('borderless.legal_pages', []))));

        return "Configured public legal routes: {$slugs}. Match these slugs to update the live footer policy pages.";
    }

    public function publicUrl(Model $record): ?string
    {
        if ($record->slug && array_key_exists($record->slug, config('borderless.legal_pages', []))) {
            return url('/'.$record->slug);
        }

        return null;
    }

    public function columns(): array
    {
        return [
            Col::text('title', 'Page Title')->primary(),
            Col::text('slug', 'URL Slug'),
            Col::badge('type', 'Type', [
                'legal' => ['Legal Policy', 'blue'],
                'custom' => ['Custom Page', 'slate'],
            ]),
            Col::toggle('is_published', 'Published'),
            Col::date('updated_at', 'Last Updated', true),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Page Title')->required()->width('half')->section('Policy Content'),
            Field::slug('slug')->width('half')->section('Policy Content'),
            Field::markdown('content', 'Markdown Content', 18)->section('Policy Content'),

            Field::text('seo_title', 'SEO Meta Title')->section('Search Engine Optimization'),
            Field::textarea('seo_description', 'SEO Meta Description', 3)->rules('max:320')->section('Search Engine Optimization'),

            Field::select('type', 'Page Type', [
                'legal' => 'Legal Policy',
                'custom' => 'Custom Page',
            ])->default('legal')->aside(),
            Field::toggle('is_published', 'Published')->default(true)->aside(),
        ];
    }
}
