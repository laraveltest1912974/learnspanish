<?php

namespace Tests\Feature;

use App\Models\ExampleSentence;
use App\Models\Story;
use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_topic_has_enough_words_examples_a_thumbnail_and_a_story(): void
    {
        $this->seed(ContentSeeder::class);

        $topics = Topic::with(['words.exampleSentences', 'story'])->get();

        $this->assertNotEmpty($topics);

        foreach ($topics as $topic) {
            $this->assertGreaterThanOrEqual(45, $topic->words->count(), "Topic {$topic->slug} has too few words.");
            $this->assertFileExists(public_path($topic->thumbnail));
            $this->assertNotNull($topic->story, "Topic {$topic->slug} has no story.");

            foreach ($topic->words as $word) {
                $this->assertCount(1, $word->exampleSentences, "Word {$word->spanish} has no example.");
                $this->assertMatchesRegularExpression('/\p{Latin}/u', $word->spanish);
                $this->assertDoesNotMatchRegularExpression('/\p{Cyrillic}/u', $word->serbian);
                $this->assertDoesNotMatchRegularExpression('/\p{Cyrillic}/u', $word->exampleSentences[0]->serbian);
            }
        }
    }

    public function test_every_story_word_is_translated_and_stories_use_the_topic_vocabulary(): void
    {
        $this->seed(ContentSeeder::class);

        foreach (Story::with('topic')->get() as $story) {
            $linkedWordIds = [];

            foreach ($story->tokens as $token) {
                if (! isset($token['sr'])) {
                    $this->assertDoesNotMatchRegularExpression(
                        '/\p{L}/u',
                        $token['t'],
                        "Story {$story->topic->slug} has an untranslated word in \"{$token['t']}\".",
                    );

                    continue;
                }

                $this->assertNotSame('', $token['sr']);

                if (isset($token['word_id'])) {
                    $linkedWordIds[] = $token['word_id'];
                }
            }

            $this->assertGreaterThanOrEqual(12, count(array_unique($linkedWordIds)), "Story {$story->topic->slug} uses too few vocabulary words.");
            $this->assertSame(
                count(array_unique($linkedWordIds)),
                Word::where('topic_id', $story->topic_id)->whereIn('id', $linkedWordIds)->count(),
            );
        }
    }

    public function test_topics_with_an_english_file_are_fully_translated(): void
    {
        $this->seed(ContentSeeder::class);

        $topics = Topic::whereNotNull('name_en')->with(['words.exampleSentences', 'story'])->get();

        foreach ($topics as $topic) {
            $this->assertNotEmpty($topic->description_en, "Topic {$topic->slug} has no English description.");
            $this->assertNotEmpty($topic->story->title_en, "Story {$topic->slug} has no English title.");

            foreach ($topic->words as $word) {
                $this->assertNotEmpty($word->english, "Word {$word->spanish} in {$topic->slug} has no English translation.");
                $this->assertDoesNotMatchRegularExpression('/\p{Cyrillic}/u', $word->english);
                $this->assertNotEmpty($word->exampleSentences[0]->english, "Example for {$word->spanish} has no English translation.");
                $this->assertDoesNotMatchRegularExpression('/\p{Cyrillic}/u', $word->exampleSentences[0]->english);
            }

            foreach ($topic->story->tokens as $token) {
                if (isset($token['sr'])) {
                    $this->assertNotEmpty($token['en'] ?? '', "Story {$topic->slug}: \"{$token['t']}\" has no English translation.");
                    $this->assertDoesNotMatchRegularExpression('/\p{Cyrillic}/u', $token['en']);
                }
            }
        }

        $this->addToAssertionCount(1);
    }

    public function test_seeding_again_keeps_rows_and_user_progress(): void
    {
        $this->seed(ContentSeeder::class);

        $user = User::factory()->create();
        $word = Word::firstOrFail();
        $user->learnedWords()->attach($word);

        $counts = [Topic::count(), Word::count(), ExampleSentence::count(), Story::count()];

        $this->seed(ContentSeeder::class);

        $this->assertSame($counts, [Topic::count(), Word::count(), ExampleSentence::count(), Story::count()]);
        $this->assertTrue($user->learnedWords()->whereKey($word->id)->exists());
    }

    public function test_unchanged_topics_are_skipped_and_changed_ones_are_reloaded(): void
    {
        $this->seed(ContentSeeder::class);

        $changedTopic = Topic::orderBy('position')->firstOrFail();
        $changedTopic->update(['content_hash' => 'outdated', 'name_sr' => 'Staro ime']);
        $untouchedExampleId = ExampleSentence::max('id');

        $this->seed(ContentSeeder::class);

        $this->assertNotSame('Staro ime', $changedTopic->fresh()->name_sr);
        $this->assertNotSame('outdated', $changedTopic->fresh()->content_hash);
        $this->assertTrue(ExampleSentence::whereKey($untouchedExampleId)->exists(), 'An unchanged topic was reloaded.');
    }
}
