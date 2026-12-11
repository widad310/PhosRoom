<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TranslationController extends Controller
{
    /**
     * Translate an array of texts to a target language using an external AI translation API (DeepL).
     */
    public function translate(Request $request)
    {
        $validated = $request->validate([
            'target' => 'required|string|min:2|max:5',
            'texts' => 'required|array|min:1',
            'texts.*' => 'required|string',
        ]);

        $target = strtoupper($validated['target']);
        $texts = $validated['texts'];

        $deeplKey = env('DEEPL_API_KEY');
        if (!$deeplKey) {
            return response()->json([
                'provider' => 'none',
                'translations' => $texts,
                'note' => 'DEEPL_API_KEY not configured; returning originals.'
            ]);
        }

        try {
            $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => 'DeepL-Auth-Key ' . $deeplKey,
                ])
                ->post('https://api-free.deepl.com/v2/translate', array_merge([
                    'target_lang' => $target,
                ], $this->buildTextParams($texts)));

            if (!$response->successful()) {
                Log::warning('DeepL translate failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return response()->json([
                    'provider' => 'deepl',
                    'translations' => $texts,
                    'note' => 'Translation API error; returning originals.'
                ], 200);
            }

            $data = $response->json();
            $translated = [];
            if (isset($data['translations']) && is_array($data['translations'])) {
                foreach ($data['translations'] as $item) {
                    $translated[] = $item['text'] ?? '';
                }
            }

            if (count($translated) !== count($texts)) {
                // Fallback if counts mismatch
                $translated = $texts;
            }

            return response()->json([
                'provider' => 'deepl',
                'translations' => $translated,
            ]);
        } catch (\Throwable $e) {
            Log::error('DeepL translate exception', ['error' => $e->getMessage()]);
            return response()->json([
                'provider' => 'deepl',
                'translations' => $texts,
                'note' => 'Translation exception; returning originals.'
            ], 200);
        }
    }

    private function buildTextParams(array $texts): array
    {
        // DeepL expects multiple "text" params. We build them explicitly.
        $params = [];
        foreach ($texts as $text) {
            $params['text'][] = $text;
        }
        return $params;
    }
} 