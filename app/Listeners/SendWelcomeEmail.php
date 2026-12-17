<?php

namespace App\Listeners;

use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Auth\Events\Registered;
use Throwable;

class SendWelcomeEmail
{
    /**
     * Send the welcome email in the language the visitor was using.
     *
     * A mail failure is only reported: it must never stop a registration.
     */
    public function handle(Registered $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        try {
            $event->user->notify((new WelcomeNotification)->locale(app()->getLocale()));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
