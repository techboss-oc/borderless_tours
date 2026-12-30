<?php

namespace Database\Factories;

use App\Models\TourCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TourCategory> */
class TourCategoryFactory extends Factory
{
    protected $model = TourCategory::class;

    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->words(2, true)).' Escapes',
            'icon' => 'compass',
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraph(),
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
