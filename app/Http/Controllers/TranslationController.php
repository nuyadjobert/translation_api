<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TranslationController extends Controller
{
    public function translate(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'source' => 'nullable|string',
            'target' => 'required|string',
        ]);

        $source = $request->source ?? 'en';
        $target = $request->target;

        $response = Http::get('https://api.mymemory.translated.net/get', [
            'q' => $request->text,
            'langpair' => $source . '|' . $target
        ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Translation failed',
                'details' => $response->body()
            ], 500);
        }

        $data = $response->json();

        return response()->json([
            'translatedText' => $data['responseData']['translatedText'] ?? null
        ]);
    }
}