<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslationsController extends Controller
{
    private static array $langMap = [
        'en' => 'en',
        'ht' => 'ht',  // Haitian Creole
        'es' => 'es',
        'fr' => 'fr',
        'de' => 'de',
    ];

    public function translate(Request $request): JsonResponse
    {
        $request->validate([
            'text' => 'required|string|max:5000',
            'targetLang' => 'required|string|in:en,ht,es,fr,de',
        ]);

        $text = $request->input('text');
        $target = self::$langMap[$request->input('targetLang')];

        if ($target === 'en') {
            return response()->json(['translatedText' => $text]);
        }

        try {
            $tr = new GoogleTranslate($target);
            $tr->setSource('en');
            $translated = $tr->translate($text);

            return response()->json(['translatedText' => $translated ?: $text]);
        } catch (\Throwable $e) {
            return response()->json(['translatedText' => $text], 200);
        }
    }
}
