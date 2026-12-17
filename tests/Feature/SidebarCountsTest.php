<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarCountsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_shows_the_number_of_topics_and_stories_in_brackets(): void
    {
        Topic::factory()->count(3)->create()->take(2)->each(fn (Topic $topic) => Story::factory()->for($topic)->create());

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Oblasti', '(3)', 'Priče', '(2)'])
            ->assertSee('data-count="topics">(3)<', false)
            ->assertSee('data-count="stories">(2)<', false);
    }

    public function test_sidebar_counts_follow_the_content_not_the_user(): void
    {
        Topic::factory()->count(5)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('topics.index'))
            ->assertSee('data-count="topics">(5)<', false)
            ->assertSee('data-count="stories">(0)<', false);
    }
}
