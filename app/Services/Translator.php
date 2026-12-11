<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Translator
{
    public static function translate(string $text, string $targetLocale): string
    {
        $text = trim($text);
        if ($text === '') {
            return $text;
        }

        $deeplKey = env('DEEPL_API_KEY');
        if (!$deeplKey) {
            return $text; // Fallback if no API key
        }

        $target = strtoupper($targetLocale);

        try {
            $response = Http::asForm()
                ->withHeaders(['Authorization' => 'DeepL-Auth-Key ' . $deeplKey])
                ->post('https://api-free.deepl.com/v2/translate', [
                    'target_lang' => $target,
                    'text' => $text,
                ]);

            if (!$response->successful()) {
                Log::warning('Translator: DeepL error', ['status' => $response->status(), 'body' => $response->body()]);
                return $text;
            }

            $data = $response->json();
            return $data['translations'][0]['text'] ?? $text;
        } catch (\Throwable $e) {
            Log::error('Translator: exception', ['error' => $e->getMessage()]);
            return $text;
        }
    }
} 