<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-semibold text-stone-900">{{ __('Home') }}</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        @if ($continueTopic)
            <div class="rounded-3xl bg-gradient-to-br from-brand-700 to-orange-600 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-6 mb-8">
                <img src="{{ asset($continueTopic->thumbnail) }}" alt="" class="w-32 sm:w-40 aspect-[16/10] object-cover rounded-2xl ring-2 ring-white/30">

                <div class="flex-1 min-w-0">
                    <div class="text-sm text-white/80">{{ __('Hello, :name!', ['name' => Auth::user()->name]) }}</div>
                    <h2 class="text-2xl font-bold mt-1">
                        {{ __('Continue:') }} <span lang="es">{{ $continueTopic->name_es }}</span> ({{ $continueTopic->localizedName() }})
                    </h2>
                    <p class="text-sm text-white/90 mt-1">
                        {{ __('Learned :learned of :total words', ['learned' => $continueTopic->learned_words_count, 'total' => $continueTopic->words_count]) }}
                    </p>
                </div>

                <a href="{{ route('topics.show', $continueTopic) }}"
                    class="shrink-0 inline-flex items-center justify-center bg-white text-brand-700 font-bold px-5 py-3 rounded-xl hover:bg-brand-50 transition">
                    {{ __('Continue learning') }} →
                </a>
            </div>
        @else
            <div class="rounded-3xl bg-gradient-to-br from-green-700 to-emerald-500 text-white p-6 sm:p-8 mb-8">
                <h2 class="text-2xl font-bold">{{ __('Well done, :name!', ['name' => Auth::user()->name]) }}</h2>
                <p class="text-sm text-white/90 mt-1">{{ __('You have learned every word in every topic.') }}</p>
            </div>
        @endif

        <x-topic-search class="mb-8" />

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 px-5 py-4">
                <div class="text-2xl font-bold text-stone-900">{{ $summary['learned_words'] }} / {{ $summary['total_words'] }}</div>
                <div class="text-sm text-stone-500">{{ __('words learned') }}</div>
            </div>
            <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 px-5 py-4">
                <div class="text-2xl font-bold text-stone-900">{{ $summary['read_stories'] }} / {{ $summary['total_stories'] }}</div>
                <div class="text-sm text-stone-500">{{ __('stories read') }}</div>
            </div>
            <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 px-5 py-4">
                <div class="text-2xl font-bold text-stone-900">{{ $summary['percent'] }}%</div>
                <div class="text-sm text-stone-500">{{ __('overall progress') }}</div>
            </div>
        </div>

        <x-topic-browser :topics="$topics" :layout="$layout" :heading="__('All topics')" />
    </div>
</x-app-layout>
