<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_have_the_theme_toggle_and_the_early_theme_script(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Prebaci na tamnu temu')
            ->assertSee("localStorage.getItem('theme')", false)
            ->assertSee('window.setTheme', false);
    }

    public function test_app_layout_has_the_theme_toggle_in_both_languages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Prebaci na tamnu temu')
            ->assertSee('window.setTheme', false);

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('dashboard'))
            ->assertSee('Switch to dark theme');
    }

    public function test_theme_script_runs_before_the_stylesheet_to_avoid_a_flash(): void
    {
        $html = $this->get(route('login'))->getContent();

        $this->assertLessThan(
            strpos($html, '/build/assets/app-'),
            strpos($html, "classList.toggle('dark'"),
            'The theme script must be placed before the CSS in <head>.',
        );
    }

    public function test_views_do_not_hardcode_a_white_background_that_would_stay_white_in_the_dark_theme(): void
    {
        $offenders = [];

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'))) as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            foreach (file($file->getPathname()) as $number => $line) {
                $isBannerButton = str_contains($line, 'bg-white text-brand-700');

                if (! $isBannerButton && preg_match('/\bbg-white\b(?![\/-])/', $line)) {
                    $offenders[] = $file->getFilename().':'.($number + 1);
                }
            }
        }

        $this->assertSame([], $offenders, 'Use bg-surface instead of bg-white (it follows the theme).');
    }
}
