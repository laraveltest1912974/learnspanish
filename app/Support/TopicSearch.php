<?php

namespace App\Support;

use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Illuminate\Support\Collection;
use Normalizer;

/**
 * Searches topic names and words by their Spanish text and their Serbian or English
 * translation. Case, stress marks, written accents, ñ and Serbian diacritics are ignored.
 */
class TopicSearch
{
    public const MIN_LENGTH = 2;

    public const MAX_WORDS = 60;

    /**
     * Lower-case the text and drop stress marks and diacritics, so "canción" matches
     * "cancion" and "pozoriste" matches "pozorište".
     */
    public static function normalize(string $text): string
    {
        $lowered = mb_strtolower($text);
        $decomposed = Normalizer::normalize($lowered, Normalizer::FORM_D);
        $stripped = preg_replace('/\p{Mn}+/u', '', $decomposed === false ? $lowered : $decomposed);
        $collapsed = preg_replace('/\s+/u', ' ', strtr((string) $stripped, ['đ' => 'd']));

        return trim((string) $collapsed);
    }

    /**
     * @return array{
     *     topics: Collection<int, Topic>,
     *     words: Collection<int, array{word: object, topic: Topic}>,
     *     totalWords: int,
     * }
     */
    public function search(User $user, string $query): array
    {
        $needle = self::normalize($query);

        $topics = Topic::query()->withProgressFor($user)->orderBy('position')->get();
        $topicsById = $topics->keyBy('id');

        $matchedTopics = $topics
            ->filter(fn (Topic $topic): bool => str_contains(
                self::normalize("{$topic->name_es} {$topic->name_sr} {$topic->name_en}"),
                $needle,
            ))
            ->values();

        $matches = Word::query()
            ->toBase()
            ->orderBy('topic_id')
            ->orderBy('position')
            ->get(['id', 'topic_id', 'spanish', 'serbian', 'english'])
            ->map(fn (object $word): array => [
                'word' => $word,
                'topic' => $topicsById->get($word->topic_id),
                'score' => $this->score($needle, [$word->spanish, $word->serbian, $word->english]),
            ])
            ->filter(fn (array $match): bool => $match['score'] !== null && $match['topic'] !== null)
            ->sortBy('score')
            ->values();

        return [
            'topics' => $matchedTopics,
            'words' => $matches->take(self::MAX_WORDS)->map(fn (array $match): array => [
                'word' => $match['word'],
                'topic' => $match['topic'],
            ])->values(),
            'totalWords' => $matches->count(),
        ];
    }

    /**
     * Lower is better: 0 exact, 1 starts with, 2 a word starts with, 3 contains.
     *
     * @param  list<string|null>  $fields
     */
    private function score(string $needle, array $fields): ?int
    {
        $best = null;

        foreach ($fields as $field) {
            if (blank($field)) {
                continue;
            }

            $text = self::normalize($field);

            $score = match (true) {
                $text === $needle => 0,
                str_starts_with($text, $needle) => 1,
                str_contains(' '.$text, ' '.$needle) => 2,
                str_contains($text, $needle) => 3,
                default => null,
            };

            if ($score !== null && ($best === null || $score < $best)) {
                $best = $score;
            }
        }

        return $best;
    }
}
