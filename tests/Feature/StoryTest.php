<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_see_stories(): void
    {
        $story = Story::factory()->create();

        $this->get(route('stories.index'))->assertRedirect(route('login'));
        $this->get(route('stories.show', $story))->assertRedirect(route('login'));
        $this->put(route('stories.read.store', $story))->assertRedirect(route('login'));
    }

    public function test_index_shows_which_stories_the_user_has_read(): void
    {
        $user = User::factory()->create();
        $readStory = Story::factory()->create();
        $newStory = Story::factory()->create();
        $user->readStories()->attach($readStory);

        $this->actingAs($user)
            ->get(route('stories.index'))
            ->assertOk()
            ->assertSee($readStory->title_es)
            ->assertSee($newStory->title_es)
            ->assertViewHas('readStoryIds', [$readStory->id]);
    }

    public function test_reader_prints_every_word_with_its_translation(): void
    {
        $user = User::factory()->create();
        $topic = Topic::factory()->create();
        $learnedWord = Word::factory()->for($topic)->create();
        $newWord = Word::factory()->for($topic)->create();
        $user->learnedWords()->attach($learnedWord);

        $story = Story::factory()->for($topic)->create([
            'tokens' => [
                ['t' => 'Mamá', 'sr' => 'mama'],
                ['t' => ' '],
                ['t' => 'en', 'sr' => 'u'],
                ['t' => ' '],
                ['t' => 'cocinas', 'sr' => 'kuhinji', 'lemma' => 'cocina', 'word_id' => $newWord->id],
                ['t' => ' — '],
                ['t' => 'tetera', 'sr' => 'čajnik', 'word_id' => $learnedWord->id],
                ['t' => '.'],
            ],
        ]);

        $this->actingAs($user)
            ->get(route('stories.show', $story))
            ->assertOk()
            ->assertSee('data-sr="mama" class="tok">Mamá</span> <span', false)
            ->assertSee('data-sr="kuhinji (cocina)" class="tok tok-vocab">cocinas</span> — <span', false)
            ->assertSee('data-sr="čajnik" class="tok tok-learned">tetera</span>.', false);
    }

    public function test_user_marks_a_story_as_read_and_unread(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $story = Story::factory()->create();

        $this->actingAs($user)
            ->from(route('stories.show', $story))
            ->put(route('stories.read.store', $story))
            ->assertRedirect(route('stories.show', $story));

        $this->assertTrue($user->readStories()->whereKey($story->id)->exists());
        $this->assertFalse($otherUser->readStories()->whereKey($story->id)->exists());

        $this->actingAs($user)->delete(route('stories.read.destroy', $story))->assertRedirect();

        $this->assertFalse($user->readStories()->whereKey($story->id)->exists());
    }
}
