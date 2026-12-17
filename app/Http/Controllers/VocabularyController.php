<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VocabularyController extends Controller
{
    /**
     * Show every word the user has learned, grouped by topic.
     */
    public function index(Request $request): View
    {
        $isLearnedByUser = fn (Builder|HasMany $words) => $words->whereHas(
            'learners',
            fn (Builder $learners) => $learners->whereKey($request->user()->getKey()),
        );

        return view('vocabulary.index', [
            'topics' => Topic::query()
                ->whereHas('words', $isLearnedByUser)
                ->with(['words' => $isLearnedByUser, 'words.exampleSentences'])
                ->orderBy('position')
                ->get(),
        ]);
    }
}
