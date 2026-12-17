<?php

namespace App\Http\Controllers;

use App\Models\ExampleSentence;
use App\Models\Topic;
use App\Models\Word;
use App\Support\TopicLayout;
use App\Support\TopicSearch;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TopicController extends Controller
{
    /**
     * List all topics with the user's progress, or the topics and words matching ?q=.
     */
    public function index(Request $request, TopicSearch $search): View
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:50']]);
        $query = trim((string) ($validated['q'] ?? ''));
        $isSearching = $query !== '';
        $isTooShort = $isSearching && mb_strlen($query) < TopicSearch::MIN_LENGTH;

        $layout = TopicLayout::resolve($request);
        $topics = $isSearching ? collect() : Topic::query()->withProgressFor($request->user())->orderBy('position')->get();

        return view('topics.index', [
            'query' => $query,
            'isSearching' => $isSearching,
            'isTooShort' => $isTooShort,
            'results' => $isSearching && ! $isTooShort ? $search->search($request->user(), $query) : null,
            'layout' => $layout,
            'topics' => TopicLayout::present($topics, $layout, $request),
        ]);
    }

    /**
     * Show one topic: its words, flashcards and quiz.
     */
    public function show(Request $request, Topic $topic): View
    {
        $topic->load(['words.exampleSentences', 'story']);

        $learnedWordIds = $request->user()->learnedWords()
            ->where('topic_id', $topic->id)
            ->pluck('words.id')
            ->all();

        $words = $topic->words->map(fn (Word $word): array => [
            'id' => $word->id,
            'es' => $word->spanish,
            'tr' => $word->translation(),
            'examples' => $word->exampleSentences
                ->map(fn (ExampleSentence $example): array => ['es' => $example->spanish, 'tr' => $example->translation()])
                ->all(),
            'learned' => in_array($word->id, $learnedWordIds, true),
        ])->all();

        return view('topics.show', [
            'topic' => $topic,
            'pageConfig' => [
                'words' => $words,
                'learnedUrl' => route('words.learned.store', ['word' => '__ID__']),
                'csrf' => csrf_token(),
            ],
        ]);
    }
}
