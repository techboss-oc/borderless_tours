<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\PrivateTransfer;
use Illuminate\Database\Eloquent\Model;

class PrivateTransferResource extends Resource
{
    public function key(): string { return 'private-transfers'; }
    public function model(): string { return PrivateTransfer::class; }
    public function permission(): string { return 'transfers'; }
    public function label(): string { return 'Private Transfers'; }
    public function singular(): string { return 'Private Transfer'; }
    public function icon(): string { return 'car'; }
    public function subtitle(): ?string { return 'Chauffeur-driven airport pickups, executive SUVs and group coach transfers.'; }
    public function searchable(): array { return ['title', 'vehicle_type', 'slug', 'short_description']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function publicUrl(Model $record): ?string
    {
        return $record->slug ? route('transfers.show', $record->slug) : null;
    }

    public function filters(): array
    {
        return [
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
            Col::text('title', 'Transfer Service')->primary(),
            Col::text('vehicle_type', 'Vehicle'),
            Col::computed('Capacity', fn ($r) => trim(($r->passenger_capacity ? $r->passenger_capacity.' pax' : '').($r->luggage_capacity ? ' · '.$r->luggage_capacity.' bags' : '')) ?: '—'),
            Col::money('price', 'From Price'),
            Col::toggle('is_published', 'Published'),
            Col::text('sort_order', 'Order'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Service Title')->required()->width('half')->section('Transfer Overview'),
            Field::slug('slug')->width('half')->section('Transfer Overview'),
            Field::text('vehicle_type', 'Vehicle Class')->placeholder('Mercedes-Benz V-Class / Executive SUV')->width('third')->section('Transfer Overview'),
            Field::number('passenger_capacity', 'Max Passengers')->width('third')->section('Transfer Overview'),
            Field::number('luggage_capacity', 'Luggage Capacity')->width('third')->section('Transfer Overview'),
            Field::textarea('short_description', 'Short Summary', 3)->rules('max:400')->section('Transfer Overview'),
            Field::markdown('description', 'Service Description', 8)->section('Transfer Overview'),
            Field::lines('locations', 'Covered Routes / Hubs', 4)->section('Transfer Overview'),

            Field::money('price', 'Starting Price')->width('third')->section('Pricing & Gallery'),
            Field::currency('currency')->width('third')->section('Pricing & Gallery'),
            Field::text('price_note', 'Price Note')->placeholder('Per one-way airport transfer')->width('third')->section('Pricing & Gallery'),
            Field::gallery('gallery', 'Vehicle & Interior Gallery', 'transfers/gallery')->section('Pricing & Gallery'),

            Field::text('seo_title', 'SEO Meta Title')->section('Search Engine Optimization'),
            Field::textarea('seo_description', 'SEO Meta Description', 3)->rules('max:320')->section('Search Engine Optimization'),

            Field::toggle('is_published', 'Published')->default(true)->aside(),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
            Field::image('image', 'Primary Photo', 'transfers')->aside(),
        ];
    }
}
