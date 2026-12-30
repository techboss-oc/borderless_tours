<?php

namespace Database\Factories;

use App\Models\PrivateTransfer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PrivateTransfer> */
class PrivateTransferFactory extends Factory
{
    protected $model = PrivateTransfer::class;

    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->unique()->words(3, true)).' Chauffeur Transfer',
            'vehicle_type' => 'Executive SUV',
            'passenger_capacity' => 4,
            'luggage_capacity' => 4,
            'short_description' => fake()->sentence(14),
            'description' => fake()->paragraphs(2, true),
            'locations' => ['Airport Meet & Greet', 'City Hotel Drop-off'],
            'price' => 150,
            'currency' => 'USD',
            'price_note' => 'Per one-way transfer',
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
