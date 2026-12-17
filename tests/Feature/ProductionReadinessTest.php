<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_privacy_policy_is_public(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Politika privatnosti');
    }

    public function test_login_screen_links_to_privacy_policy(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('privacy'), false);
    }

    public function test_generated_urls_use_https_behind_a_tls_terminating_proxy(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'learnspanish.onrender.com',
        ])->get(route('login'));

        $response->assertOk();
        $this->assertStringContainsString(
            'https://learnspanish.onrender.com/auth/google/redirect',
            $response->getContent(),
        );
    }

    public function test_health_check_endpoint_responds(): void
    {
        $this->get('/up')->assertOk();
    }

    /**
     * The production image is installed with "composer install --no-dev", so Faker and
     * factories must not be used by code that runs there, including the content seeder.
     */
    public function test_production_code_does_not_use_dev_only_dependencies(): void
    {
        $files = [...File::allFiles(app_path()), new \SplFileInfo(database_path('seeders/ContentSeeder.php'))];

        foreach ($files as $file) {
            $this->assertDoesNotMatchRegularExpression(
                '/::factory\(|\bfake\(|Faker\\\\/',
                (string) file_get_contents($file->getPathname()),
                "{$file->getPathname()} uses a dev-only dependency.",
            );
        }
    }
}
