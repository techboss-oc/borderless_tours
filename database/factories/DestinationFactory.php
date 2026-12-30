<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Destination> */
class DestinationFactory extends Factory
{
    protected $model = Destination::class;

    public function definition(): array
    {
        return [
            'region_id' => RegionFactory::new(),
            'name' => fake()->unique()->city(),
            'country' => fake()->country(),
            'tagline' => fake()->sentence(6),
            'short_description' => fake()->sentence(16),
            'description' => fake()->paragraphs(3, true),
            'highlights' => ['Guided cultural tours', 'Luxury boutique stays', 'Private airport transfers'],
            'best_time' => 'April to October',
            'is_featured' => false,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
