<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_interface_is_serbian_by_default(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Španski vokabular kroz situacije iz stvarnog života')
            ->assertSee('lang="sr"', false);
    }

    public function test_switching_to_english_is_remembered_for_the_next_requests(): void
    {
        $this->from(route('login'))
            ->get(route('locale.switch', 'en'))
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Spanish vocabulary through real-life situations')
            ->assertSee('lang="en"', false);

        $this->get(route('locale.switch', 'sr'));

        $this->get(route('login'))->assertSee('Španski vokabular kroz situacije iz stvarnog života');
    }

    public function test_unsupported_locale_returns_not_found(): void
    {
        $this->get('/locale/de')->assertNotFound();

        $this->assertNull(session('locale'));
    }

    public function test_topic_words_are_translated_to_english_and_fall_back_to_serbian(): void
    {
        $user = User::factory()->create();
        $topic = Topic::factory()->create(['name_sr' => 'Kuhinja', 'name_en' => 'Kitchen']);
        $translated = Word::factory()->for($topic)->create(['serbian' => 'čajnik', 'english' => 'kettle', 'position' => 1]);
        $translated->exampleSentences()->create(['spanish' => 'La tetera hierve.', 'serbian' => 'Čajnik ključa.', 'english' => 'The kettle is boiling.']);
        Word::factory()->for($topic)->create(['serbian' => 'tiganj', 'english' => null, 'position' => 2]);

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('topics.show', $topic))
            ->assertOk()
            ->assertSee('Kitchen')
            ->assertSee('Flashcards')
            ->assertViewHas('pageConfig', fn (array $config): bool => $config['words'][0]['tr'] === 'kettle'
                && $config['words'][0]['examples'][0]['tr'] === 'The kettle is boiling.'
                && $config['words'][1]['tr'] === 'tiganj');

        $this->actingAs($user)
            ->withSession(['locale' => 'sr'])
            ->get(route('topics.show', $topic))
            ->assertSee('Kuhinja')
            ->assertViewHas('pageConfig', fn (array $config): bool => $config['words'][0]['tr'] === 'čajnik');
    }

    public function test_story_tooltips_follow_the_interface_language(): void
    {
        $user = User::factory()->create();
        $story = Story::factory()->create([
            'title_sr' => 'Jutro',
            'title_en' => 'Morning',
            'tokens' => [
                ['t' => 'Mamá', 'sr' => 'mama', 'en' => 'mom'],
                ['t' => ' '],
                ['t' => 'casa', 'sr' => 'kod kuće'],
            ],
        ]);

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('stories.show', $story))
            ->assertOk()
            ->assertSee('Morning')
            ->assertSee('data-sr="mom"', false)
            ->assertSee('data-sr="kod kuće"', false);

        $this->actingAs($user)
            ->withSession(['locale' => 'sr'])
            ->get(route('stories.show', $story))
            ->assertSee('Jutro')
            ->assertSee('data-sr="mama"', false);
    }
}
