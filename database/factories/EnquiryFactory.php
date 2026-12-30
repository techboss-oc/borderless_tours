<?php

namespace Database\Factories;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Enquiry> */
class EnquiryFactory extends Factory
{
    protected $model = Enquiry::class;

    public function definition(): array
    {
        return [
            'type' => 'tour',
            'tour_id' => null,
            'private_transfer_id' => null,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+234 701 444 1488',
            'travel_date' => now()->addMonths(2)->toDateString(),
            'travellers' => 2,
            'message' => fake()->sentence(14),
            'status' => 'new',
            'admin_notes' => null,
            'ip' => '127.0.0.1',
        ];
    }
}
