<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Support\Localized;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    /**
     * List all stories, one per topic.
     */
    public function index(Request $request): View
    {
        return view('stories.index', [
            'stories' => Story::with('topic')->get()->sortBy('topic.position')->values(),
            'readStoryIds' => $request->user()->readStories()->pluck('stories.id')->all(),
        ]);
    }

    /**
     * Show the story reader with a translation for every word.
     */
    public function show(Request $request, Story $story): View
    {
        $user = $request->user();

        $learnedWordIds = $user->learnedWords()->where('topic_id', $story->topic_id)->pluck('words.id')->all();

        return view('stories.show', [
            'story' => $story->load('topic'),
            'tokens' => $this->displayTokens($story, $learnedWordIds),
            'isRead' => $user->readStories()->whereKey($story->id)->exists(),
        ]);
    }

    /**
     * Add the tooltip text and CSS class to every translated token.
     *
     * @param  list<int>  $learnedWordIds
     * @return list<array{t: string, tooltip?: string, class?: string}>
     */
    private function displayTokens(Story $story, array $learnedWordIds): array
    {
        return array_map(function (array $token) use ($learnedWordIds): array {
            if (! isset($token['sr'])) {
                return ['t' => $token['t']];
            }

            $class = 'tok';

            if (isset($token['word_id'])) {
                $class .= in_array($token['word_id'], $learnedWordIds, true) ? ' tok-learned' : ' tok-vocab';
            }

            return [
                't' => $token['t'],
                'tooltip' => Localized::pick($token['sr'], $token['en'] ?? null).(isset($token['lemma']) ? " ({$token['lemma']})" : ''),
                'class' => $class,
            ];
        }, $story->tokens);
    }
}
