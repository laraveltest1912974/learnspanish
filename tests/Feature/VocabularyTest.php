<?php

namespace Tests\Feature;

use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VocabularyTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('vocabulary.index'))->assertRedirect(route('login'));
    }

    public function test_user_sees_only_their_own_learned_words(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $topic = Topic::factory()->create();

        $mine = Word::factory()->for($topic)->create(['spanish' => 'cuchara']);
        $notLearned = Word::factory()->for($topic)->create(['spanish' => 'tenedor']);
        $theirs = Word::factory()->create(['spanish' => 'tienda']);

        $user->learnedWords()->attach($mine);
        $otherUser->learnedWords()->attach($theirs);

        $this->actingAs($user)
            ->get(route('vocabulary.index'))
            ->assertOk()
            ->assertSee('cuchara')
            ->assertDontSee('tenedor')
            ->assertDontSee('tienda');
    }

    public function test_empty_state_is_shown_without_learned_words(): void
    {
        Word::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('vocabulary.index'))
            ->assertOk()
            ->assertSee('Još nema naučenih pojmova');
    }
}
