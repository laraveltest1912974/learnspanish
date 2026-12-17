@props(['topic'])

<a href="{{ route('topics.show', $topic) }}" class="group flex items-center gap-4 px-4 sm:px-5 py-3 hover:bg-stone-50 transition">
    <img src="{{ asset($topic->thumbnail) }}" alt="" class="w-20 sm:w-24 aspect-[16/10] object-cover rounded-lg shrink-0" loading="lazy">

    <div class="flex-1 min-w-0">
        <div class="font-semibold text-stone-900 truncate" lang="es">{{ $topic->name_es }}</div>
        <div class="text-sm text-stone-500 truncate">{{ $topic->localizedName() }}</div>
    </div>

    <div class="w-28 sm:w-52 shrink-0">
        <div class="h-1.5 rounded-full bg-stone-200 overflow-hidden" role="progressbar"
            aria-valuenow="{{ $topic->progressPercent() }}" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full bg-green-600" style="width: {{ $topic->progressPercent() }}%"></div>
        </div>
        <div class="mt-1 flex justify-between text-xs text-stone-500">
            <span>{{ $topic->learned_words_count }} / {{ $topic->words_count }}</span>
            <span>{{ $topic->progressPercent() }}%</span>
        </div>
    </div>
</a>
