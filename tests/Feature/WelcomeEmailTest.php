<?php

namespace Tests\Feature;

use App\Models\SocialAccount;
use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class WelcomeEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_registration_sends_a_welcome_email_in_the_chosen_language(): void
    {
        Notification::fake();

        $this->withSession(['locale' => 'en'])->post('/register', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'ana@example.com')->firstOrFail();

        Notification::assertSentTo($user, WelcomeNotification::class, fn (WelcomeNotification $notification): bool => $notification->locale === 'en');
        Notification::assertCount(1);
    }

    public function test_welcome_email_content_is_translated(): void
    {
        $user = User::factory()->make(['name' => 'Ana']);

        app()->setLocale('sr');
        $serbian = (new WelcomeNotification)->toMail($user);

        app()->setLocale('en');
        $english = (new WelcomeNotification)->toMail($user);

        $this->assertSame('Dobro došli u LearnSpanish!', $serbian->subject);
        $this->assertSame('Zdravo, Ana!', $serbian->greeting);
        $this->assertSame('Welcome to LearnSpanish!', $english->subject);
        $this->assertSame(route('dashboard'), $english->actionUrl);
    }

    public function test_first_social_login_sends_a_welcome_email(): void
    {
        Notification::fake();
        $this->mockProviderUser('google', id: 'g-1', email: 'new@example.com');

        $this->get(route('social.callback', 'google'))->assertRedirect(route('dashboard', absolute: false));

        Notification::assertSentTo(User::where('email', 'new@example.com')->firstOrFail(), WelcomeNotification::class);
    }

    public function test_returning_or_linked_social_users_get_no_welcome_email(): void
    {
        Notification::fake();

        SocialAccount::factory()->create(['provider' => 'google', 'provider_user_id' => 'g-1']);
        $this->mockProviderUser('google', id: 'g-1', email: 'whatever@example.com');
        $this->get(route('social.callback', 'google'));

        auth()->logout();

        User::factory()->create(['email' => 'existing@example.com']);
        $this->mockProviderUser('facebook', id: 'fb-1', email: 'existing@example.com');
        $this->get(route('social.callback', 'facebook'));

        Notification::assertNothingSent();
    }

    public function test_a_mail_failure_does_not_stop_the_registration(): void
    {
        Notification::shouldReceive('send')->once()->andThrow(new RuntimeException('SMTP is down'));

        $this->post('/register', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
    }

    private function mockProviderUser(string $provider, string $id, string $email): void
    {
        $socialUser = (new SocialiteUser)->map(['id' => $id, 'name' => 'Someone', 'email' => $email]);

        $driver = Mockery::mock(Provider::class);
        $driver->shouldReceive('user')->andReturn($socialUser);

        Socialite::shouldReceive('driver')->with($provider)->andReturn($driver);
    }
}
