<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Support\TopicLayout;
use App\Support\UserProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show every topic with the user's progress and a suggestion what to continue with.
     */
    public function __invoke(Request $request, UserProgress $progress): View
    {
        $user = $request->user();

        $topics = Topic::query()->withProgressFor($user)->orderBy('position')->get();

        $isUnfinished = fn (Topic $topic): bool => $topic->learned_words_count < $topic->words_count;

        $continueTopic = $topics->first(fn (Topic $topic): bool => $topic->learned_words_count > 0 && $isUnfinished($topic))
            ?? $topics->first($isUnfinished);

        $layout = TopicLayout::resolve($request);

        return view('dashboard', [
            'topics' => TopicLayout::present($topics, $layout, $request),
            'layout' => $layout,
            'continueTopic' => $continueTopic,
            'summary' => $progress->summary($user),
        ]);
    }
}
