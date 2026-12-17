@props(['layout'])

@php
    $options = [
        \App\Support\TopicLayout::GRID => __('Thumbnails'),
        \App\Support\TopicLayout::LIST => __('List'),
    ];
@endphp

<div role="group" aria-label="{{ __('Show topics as') }}" class="inline-flex rounded-xl bg-surface ring-1 ring-stone-200 p-0.5 shrink-0">
    @foreach ($options as $value => $label)
        <a href="{{ request()->fullUrlWithQuery(['layout' => $value, 'page' => null]) }}"
            title="{{ $label }}" aria-label="{{ $label }}"
            @if ($layout === $value) aria-current="true" @endif
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium transition {{ $layout === $value ? 'bg-brand-600 text-white' : 'text-stone-500 hover:text-brand-600' }}">
            @if ($value === \App\Support\TopicLayout::GRID)
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
            @else
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 4h2v2H3V4Zm4 0h10v2H7V4ZM3 9h2v2H3V9Zm4 0h10v2H7V9ZM3 14h2v2H3v-2Zm4 0h10v2H7v-2Z"/></svg>
            @endif
            <span class="hidden sm:inline">{{ $label }}</span>
        </a>
    @endforeach
</div>
