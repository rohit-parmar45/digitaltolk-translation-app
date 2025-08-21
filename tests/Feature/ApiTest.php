<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Language;
use App\Models\TranslationKey;
use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class ApiTest extends TestCase
{
    // Use the RefreshDatabase trait to reset the database before each test.
    use RefreshDatabase;

    // A property to hold the authenticated user and their token.
    protected $user;
    protected $token;

    /**
     * Set up the test environment.
     * This method runs before every test method in this class.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Create and authenticate a user once for all tests in this class.
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;

        // Ensure a language exists for the tests that require it.
        Language::firstOrCreate(['code' => 'en', 'name' => 'English']);
    }

    /**
     * Test that a translation can be deleted.
     *
     * @return void
     */
    public function test_it_can_delete_a_translation(): void
    {
        // First, create the translation data we're going to delete.
        $translationKey = TranslationKey::factory()->create();
        $translation = Translation::factory()->create([
            'translation_key_id' => $translationKey->id,
            'language_id' => Language::where('code', 'en')->first()->id
        ]);

        // Send a DELETE request with the authentication token in the headers.
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->deleteJson("/api/translations/{$translation->id}");

        // Assert that the response status is 204 (No Content).
        $response->assertStatus(204);

        // Assert that the translation was deleted from the database.
        $this->assertDatabaseMissing('translations', [
            'id' => $translation->id
        ]);
    }

    /**
     * Test the performance of the export endpoint.
     *
     * @return void
     */
    public function test_export_endpoint_is_performant_with_large_dataset(): void
    {
        // Create a large number of translations for this test.
        TranslationKey::factory()->count(1000)->create()->each(function ($translationKey) {
            Translation::factory()->create([
                'translation_key_id' => $translationKey->id,
                'language_id' => Language::where('code', 'en')->first()->id,
                'content' => 'test content'
            ]);
        });

        $startTime = microtime(true);

        // Send a GET request with the authentication token in the headers.
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/translations/export/en');

        $endTime = microtime(true);

        $duration = ($endTime - $startTime) * 1000; // in milliseconds

        $response->assertStatus(200)
                 ->assertHeader('Content-Type', 'application/json');

        // Assert that the response time is less than 500ms
        $this->assertLessThan(500, $duration);
    }
}
