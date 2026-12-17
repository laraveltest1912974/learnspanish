<?php

namespace Tests\Feature;

use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use App\Support\TopicLayout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TopicLayoutTest extends TestCase
{
    use RefreshDatabase;

    private function createTopics(int $count): void
    {
        foreach (range(1, $count) as $position) {
            Topic::factory()->create(['position' => $position]);
        }
    }

    /**
     * @return array<string, array{string}>
     */
    public static function pagesWithTopics(): array
    {
        return [
            'dashboard' => ['dashboard'],
            'topics' => ['topics.index'],
        ];
    }

    #[DataProvider('pagesWithTopics')]
    public function test_thumbnails_are_split_into_pages_of_twelve(string $route): void
    {
        $this->createTopics(30);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route($route))
            ->assertOk()
            ->assertViewHas('layout', TopicLayout::GRID)
            ->assertViewHas('topics', fn (LengthAwarePaginator $topics): bool => $topics->count() === 12
                && $topics->total() === 30
                && $topics->lastPage() === 3
                && $topics->first()->position === 1)
            ->assertSee('Strana 1 od 3');

        $this->actingAs($user)->get(route($route, ['page' => 3]))
            ->assertOk()
            ->assertViewHas('topics', fn (LengthAwarePaginator $topics): bool => $topics->count() === 6
                && $topics->first()->position === 25);
    }

    #[DataProvider('pagesWithTopics')]
    public function test_a_page_past_the_end_shows_the_last_page(string $route): void
    {
        $this->createTopics(13);

        $this->actingAs(User::factory()->create())
            ->get(route($route, ['page' => 99]))
            ->assertOk()
            ->assertViewHas('topics', fn (LengthAwarePaginator $topics): bool => $topics->currentPage() === 2 && $topics->count() === 1);
    }

    #[DataProvider('pagesWithTopics')]
    public function test_the_list_is_split_into_pages_of_thirty(string $route): void
    {
        $this->createTopics(70);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route($route, ['layout' => 'list']))
            ->assertOk()
            ->assertViewHas('layout', TopicLayout::LIST)
            ->assertViewHas('topics', fn (LengthAwarePaginator $topics): bool => $topics->count() === 30
                && $topics->total() === 70
                && $topics->lastPage() === 3
                && $topics->first()->position === 1)
            ->assertSee('Strana 1 od 3');

        $this->actingAs($user)
            ->get(route($route, ['layout' => 'list', 'page' => 3]))
            ->assertOk()
            ->assertViewHas('topics', fn (LengthAwarePaginator $topics): bool => $topics->count() === 10
                && $topics->first()->position === 61)
            ->assertSee('layout=list&amp;page=2', false);

        $this->actingAs($user)
            ->get(route($route, ['layout' => 'list', 'page' => 99]))
            ->assertViewHas('topics', fn (LengthAwarePaginator $topics): bool => $topics->currentPage() === 3);
    }

    #[DataProvider('pagesWithTopics')]
    public function test_a_short_list_has_no_page_links(string $route): void
    {
        $this->createTopics(30);

        $this->actingAs(User::factory()->create())
            ->get(route($route, ['layout' => 'list']))
            ->assertOk()
            ->assertViewHas('topics', fn (LengthAwarePaginator $topics): bool => $topics->count() === 30 && $topics->lastPage() === 1)
            ->assertDontSee('Strana 1 od');
    }

    public function test_the_chosen_layout_is_remembered_in_a_cookie(): void
    {
        $this->createTopics(15);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard', ['layout' => 'list']))
            ->assertOk()
            ->assertCookie(TopicLayout::COOKIE, 'list');

        $this->actingAs($user)->withCookie(TopicLayout::COOKIE, 'list')->get(route('topics.index'))
            ->assertOk()
            ->assertViewHas('layout', TopicLayout::LIST);

        $this->actingAs($user)->withCookie(TopicLayout::COOKIE, 'list')->get(route('dashboard', ['layout' => 'grid']))
            ->assertOk()
            ->assertViewHas('layout', TopicLayout::GRID)
            ->assertCookie(TopicLayout::COOKIE, 'grid');
    }

    public function test_an_unknown_layout_falls_back_to_thumbnails(): void
    {
        $this->createTopics(3);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard', ['layout' => 'table']))
            ->assertOk()
            ->assertViewHas('layout', TopicLayout::GRID)
            ->assertCookieMissing(TopicLayout::COOKIE);
    }

    public function test_page_links_keep_the_layout_and_the_toggle_resets_the_page(): void
    {
        $this->createTopics(30);

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index', ['layout' => 'grid', 'page' => 2]))
            ->assertOk()
            ->assertSee('layout=grid&amp;page=3', false)
            ->assertSee('layout=list"', false);
    }

    public function test_continue_suggestion_is_picked_from_all_topics_not_only_the_current_page(): void
    {
        $this->createTopics(20);
        $last = Topic::query()->where('position', 20)->first();
        $user = User::factory()->create();
        $words = Word::factory()->count(2)->for($last)->create();
        $user->learnedWords()->attach($words->first());

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('continueTopic', fn (Topic $topic): bool => $topic->is($last));
    }

    public function test_list_rows_show_the_small_thumbnail_and_progress(): void
    {
        $topic = Topic::factory()->create(['name_es' => 'Cocina', 'thumbnail' => 'images/topics/kuhinja.svg']);
        $user = User::factory()->create();
        $words = Word::factory()->count(4)->for($topic)->create();
        $user->learnedWords()->attach($words->first());

        $this->actingAs($user)->get(route('dashboard', ['layout' => 'list']))
            ->assertOk()
            ->assertSee('Cocina')
            ->assertSee('images/topics/kuhinja.svg', false)
            ->assertSee('1 / 4');
    }
}
