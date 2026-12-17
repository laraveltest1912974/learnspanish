@inject('userProgress', 'App\Support\UserProgress')

@php
    $summary = $userProgress->summary(Auth::user());
@endphp

<a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-2 mb-6">
    <span class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center font-extrabold text-lg">Ñ</span>
    <span class="font-extrabold text-lg text-stone-900 tracking-tight">{{ config('app.name', 'Laravel') }}</span>
</a>

<nav class="flex-1 flex flex-col gap-1">
    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12l8.25-8.25L20.25 12M4.5 9.75V21h15V9.75" />
        </svg>
        {{ __('Home') }}
    </x-sidebar-link>

    <x-sidebar-link :href="route('topics.index')" :active="request()->routeIs('topics.*')">
        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A1.5 1.5 0 015.5 4h4A1.5 1.5 0 0111 5.5v4A1.5 1.5 0 019.5 11h-4A1.5 1.5 0 014 9.5v-4zM13 5.5A1.5 1.5 0 0114.5 4h4A1.5 1.5 0 0120 5.5v4a1.5 1.5 0 01-1.5 1.5h-4A1.5 1.5 0 0113 9.5v-4zM4 14.5A1.5 1.5 0 015.5 13h4a1.5 1.5 0 011.5 1.5v4A1.5 1.5 0 019.5 20h-4A1.5 1.5 0 014 18.5v-4zM13 14.5a1.5 1.5 0 011.5-1.5h4a1.5 1.5 0 011.5 1.5v4a1.5 1.5 0 01-1.5 1.5h-4a1.5 1.5 0 01-1.5-1.5v-4z" />
        </svg>
        <span>{{ __('Topics') }} <span class="font-normal text-stone-400" data-count="topics">({{ $summary['total_topics'] }})</span></span>
    </x-sidebar-link>

    <x-sidebar-link :href="route('stories.index')" :active="request()->routeIs('stories.*')">
        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25c-1.9-1.3-4.3-2-7-2v13.5c2.7 0 5.1.7 7 2m0-13.5c1.9-1.3 4.3-2 7-2v13.5c-2.7 0-5.1.7-7 2m0-13.5v13.5" />
        </svg>
        <span>{{ __('Stories') }} <span class="font-normal text-stone-400" data-count="stories">({{ $summary['total_stories'] }})</span></span>
    </x-sidebar-link>

    <x-sidebar-link :href="route('vocabulary.index')" :active="request()->routeIs('vocabulary.*')">
        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.5a.56.56 0 011.04 0l2.1 5.1 5.5.44c.5.04.7.66.32.99l-4.19 3.59 1.28 5.37a.56.56 0 01-.84.6L12 16.72 7.3 19.6a.56.56 0 01-.83-.61l1.28-5.37-4.2-3.6a.56.56 0 01.33-.98l5.5-.44 2.1-5.1z" />
        </svg>
        {{ __('My vocabulary') }}
    </x-sidebar-link>
</nav>

<div class="rounded-2xl bg-ink text-white p-4 ring-1 ring-white/10"
    x-data="{ learned: {{ $summary['learned_words'] }}, total: {{ $summary['total_words'] }} }"
    @learned-changed.window="learned += $event.detail.delta">
    <div class="text-xs text-white/70">{{ __('Overall progress') }}</div>
    <div class="text-2xl font-bold mt-1"><span x-text="learned">{{ $summary['learned_words'] }}</span> / {{ $summary['total_words'] }}</div>
    <div class="mt-3 h-2 rounded-full bg-white/20 overflow-hidden">
        <div class="h-full rounded-full bg-amber-400 transition-all duration-300" style="width: {{ $summary['percent'] }}%"
            :style="`width: ${total ? Math.round(learned / total * 100) : 0}%`"></div>
    </div>
    <div class="text-xs text-white/70 mt-2">{{ __('Stories read: :read / :total', ['read' => $summary['read_stories'], 'total' => $summary['total_stories']]) }}</div>
</div>
