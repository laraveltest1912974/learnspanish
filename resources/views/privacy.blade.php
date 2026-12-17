<x-guest-layout>
    <div class="text-sm text-stone-700 space-y-4">
        <h1 class="text-xl font-bold text-stone-900">{{ __('Privacy Policy') }}</h1>

        <p>{{ __(':app is a personal, non-commercial app for learning Spanish vocabulary.', ['app' => config('app.name')]) }}</p>

        <div>
            <h2 class="font-semibold text-stone-900">{{ __('What we store') }}</h2>
            <p class="mt-1">{{ __('Your name and email address, and your progress: which words you marked as learned and which stories you have read. If you sign in with Google or Facebook, we also receive your name, email address and the account ID from that provider.') }}</p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900">{{ __('How we use it') }}</h2>
            <p class="mt-1">{{ __('Only to sign you in and to show your progress. We do not sell your data, use it for advertising or share it with third parties.') }}</p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900">{{ __('Who processes the data') }}</h2>
            <p class="mt-1">{{ __('Google and Facebook only receive a request when you choose to sign in with them. Our hosting and database providers store the data on our behalf.') }}</p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900">{{ __('Cookies') }}</h2>
            <p class="mt-1">{{ __('We only use the cookies needed for signing in and security (session and CSRF protection).') }}</p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900">{{ __('Deleting your data') }}</h2>
            <p class="mt-1">{{ __('You can delete your account at any time from Profile → Delete Account. This permanently removes your account, your progress and any linked Google or Facebook sign-in.') }}</p>
        </div>

        <p><a href="{{ route('login') }}" class="underline text-brand-ink hover:text-brand-ink-hover">← {{ __('Back to sign in') }}</a></p>
    </div>
</x-guest-layout>
