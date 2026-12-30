<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Tour> */
class TourFactory extends Factory
{
    protected $model = Tour::class;

    public function definition(): array
    {
        $days = fake()->numberBetween(4, 12);

        return [
            'destination_id' => Destination::factory(),
            'tour_category_id' => TourCategoryFactory::new(),
            'title' => ucfirst(fake()->unique()->words(4, true)).' Signature Journey',
            'country' => fake()->country(),
            'short_description' => fake()->sentence(18),
            'description' => fake()->paragraphs(3, true),
            'price' => fake()->randomFloat(2, 1200, 6800),
            'currency' => 'USD',
            'discount_price' => null,
            'duration' => "{$days} Days / ".($days - 1).' Nights',
            'days' => $days,
            'nights' => $days - 1,
            'accommodation' => '5-star luxury hotels & curated lodges',
            'inclusions' => ['Return airport transfers', 'Daily breakfast', 'Guided excursions'],
            'exclusions' => ['International flights', 'Personal travel insurance'],
            'faqs' => [
                ['question' => 'Is visa assistance available?', 'answer' => 'Yes, our visa desk assists with documentation.'],
            ],
            'max_travellers' => 16,
            'is_featured' => false,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
