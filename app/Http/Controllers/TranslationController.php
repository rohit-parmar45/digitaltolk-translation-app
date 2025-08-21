<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Resources\TranslationResource;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        $query = Translation::query()->with(['language', 'translationKey']);

        if ($request->filled('key')) {
            $query->whereHas('translationKey', function ($q) use ($request) {
                $q->where('key', 'like', '%' . $request->input('key') . '%');
            });
        }

        if ($request->filled('tags')) {
            $tags = explode(',', $request->input('tags'));
            $query->whereHas('translationKey', function ($q) use ($tags) {
                foreach ($tags as $tag) {
                    $q->whereJsonContains('tags', $tag);
                }
            });
        }

        if ($request->filled('content')) {
            $query->where('content', 'like', '%' . $request->input('content') . '%');
        }

        // Paginate results for efficiency
        $translations = $query->paginate(100);

        return TranslationResource::collection($translations);
    }

    public function show(Translation $translation)
    {
        return new TranslationResource($translation->load(['language', 'translationKey']));
    }

    public function store(StoreTranslationRequest $request)
    {
        $validated = $request->validated();

        // Find or create the TranslationKey
        $translationKey = TranslationKey::firstOrCreate(
            ['key' => $validated['key']],
            ['tags' => $validated['tags'] ?? []]
        );

        // Find the Language
        $language = Language::where('code', $validated['language_code'])->first();

        // Create or update the Translation
        $translation = Translation::updateOrCreate(
            [
                'language_id' => $language->id,
                'translation_key_id' => $translationKey->id,
            ],
            ['content' => $validated['content']]
        );

        return (new TranslationResource($translation->load(['language', 'translationKey'])))->response()->setStatusCode(201);
    }

    public function update(StoreTranslationRequest $request, Translation $translation)
    {
        $validated = $request->validated();

        // Update the Translation content
        $translation->update(['content' => $validated['content']]);

        // Update the TranslationKey tags if provided
        $translationKey = $translation->translationKey;
        if (isset($validated['tags'])) {
            $translationKey->update(['tags' => $validated['tags']]);
        }

        return new TranslationResource($translation->load(['language', 'translationKey']));
    }

    public function destroy(Translation $translation)
    {
        $translation->delete();

        return response()->json(null, 204);
    }

    public function export(Request $request, string $locale)
    {
        // Find the language by its code
        $language = Language::where('code', $locale)->firstOrFail();

        // Use a cursor to process records without loading them all into memory
        $translations = Translation::where('language_id', $language->id)
            ->with('translationKey')
            ->cursor();

        $callback = function () use ($translations) {
            $json = [];

            foreach ($translations as $translation) {
                // Use dot notation to group keys
                data_set($json, $translation->translationKey->key, $translation->content);
            }

            echo json_encode($json, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        };

        // Stream the response to the client to avoid memory issues
        return new StreamedResponse($callback, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="translations-' . $locale . '.json"',
        ]);
    }
}
