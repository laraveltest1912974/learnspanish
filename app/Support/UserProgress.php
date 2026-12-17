<?php

namespace App\Support;

use App\Models\Story;
use App\Models\Topic;
use App\Models\User;
use App\Models\Word;

class UserProgress
{
    /**
     * Overall learning numbers for the given user.
     *
     * @return array{learned_words: int, total_words: int, read_stories: int, total_stories: int, total_topics: int, percent: int}
     */
    public function summary(User $user): array
    {
        $totalWords = Word::count();
        $learnedWords = $user->learnedWords()->count();

        return [
            'learned_words' => $learnedWords,
            'total_words' => $totalWords,
            'read_stories' => $user->readStories()->count(),
            'total_stories' => Story::count(),
            'total_topics' => Topic::count(),
            'percent' => $totalWords > 0 ? (int) round($learnedWords / $totalWords * 100) : 0,
        ];
    }
}
