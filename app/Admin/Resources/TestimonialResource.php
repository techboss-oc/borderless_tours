<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;

class TestimonialResource extends Resource
{
    public function key(): string { return 'testimonials'; }
    public function model(): string { return Testimonial::class; }
    public function permission(): string { return 'content'; }
    public function label(): string { return 'Testimonials'; }
    public function singular(): string { return 'Testimonial'; }
    public function icon(): string { return 'quote'; }
    public function subtitle(): ?string { return 'Traveller stories and feedback displayed on the homepage and service pages.'; }
    public function searchable(): array { return ['name', 'location', 'trip', 'quote']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function notice(): ?string
    {
        return 'Transparency Note: Keep "Sample / Demo Testimonial" switched ON for any illustrative placeholder quote until replaced with verified client feedback.';
    }

    public function filters(): array
    {
        return [
            'is_published' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Published', '0' => 'Hidden'],
            ],
            'is_demo' => [
                'label' => 'All Verification',
                'options' => ['0' => 'Verified Client', '1' => 'Demo / Sample'],
            ],
        ];
    }

    public function columns(): array
    {
        return [
            Col::image('photo'),
            Col::text('name', 'Traveller')->primary(),
            Col::text('trip', 'Trip / Service'),
            Col::computed('Rating', fn ($r) => str_repeat('★', max(1, min(5, (int) $r->rating)))),
            Col::toggle('is_demo', 'Demo'),
            Col::toggle('is_featured', 'Featured'),
            Col::toggle('is_published', 'Published'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('name', 'Client Name')->required()->width('third')->section('Client Feedback'),
            Field::text('location', 'City / Country')->placeholder('Lagos, Nigeria')->width('third')->section('Client Feedback'),
            Field::text('trip', 'Trip or Service')->placeholder('Dubai Family Holiday')->width('third')->section('Client Feedback'),
            Field::textarea('quote', 'Testimonial Quote', 5)->required()->section('Client Feedback'),
            Field::select('rating', 'Star Rating', [
                '5' => '5 Stars – Exceptional',
                '4' => '4 Stars – Very Good',
                '3' => '3 Stars – Good',
                '2' => '2 Stars – Fair',
                '1' => '1 Star – Poor',
            ])->default('5')->width('half')->section('Client Feedback'),
            Field::number('sort_order', 'Sort Order')->default(0)->width('half')->section('Client Feedback'),

            Field::toggle('is_published', 'Published')->default(true)->aside(),
            Field::toggle('is_featured', 'Featured on Homepage')->default(false)->aside(),
            Field::toggle('is_demo', 'Sample / Demo Testimonial')->default(false)->help('Enable if this is illustrative demo copy rather than a verified client quote.')->aside(),
            Field::image('photo', 'Client Portrait', 'testimonials')->aside(),
        ];
    }
}
