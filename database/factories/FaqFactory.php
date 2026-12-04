<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FaqFactory extends Factory
{
    public function definition(): array
    {
        return [
            'question' => ['ar' => 'سؤال تجريبي؟', 'en' => 'Sample question?'],
            'answer' => ['ar' => 'إجابة تجريبية.', 'en' => 'Sample answer.'],
            'placement' => 'services',
            'is_active' => true,
            'sort' => 0,
        ];
    }
}
