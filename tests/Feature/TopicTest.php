<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopicTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_see_topics(): void
    {
        $topic = Topic::factory()->create();

        $this->get(route('topics.index'))->assertRedirect(route('login'));
        $this->get(route('topics.show', $topic))->assertRedirect(route('login'));
    }

    public function test_index_lists_topics_in_their_order(): void
    {
        Topic::factory()->create(['name_sr' => 'Druga', 'position' => 2]);
        Topic::factory()->create(['name_sr' => 'Prva', 'position' => 1]);

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index'))
            ->assertOk()
            ->assertSeeInOrder(['Prva', 'Druga']);
    }

    public function test_show_passes_words_with_examples_and_learned_state(): void
    {
        $user = User::factory()->create();
        $topic = Topic::factory()->create();
        Story::factory()->for($topic)->create();

        $learned = Word::factory()->for($topic)->create(['spanish' => 'tetera', 'serbian' => 'čajnik', 'position' => 1]);
        $learned->exampleSentences()->create(['spanish' => 'La tetera hierve.', 'serbian' => 'Čajnik ključa.']);
        $unlearned = Word::factory()->for($topic)->create(['position' => 2]);
        $user->learnedWords()->attach($learned);

        $this->actingAs($user)
            ->get(route('topics.show', $topic))
            ->assertOk()
            ->assertSee($topic->name_es)
            ->assertViewHas('pageConfig', function (array $config) use ($learned, $unlearned): bool {
                return $config['words'][0] === [
                    'id' => $learned->id,
                    'es' => 'tetera',
                    'tr' => 'čajnik',
                    'examples' => [['es' => 'La tetera hierve.', 'tr' => 'Čajnik ključa.']],
                    'learned' => true,
                ]
                    && $config['words'][1]['id'] === $unlearned->id
                    && $config['words'][1]['learned'] === false;
            });
    }

    public function test_flashcards_offer_pronunciation_controls(): void
    {
        $topic = Topic::factory()->create();
        Word::factory()->for($topic)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('topics.show', $topic))
            ->assertOk()
            ->assertSee('Automatski pusti zvuk')
            ->assertSee('Sporije')
            ->assertSee('Rečenica')
            ->assertSee('nema španski glas');
    }

    public function test_show_returns_404_for_unknown_topic(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/topics/ne-postoji')
            ->assertNotFound();
    }
}
