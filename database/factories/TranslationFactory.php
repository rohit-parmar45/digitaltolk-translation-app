<?php

namespace Database\Factories;

use App\Models\Language;
use App\Models\TranslationKey;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Translation>
 */
class TranslationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'language_id' => Language::factory(),
            'translation_key_id' => TranslationKey::factory(),
            'content' => $this->faker->sentence(),
        ];
    }
}
