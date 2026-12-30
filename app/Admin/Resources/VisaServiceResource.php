<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\VisaService;
use Illuminate\Database\Eloquent\Model;

class VisaServiceResource extends Resource
{
    public function key(): string { return 'visa-services'; }
    public function model(): string { return VisaService::class; }
    public function permission(): string { return 'visa'; }
    public function label(): string { return 'Visa Services'; }
    public function singular(): string { return 'Visa Service'; }
    public function icon(): string { return 'stamp'; }
    public function subtitle(): ?string { return 'Advisory, documentation review and application assistance across global destinations.'; }
    public function searchable(): array { return ['title', 'country', 'category', 'slug']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function notice(): ?string
    {
        return 'Editorial Compliance: Present accurate advisory requirements only. Never promise or guarantee visa approval — final issuance decisions rest solely with the relevant embassy or immigration authority.';
    }

    public function publicUrl(Model $record): ?string
    {
        return $record->slug ? route('visa.show', $record->slug) : null;
    }

    public function filters(): array
    {
        return [
            'is_published' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Published', '0' => 'Draft'],
            ],
            'is_uae_deal' => [
                'label' => 'All Categories',
                'options' => ['0' => 'Global Visas', '1' => 'UAE Visa Deals'],
            ],
        ];
    }

    public function columns(): array
    {
        return [
            Col::image('image'),
            Col::text('title', 'Service')->primary(),
            Col::text('country', 'Country'),
            Col::text('category', 'Category'),
            Col::money('price', 'Fee'),
            Col::toggle('is_uae_deal', 'UAE Deal'),
            Col::toggle('is_featured', 'Featured'),
            Col::toggle('is_published', 'Published'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Service Title')->required()->width('half')->section('Visa Details'),
            Field::slug('slug')->width('half')->section('Visa Details'),
            Field::text('country', 'Destination Country')->width('half')->section('Visa Details'),
            Field::text('category', 'Visa Category')->placeholder('Tourist Visa / Business Visa / Extension')->width('half')->section('Visa Details'),
            Field::textarea('short_description', 'Short Summary', 3)->rules('max:400')->section('Visa Details'),
            Field::markdown('description', 'Full Overview & Guidance', 9)->section('Visa Details'),

            Field::lines('requirements', 'Eligibility & Requirements', 5)->section('Requirements & Documents'),
            Field::lines('documents', 'Required Documents Checklist', 5)->section('Requirements & Documents'),
            Field::textarea('processing_info', 'Processing Timeline & Disclaimer Notes', 3)->section('Requirements & Documents'),

            Field::money('price', 'Advisory / Package Price')->width('third')->section('Pricing'),
            Field::currency('currency')->width('third')->section('Pricing'),
            Field::text('price_note', 'Price Note')->placeholder('Subject to consular fee updates')->width('third')->section('Pricing'),

            Field::text('seo_title', 'SEO Meta Title')->section('Search Engine Optimization'),
            Field::textarea('seo_description', 'SEO Meta Description', 3)->rules('max:320')->section('Search Engine Optimization'),

            Field::toggle('is_published', 'Published')->default(true)->aside(),
            Field::toggle('is_featured', 'Featured Service')->default(false)->aside(),
            Field::toggle('is_uae_deal', 'UAE Visa Deal')->default(false)->help('Lists this service on the dedicated UAE Visa Deals showcase.')->aside(),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
            Field::image('image', 'Cover Image', 'visas')->aside(),
        ];
    }
}
