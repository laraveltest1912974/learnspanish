<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-semibold text-stone-900">{{ __('Stories') }}</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <p class="text-sm text-stone-500 mb-6">{{ __('Short stories in Spanish, one for each topic. Hover over any word for its translation.') }}</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach ($stories as $story)
                <a href="{{ route('stories.show', $story) }}"
                    class="group block bg-surface rounded-2xl overflow-hidden shadow-sm ring-1 ring-stone-200/70 hover:shadow-lg hover:-translate-y-1 transition duration-150">
                    <img src="{{ asset($story->topic->thumbnail) }}" alt="{{ $story->topic->localizedName() }}" class="w-full aspect-[16/10] object-cover" loading="lazy">

                    <div class="px-4 pt-3 pb-4">
                        <div class="text-lg font-semibold text-stone-900" lang="es">{{ $story->title_es }}</div>
                        <div class="text-sm text-stone-500">{{ $story->localizedTitle() }}</div>

                        <div class="mt-3 flex items-center justify-between text-xs">
                            <span class="text-stone-500">{{ $story->topic->localizedName() }}</span>
                            @if (in_array($story->id, $readStoryIds, true))
                                <span class="px-2 py-0.5 rounded-full bg-ok-soft text-ok-ink font-medium">{{ __('Read') }}</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-stone-100 text-stone-600 font-medium">{{ __('New') }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
