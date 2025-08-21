<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TranslationKey>
 */
class TranslationKeyFactory extends Factory
{
    public function definition(): array
    {
        $tags = ['mobile', 'desktop', 'web', 'common'];
        $randomTags = $this->faker->randomElements($tags, $this->faker->numberBetween(1, 3));

        return [
            'key' => 'app.' . $this->faker->unique()->slug(3),
            'tags' => $randomTags,
        ];
    }
}
