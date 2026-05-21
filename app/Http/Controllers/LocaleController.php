<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'locale' => ['required','string', 'in:' . implode(',', SetLocale::SUPPORTED)],
        ]);

        $locale = $request->string('locale');
        app()->setLocale($locale);
        session(['locale' => $locale]);

        return response()->json(['ok' => true, 'locale' => $locale->toString()])
            ->cookie(SetLocale::COOKIE, $locale->toString(), 60 * 24 * 365);
    }
}
