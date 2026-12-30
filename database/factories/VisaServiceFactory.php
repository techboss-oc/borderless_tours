<?php

namespace Database\Factories;

use App\Models\VisaService;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<VisaService> */
class VisaServiceFactory extends Factory
{
    protected $model = VisaService::class;

    public function definition(): array
    {
        $country = fake()->country();

        return [
            'title' => $country.' Tourist Visa Assistance',
            'country' => $country,
            'category' => 'Tourist Visa',
            'short_description' => fake()->sentence(15),
            'description' => fake()->paragraphs(2, true),
            'requirements' => ['Valid international passport (6+ months)', 'Passport photographs'],
            'documents' => ['Bank statement', 'Employment introduction letter'],
            'processing_info' => 'Standard embassy processing timelines apply; issuance is decided solely by immigration authorities.',
            'price' => 250,
            'currency' => 'USD',
            'price_note' => 'Service & advisory fee',
            'is_uae_deal' => false,
            'is_featured' => false,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
