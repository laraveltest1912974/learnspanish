<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-semibold text-stone-900">{{ __('My vocabulary') }}</h1>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        @if ($topics->isEmpty())
            <div class="bg-surface rounded-3xl ring-1 ring-stone-200/70 px-6 py-14 text-center">
                <div class="text-xl font-semibold text-stone-900">{{ __('No learned words yet') }}</div>
                <p class="text-sm text-stone-500 mt-1">{{ __('Open a topic and mark the words you know.') }}</p>
                <a href="{{ route('topics.index') }}" class="inline-block mt-5 px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                    {{ __('Browse topics') }}
                </a>
            </div>
        @else
            <div class="space-y-8">
                @foreach ($topics as $topic)
                    <section>
                        <div class="flex items-baseline justify-between mb-3">
                            <h2 class="text-base font-semibold text-stone-900">
                                <a href="{{ route('topics.show', $topic) }}" class="hover:underline">
                                    <span lang="es">{{ $topic->name_es }}</span> · {{ $topic->localizedName() }}
                                </a>
                            </h2>
                            <span class="text-sm text-stone-500">{{ __('Learned: :count', ['count' => $topic->words->count()]) }}</span>
                        </div>

                        <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 divide-y divide-stone-100">
                            @foreach ($topic->words as $word)
                                <div class="flex items-start gap-4 px-4 sm:px-5 py-3">
                                    <div class="w-40 sm:w-52 shrink-0">
                                        <div class="font-semibold text-stone-900" lang="es">{{ $word->spanish }}</div>
                                        <div class="text-sm text-stone-500">{{ $word->translation() }}</div>
                                    </div>

                                    <div class="flex-1 min-w-0 hidden sm:block">
                                        @foreach ($word->exampleSentences as $example)
                                            <div class="text-stone-800" lang="es">{{ $example->spanish }}</div>
                                            <div class="text-sm text-stone-500">{{ $example->translation() }}</div>
                                        @endforeach
                                    </div>

                                    <form method="POST" action="{{ route('words.learned.destroy', $word) }}" class="shrink-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-stone-400 hover:text-brand-600" title="{{ __('Move back to unlearned') }}">{{ __('Remove') }}</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
