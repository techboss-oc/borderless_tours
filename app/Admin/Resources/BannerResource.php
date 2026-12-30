<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Model;

class BannerResource extends Resource
{
    public function key(): string { return 'banners'; }
    public function model(): string { return Banner::class; }
    public function permission(): string { return 'homepage'; }
    public function label(): string { return 'Promotional Banners'; }
    public function singular(): string { return 'Banner'; }
    public function icon(): string { return 'megaphone'; }
    public function subtitle(): ?string { return 'Seasonal campaigns, holiday deals and featured callouts.'; }
    public function searchable(): array { return ['title', 'subtitle', 'button_label']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function filters(): array
    {
        return [
            'position' => [
                'label' => 'All Placements',
                'options' => [
                    'home' => 'Homepage',
                    'tours' => 'Tours Catalog',
                    'visa' => 'Visa Services',
                    'global' => 'Global',
                ],
            ],
            'is_active' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Active', '0' => 'Inactive'],
            ],
        ];
    }

    public function columns(): array
    {
        return [
            Col::image('image'),
            Col::text('title', 'Campaign Title')->primary(),
            Col::badge('position', 'Placement', [
                'home' => ['Homepage', 'blue'],
                'tours' => ['Tours', 'emerald'],
                'visa' => ['Visa', 'amber'],
                'global' => ['Global', 'slate'],
            ]),
            Col::text('button_label', 'CTA Button'),
            Col::toggle('is_active', 'Active'),
            Col::text('sort_order', 'Order'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Banner Heading')->required()->section('Campaign Copy'),
            Field::textarea('subtitle', 'Supporting Copy', 3)->rules('max:400')->section('Campaign Copy'),
            Field::text('button_label', 'Button Label')->placeholder('Explore Offers')->rules('max:60')->width('half')->section('Campaign Copy'),
            Field::text('button_url', 'Button Link (Path or URL)')->placeholder('/tours or https://...')->width('half')->section('Campaign Copy'),

            Field::select('position', 'Placement', [
                'home' => 'Homepage',
                'tours' => 'Tours Catalog',
                'visa' => 'Visa Services',
                'global' => 'Global',
            ])->default('home')->aside(),
            Field::toggle('is_active', 'Active')->default(true)->aside(),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
            Field::image('image', 'Background / Artwork', 'banners')->aside(),
        ];
    }
}
