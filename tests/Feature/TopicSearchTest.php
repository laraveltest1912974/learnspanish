<?php

namespace Tests\Feature;

use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use App\Support\TopicSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopicSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_search(): void
    {
        $this->get(route('topics.index', ['q' => 'pozoriste']))->assertRedirect(route('login'));
    }

    public function test_normalize_ignores_case_stress_and_diacritics(): void
    {
        $this->assertSame('cancion', TopicSearch::normalize('Canción'));
        $this->assertSame('abeja', TopicSearch::normalize('Abeja'));
        $this->assertSame('ano', TopicSearch::normalize('Año'));
        $this->assertSame('pozoriste dza', TopicSearch::normalize('  Pozorište   Dža '));
        $this->assertSame('dak', TopicSearch::normalize('Đak'));
    }

    public function test_it_finds_a_word_by_its_spanish_text_without_stress_marks(): void
    {
        $topic = Topic::factory()->create(['name_sr' => 'Kuhinja']);
        Word::factory()->for($topic)->create(['spanish' => 'canción', 'serbian' => 'čajnik']);
        Word::factory()->for($topic)->create(['spanish' => 'mesa', 'serbian' => 'sto']);

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'cancion']))
            ->assertOk()
            ->assertSee('čajnik')
            ->assertDontSee('>sto<', false);
    }

    public function test_it_finds_a_word_by_its_serbian_translation_ignoring_diacritics(): void
    {
        $topic = Topic::factory()->create();
        Word::factory()->for($topic)->create(['spanish' => 'teatro', 'serbian' => 'pozorište']);

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'pozoriste']))
            ->assertOk()
            ->assertSee('teatro')
            ->assertSee(route('topics.show', $topic), false);
    }

    public function test_it_finds_a_topic_by_its_name(): void
    {
        Topic::factory()->create(['name_es' => 'Cocina', 'name_sr' => 'Kuhinja', 'position' => 1]);
        Topic::factory()->create(['name_es' => 'Escuela', 'name_sr' => 'Škola', 'position' => 2]);

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'skola']))
            ->assertOk()
            ->assertSee('Escuela')
            ->assertDontSee('Cocina');
    }

    public function test_exact_matches_come_before_partial_ones(): void
    {
        $topic = Topic::factory()->create();
        Word::factory()->for($topic)->create(['spanish' => 'mansión', 'serbian' => 'velika kuća', 'position' => 1]);
        Word::factory()->for($topic)->create(['spanish' => 'casa', 'serbian' => 'kuća', 'position' => 2]);
        Word::factory()->for($topic)->create(['spanish' => 'jardín', 'serbian' => 'bašta', 'position' => 3]);

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'kuća']))
            ->assertOk()
            ->assertViewHas('results', fn (array $results): bool => $results['totalWords'] === 2
                && $results['words'][0]['word']->serbian === 'kuća'
                && $results['words'][1]['word']->serbian === 'velika kuća');
    }

    public function test_it_reports_when_nothing_matches(): void
    {
        Topic::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'zzzzzz']))
            ->assertOk()
            ->assertSee('Ništa nije pronađeno');
    }

    public function test_too_short_query_does_not_search(): void
    {
        Topic::factory()->create(['name_sr' => 'Aaa']);

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'a']))
            ->assertOk()
            ->assertSee('Unesite bar 2 znaka.')
            ->assertViewHas('results', null);
    }

    public function test_results_are_limited_and_the_total_is_reported(): void
    {
        $topic = Topic::factory()->create();
        Word::factory()->count(TopicSearch::MAX_WORDS + 5)->for($topic)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'palabra']))
            ->assertOk()
            ->assertViewHas('results', fn (array $results): bool => $results['totalWords'] === TopicSearch::MAX_WORDS + 5
                && $results['words']->count() === TopicSearch::MAX_WORDS);
    }

    public function test_the_search_form_keeps_the_query_and_offers_to_clear_it(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => 'pozoriste']))
            ->assertOk()
            ->assertSee('value="pozoriste"', false)
            ->assertSee('Obriši pretragu');
    }

    public function test_without_a_query_all_topics_are_listed(): void
    {
        Topic::factory()->count(3)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index'))
            ->assertOk()
            ->assertViewHas('topics', fn ($topics): bool => $topics->count() === 3);
    }

    public function test_query_longer_than_the_limit_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['q' => str_repeat('a', 51)]))
            ->assertSessionHasErrors('q');
    }
}
