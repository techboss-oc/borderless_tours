<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Gallery;
use Illuminate\Database\Eloquent\Model;

class GalleryResource extends Resource
{
    public function key(): string { return 'gallery'; }
    public function model(): string { return Gallery::class; }
    public function permission(): string { return 'content'; }
    public function label(): string { return 'Media Gallery'; }
    public function singular(): string { return 'Gallery Item'; }
    public function icon(): string { return 'image'; }
    public function subtitle(): ?string { return 'Curated destination photography and travel moments displayed on the public gallery.'; }
    public function searchable(): array { return ['title', 'album', 'caption']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function filters(): array
    {
        $albums = Gallery::query()->whereNotNull('album')->where('album', '!=', '')->distinct()->orderBy('album')->pluck('album', 'album')->all();

        return array_filter([
            'album' => $albums ? ['label' => 'All Albums', 'options' => $albums] : null,
            'is_published' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Published', '0' => 'Hidden'],
            ],
        ]);
    }

    public function columns(): array
    {
        return [
            Col::image('image'),
            Col::text('title', 'Title')->primary(),
            Col::text('album', 'Album'),
            Col::toggle('is_published', 'Published'),
            Col::text('sort_order', 'Order'),
            Col::date('created_at', 'Added'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Photo Title')->required()->width('half')->section('Photo Details'),
            Field::text('album', 'Album / Collection')->placeholder('European Summer / Safari Moments')->width('half')->section('Photo Details'),
            Field::textarea('caption', 'Caption', 3)->rules('max:400')->section('Photo Details'),

            Field::toggle('is_published', 'Published')->default(true)->aside(),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
            Field::image('image', 'Photograph', 'gallery')->required()->aside(),
        ];
    }
}
