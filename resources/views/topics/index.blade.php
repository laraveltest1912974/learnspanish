<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-semibold text-stone-900">{{ __('Topics') }}</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <x-topic-search :query="$query" class="mb-6" />

        @if (! $isSearching)
            <p class="text-sm text-stone-500 mb-6">{{ __('Pick a topic from everyday life and learn its words through the list, flashcards, quiz and story.') }}</p>

            <x-topic-browser :topics="$topics" :layout="$layout" />
        @elseif ($isTooShort)
            <p class="text-sm text-stone-500">{{ __('Type at least :count characters.', ['count' => \App\Support\TopicSearch::MIN_LENGTH]) }}</p>
        @elseif ($results['topics']->isEmpty() && $results['words']->isEmpty())
            <div class="bg-surface rounded-3xl ring-1 ring-stone-200/70 px-6 py-14 text-center">
                <div class="text-xl font-semibold text-stone-900">{{ __('Nothing found') }}</div>
                <p class="text-sm text-stone-500 mt-1">{{ __('No topics or words match “:query”. Try a Spanish word or its translation.', ['query' => $query]) }}</p>
            </div>
        @else
            @if ($results['topics']->isNotEmpty())
                <section class="mb-10">
                    <h2 class="text-base font-semibold text-stone-900 mb-3">{{ __('Topics') }} · {{ $results['topics']->count() }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                        @foreach ($results['topics'] as $topic)
                            <x-topic-card :topic="$topic" />
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($results['words']->isNotEmpty())
                <section>
                    <h2 class="text-base font-semibold text-stone-900 mb-3">{{ __('Words') }} · {{ $results['totalWords'] }}</h2>

                    <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 divide-y divide-stone-100">
                        @foreach ($results['words'] as $match)
                            <a href="{{ route('topics.show', $match['topic']) }}" class="flex items-center gap-4 px-4 sm:px-5 py-3 hover:bg-stone-50 transition">
                                <div class="w-40 sm:w-56 shrink-0">
                                    <div class="font-semibold text-stone-900" lang="es">{{ $match['word']->spanish }}</div>
                                    <div class="text-sm text-stone-500">{{ \App\Support\Localized::pick($match['word']->serbian, $match['word']->english) }}</div>
                                </div>
                                <div class="flex-1 min-w-0 text-sm text-stone-500 text-right sm:text-left">
                                    <span lang="es">{{ $match['topic']->name_es }}</span> · {{ $match['topic']->localizedName() }}
                                </div>
                            </a>
                        @endforeach
                    </div>

                    @if ($results['totalWords'] > $results['words']->count())
                        <p class="text-sm text-stone-500 mt-3">{{ __('Showing the first :shown of :total words. Narrow your search to see the rest.', ['shown' => $results['words']->count(), 'total' => $results['totalWords']]) }}</p>
                    @endif
                </section>
            @endif
        @endif
    </div>
</x-app-layout>
