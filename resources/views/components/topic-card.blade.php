@props(['topic'])

<a href="{{ route('topics.show', $topic) }}"
    class="group block bg-surface rounded-2xl overflow-hidden shadow-sm ring-1 ring-stone-200/70 hover:shadow-lg hover:-translate-y-1 transition duration-150">
    <img src="{{ asset($topic->thumbnail) }}" alt="{{ $topic->localizedName() }}" class="w-full aspect-[16/10] object-cover" loading="lazy">

    <div class="px-4 pt-3 pb-4">
        <div class="text-lg font-semibold text-stone-900" lang="es">{{ $topic->name_es }}</div>
        <div class="text-sm text-stone-500">{{ $topic->localizedName() }}</div>

        <div class="mt-3 h-2 rounded-full bg-stone-200 overflow-hidden" role="progressbar"
            aria-valuenow="{{ $topic->progressPercent() }}" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full bg-green-600" style="width: {{ $topic->progressPercent() }}%"></div>
        </div>
        <div class="mt-1.5 flex justify-between text-xs text-stone-500">
            <span>{{ $topic->learned_words_count }} / {{ $topic->words_count }}</span>
            <span>{{ $topic->progressPercent() }}%</span>
        </div>
    </div>
</a>
