<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Generator as Faker;

class TranslationSeeder extends Seeder
{
    private Faker $faker;

    public function __construct()
    {
        $this->faker = app(Faker::class);
    }

    public function run(): void
    {
        $this->command->info('Populating languages...');
        $languages = [
            ['code' => 'en', 'name' => 'English'],
            ['code' => 'fr', 'name' => 'French'],
            ['code' => 'es', 'name' => 'Spanish'],
        ];
        Language::insert($languages);

        $this->command->info('Populating translation keys and translations (100k+ records)...');

        // Define a manageable batch size
        $batchSize = 500;
        $totalRecords = 100000;
        $languages = Language::all();

        for ($i = 0; $i < $totalRecords / $batchSize; $i++) {
            $this->command->info("Processing batch " . ($i + 1) . " of " . ($totalRecords / $batchSize));

            // Generate data in memory-efficient way
            $translationKeysData = TranslationKey::factory()->count($batchSize)->make()->toArray();
            $translationsData = [];

            // Convert tags array to JSON string for bulk insertion
            foreach ($translationKeysData as &$key) {
                $key['tags'] = json_encode($key['tags']);
            }
            unset($key);

            // Use a transaction for atomic insertion
            DB::transaction(function () use (&$translationsData, $translationKeysData, $languages) {
                TranslationKey::insert($translationKeysData);

                $insertedKeys = TranslationKey::orderBy('id', 'desc')->take(count($translationKeysData))->get()->reverse();

                foreach ($insertedKeys as $translationKey) {
                    foreach ($languages as $language) {
                        $translationsData[] = [
                            'language_id' => $language->id,
                            'translation_key_id' => $translationKey->id,
                            'content' => $this->generateRandomTranslation($language->code, $translationKey->key),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
                Translation::insert($translationsData);
            });

            // Clear data from memory for the next loop
            unset($translationKeysData);
            unset($translationsData);

            // Give the database a moment to breathe
            usleep(1000);
        }
        $this->command->info("Seeding completed successfully.");
    }

    private function generateRandomTranslation(string $locale, string $key): string
    {
        return "[$locale] " . str_replace('.', ' ', $key) . " content " . $this->faker->text(50);
    }
}
