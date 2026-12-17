<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WordLearnedTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_mark_a_word(): void
    {
        $word = Word::factory()->create();

        $this->putJson(route('words.learned.store', $word))->assertUnauthorized();
        $this->deleteJson(route('words.learned.destroy', $word))->assertUnauthorized();

        $this->assertDatabaseCount('user_word', 0);
    }

    public function test_user_marks_a_word_as_learned_only_for_themselves(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $word = Word::factory()->create();

        $this->actingAs($user)
            ->putJson(route('words.learned.store', $word))
            ->assertOk()
            ->assertExactJson(['learned' => true]);

        $this->assertTrue($user->learnedWords()->whereKey($word->id)->exists());
        $this->assertFalse($otherUser->learnedWords()->whereKey($word->id)->exists());
    }

    public function test_marking_the_same_word_twice_keeps_one_record(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->create();

        $this->actingAs($user)->putJson(route('words.learned.store', $word))->assertOk();
        $this->actingAs($user)->putJson(route('words.learned.store', $word))->assertOk();

        $this->assertDatabaseCount('user_word', 1);
    }

    public function test_user_unmarks_a_word_without_touching_other_users(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $word = Word::factory()->create();
        $user->learnedWords()->attach($word);
        $otherUser->learnedWords()->attach($word);

        $this->actingAs($user)
            ->deleteJson(route('words.learned.destroy', $word))
            ->assertOk()
            ->assertExactJson(['learned' => false]);

        $this->assertFalse($user->learnedWords()->whereKey($word->id)->exists());
        $this->assertTrue($otherUser->learnedWords()->whereKey($word->id)->exists());
    }

    public function test_form_request_redirects_back(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->create();
        $user->learnedWords()->attach($word);

        $this->actingAs($user)
            ->from(route('vocabulary.index'))
            ->delete(route('words.learned.destroy', $word))
            ->assertRedirect(route('vocabulary.index'));

        $this->assertDatabaseCount('user_word', 0);
    }
}
