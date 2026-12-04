<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookingRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => 'general',
            'name' => 'عميلة تجريبية',
            'phone' => '+9665'.fake()->numerify('########'),
            'services' => [['id' => 1, 'name' => ['ar' => 'حمّام شامة', 'en' => 'Shamh Hammam']]],
            'day' => 'الخميس',
            'time' => 'مساءً',
            'locale' => 'ar',
            'source_page' => 'home',
            'status' => 'new',
        ];
    }

    public function bride(): static
    {
        return $this->state(['type' => 'bride', 'services' => null, 'wedding_date' => now()->addMonth(), 'guests' => '١ – ٢', 'source_page' => 'bride']);
    }
}
