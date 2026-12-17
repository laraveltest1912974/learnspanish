<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('stories.index') }}" class="text-stone-500 hover:text-stone-900">{{ __('Stories') }}</a>
            <span class="text-stone-400">/</span>
            <h1 class="font-semibold text-stone-900">{{ $story->localizedTitle() }}</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <article class="bg-surface rounded-3xl ring-1 ring-stone-200/70 shadow-sm px-6 sm:px-10 py-8 sm:py-10" x-data>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-stone-900" lang="es">{{ $story->title_es }}</h2>
                    <p class="text-stone-500 mt-1">
                        {{ $story->localizedTitle() }} ·
                        <a href="{{ route('topics.show', $story->topic) }}" class="underline hover:text-stone-800">{{ __('topic :name', ['name' => $story->topic->localizedName()]) }}</a>
                    </p>
                </div>

                <button type="button" class="shrink-0 px-3 py-2 rounded-xl bg-stone-100 text-sm font-medium text-stone-700 hover:bg-stone-200"
                    @click="window.speakSpanish($refs.storyText.innerText)">
                    {{ __('Listen') }}
                </button>
            </div>

            {{-- Plain PHP on one line: tokens must be printed without any whitespace between them, spacing comes from the story text itself. --}}
            <p class="story-text text-stone-900 mt-8" lang="es" x-ref="storyText"><?php foreach ($tokens as $token) { ?><?php if (isset($token['tooltip'])) { ?><span tabindex="0" data-sr="{{ $token['tooltip'] }}" class="{{ $token['class'] }}">{{ $token['t'] }}</span><?php } else { ?>{{ $token['t'] }}<?php } ?><?php } ?></p>

            <div class="mt-8 pt-6 border-t border-stone-100 text-sm text-stone-500 space-y-1">
                <p><span class="tok-vocab">{{ __('Dotted line') }}</span> — {{ __('a word from this topic that you have not learned yet.') }}</p>
                <p><span class="tok-learned">{{ __('Solid green line') }}</span> — {{ __('a word you have already learned.') }}</p>
                <p>{{ __('The dictionary form is in brackets. On a phone, tap a word for its translation.') }}</p>
            </div>
        </article>

        <div class="mt-6 flex items-center justify-between gap-4">
            <a href="{{ route('topics.show', $story->topic) }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">← {{ __('Topic words') }}</a>

            @if ($isRead)
                <form method="POST" action="{{ route('stories.read.destroy', $story) }}" class="flex items-center gap-3">
                    @csrf
                    @method('DELETE')
                    <span class="px-3 py-1.5 rounded-full bg-ok-soft text-ok-ink text-sm font-medium">{{ __('Read') }} ✓</span>
                    <button type="submit" class="text-sm text-stone-500 underline hover:text-stone-800">{{ __('Undo') }}</button>
                </form>
            @else
                <form method="POST" action="{{ route('stories.read.store', $story) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                        {{ __('Mark as read') }}
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
