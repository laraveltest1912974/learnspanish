@props(['query' => ''])

<form method="GET" action="{{ route('topics.index') }}" role="search" {{ $attributes->merge(['class' => 'flex gap-2 max-w-2xl']) }}>
    <label for="topic-search" class="sr-only">{{ __('Search topics and words') }}</label>
    <input id="topic-search" type="search" name="q" value="{{ $query }}" maxlength="50" autocomplete="off"
        placeholder="{{ __('Search topics and words…') }}"
        class="flex-1 min-w-0 rounded-xl border-stone-300 bg-surface text-stone-900 placeholder:text-stone-400 focus:border-brand-500 focus:ring-brand-500">
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
        {{ __('Search') }}
    </button>
    @if (filled($query))
        <a href="{{ route('topics.index') }}" class="px-3 py-2.5 text-sm text-stone-500 hover:text-brand-600 self-center whitespace-nowrap">{{ __('Clear search') }}</a>
    @endif
</form>
