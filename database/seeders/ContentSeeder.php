<?php

namespace Database\Seeders;

use App\Models\Topic;
use App\Support\StoryMarkupParser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ContentSeeder extends Seeder
{
    /**
     * Load topics, words, example sentences and stories from database/data/topics.
     *
     * Every topic file may have an English companion in database/data/topics/en with the
     * same file name. Safe to run repeatedly, in production on every start of the container:
     * a topic whose files have not changed is skipped, changed topics are updated in place,
     * so user progress is kept.
     */
    public function run(StoryMarkupParser $parser): void
    {
        $files = glob(database_path('data/topics/*.json')) ?: [];
        sort($files, SORT_NATURAL);

        foreach ($files as $index => $file) {
            $contents = (string) file_get_contents($file);
            $englishFile = dirname($file).'/en/'.basename($file);
            $englishContents = is_file($englishFile) ? (string) file_get_contents($englishFile) : '';
            $position = $index + 1;
            $contentHash = sha1($position.'|'.$contents.'|'.$englishContents);

            /** @var array{slug: string, name_es: string, name_sr: string, description: string, words: list<array{0: string, 1: string, 2: string, 3: string}>, story: array{title_es: string, title_sr: string, text: string}} $data */
            $data = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);

            /** @var array{name: string, description: string, words: list<array{0: string, 1: string}>, story: array{title: string, text: string}}|null $english */
            $english = $englishContents !== '' ? json_decode($englishContents, true, flags: JSON_THROW_ON_ERROR) : null;

            if (Topic::where('slug', $data['slug'])->value('content_hash') === $contentHash) {
                continue;
            }

            if ($english !== null && count($english['words']) !== count($data['words'])) {
                throw new RuntimeException("English file for {$data['slug']} has a different number of words.");
            }

            DB::transaction(function () use ($data, $english, $position, $contentHash, $parser): void {
                $topic = Topic::updateOrCreate(['slug' => $data['slug']], [
                    'name_es' => $data['name_es'],
                    'name_sr' => $data['name_sr'],
                    'name_en' => $english['name'] ?? null,
                    'description' => $data['description'],
                    'description_en' => $english['description'] ?? null,
                    'thumbnail' => "images/topics/{$data['slug']}.svg",
                    'position' => $position,
                ]);

                $wordIdsByLemma = [];

                foreach ($data['words'] as $wordIndex => [$spanish, $serbian, $exampleSpanish, $exampleSerbian]) {
                    $word = $topic->words()->updateOrCreate(['spanish' => $spanish], [
                        'serbian' => $serbian,
                        'english' => $english['words'][$wordIndex][0] ?? null,
                        'position' => $wordIndex + 1,
                    ]);

                    $word->exampleSentences()->delete();
                    $word->exampleSentences()->create([
                        'spanish' => $exampleSpanish,
                        'serbian' => $exampleSerbian,
                        'english' => $english['words'][$wordIndex][1] ?? null,
                    ]);

                    $wordIdsByLemma[StoryMarkupParser::normalize($spanish)] = $word->id;
                }

                $topic->words()->whereNotIn('id', array_values($wordIdsByLemma))->delete();

                $tokens = $parser->parse($data['story']['text'], $wordIdsByLemma);

                if ($english !== null) {
                    $tokens = $this->addEnglish($tokens, $parser->parse($english['story']['text']), $data['slug']);
                }

                $topic->story()->updateOrCreate([], [
                    'title_es' => $data['story']['title_es'],
                    'title_sr' => $data['story']['title_sr'],
                    'title_en' => $english['story']['title'] ?? null,
                    'tokens' => $tokens,
                ]);

                $topic->update(['content_hash' => $contentHash]);
            });
        }
    }

    /**
     * Copy the English translation of every word onto the story tokens.
     *
     * The English markup repeats the Spanish words, so a missing or reordered word is
     * detected instead of silently shifting every translation after it.
     *
     * @param  list<array{t: string, sr?: string, lemma?: string, word_id?: int}>  $tokens
     * @param  list<array{t: string, sr?: string}>  $englishTokens
     * @return list<array{t: string, sr?: string, en?: string, lemma?: string, word_id?: int}>
     */
    private function addEnglish(array $tokens, array $englishTokens, string $slug): array
    {
        $englishWords = array_values(array_filter($englishTokens, fn (array $token): bool => isset($token['sr'])));
        $wordIndex = 0;

        foreach ($tokens as $index => $token) {
            if (! isset($token['sr'])) {
                continue;
            }

            $englishWord = $englishWords[$wordIndex] ?? null;

            if ($englishWord === null || $englishWord['t'] !== $token['t']) {
                $found = $englishWord['t'] ?? 'nothing';

                throw new RuntimeException("English story for {$slug}: expected \"{$token['t']}\" as word ".($wordIndex + 1).", found \"{$found}\".");
            }

            $tokens[$index]['en'] = $englishWord['sr'];
            $wordIndex++;
        }

        if ($wordIndex !== count($englishWords)) {
            throw new RuntimeException("English story for {$slug} has more words than the Serbian one.");
        }

        return $tokens;
    }
}
