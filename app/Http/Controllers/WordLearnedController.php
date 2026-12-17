<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WordLearnedController extends Controller
{
    /**
     * Mark the word as learned for the current user.
     */
    public function store(Request $request, Word $word): JsonResponse|RedirectResponse
    {
        $request->user()->learnedWords()->syncWithoutDetaching([$word->id]);

        return $this->respond($request, learned: true);
    }

    /**
     * Remove the word from the current user's learned words.
     */
    public function destroy(Request $request, Word $word): JsonResponse|RedirectResponse
    {
        $request->user()->learnedWords()->detach($word->id);

        return $this->respond($request, learned: false);
    }

    private function respond(Request $request, bool $learned): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['learned' => $learned])
            : back();
    }
}
