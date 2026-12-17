<?php

namespace Tests\Feature;

use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_each_topic_with_the_users_own_progress(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $kitchen = Topic::factory()->create(['name_es' => 'Cocina', 'position' => 1]);
        $house = Topic::factory()->create(['name_es' => 'Casa', 'position' => 2]);

        $kitchenWords = Word::factory()->count(4)->for($kitchen)->create();
        $houseWords = Word::factory()->count(2)->for($house)->create();

        $user->learnedWords()->attach($kitchenWords->first());
        $otherUser->learnedWords()->attach($houseWords);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSeeInOrder(['Cocina', 'Casa'])
            ->assertViewHas('topics', function ($topics) use ($kitchen, $house): bool {
                $kitchenRow = $topics->firstWhere('id', $kitchen->id);
                $houseRow = $topics->firstWhere('id', $house->id);

                return $kitchenRow->learned_words_count === 1
                    && $kitchenRow->progressPercent() === 25
                    && $houseRow->learned_words_count === 0
                    && $houseRow->progressPercent() === 0;
            })
            ->assertViewHas('summary', fn (array $summary): bool => $summary['learned_words'] === 1 && $summary['total_words'] === 6);
    }

    public function test_dashboard_suggests_the_started_but_unfinished_topic(): void
    {
        $user = User::factory()->create();

        $untouched = Topic::factory()->create(['position' => 1]);
        Word::factory()->count(2)->for($untouched)->create();

        $started = Topic::factory()->create(['position' => 2]);
        $startedWords = Word::factory()->count(2)->for($started)->create();
        $user->learnedWords()->attach($startedWords->first());

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertViewHas('continueTopic', fn (Topic $topic): bool => $topic->is($started));
    }

    public function test_dashboard_has_nothing_to_continue_when_everything_is_learned(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->create();
        $user->learnedWords()->attach($word);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('continueTopic', null);
    }

    public function test_dashboard_has_a_search_form_that_submits_to_the_topics_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('role="search"', false)
            ->assertSee('action="'.route('topics.index').'"', false)
            ->assertSee('name="q"', false)
            ->assertDontSee('Obriši pretragu');
    }
}
