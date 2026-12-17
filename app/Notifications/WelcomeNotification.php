<?php

namespace App\Notifications;

use App\Models\Story;
use App\Models\Topic;
use App\Models\User;
use App\Models\Word;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Welcome to :app!', ['app' => config('app.name')]))
            ->greeting(__('Hello, :name!', ['name' => $notifiable->name]))
            ->line(__('Thank you for signing up. Your account is ready.'))
            ->line(__(':topics topics from everyday life are waiting for you, with :words Spanish words, example sentences and :stories short stories.', [
                'topics' => Topic::count(),
                'words' => Word::count(),
                'stories' => Story::count(),
            ]))
            ->line(__('Tip: start with the topics "Greetings and phrases" or "Home", mark the words you already know and try the flashcards and the quiz.'))
            ->action(__('Start learning'), route('dashboard'))
            ->line(__('You can switch the interface between Serbian and English at any time.'))
            ->salutation(__('Good luck with your Spanish!')."  \n".config('app.name'));
    }
}
