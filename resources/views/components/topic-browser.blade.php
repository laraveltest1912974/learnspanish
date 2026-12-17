@props(['topics', 'layout', 'heading' => null])

<div>
    <div class="flex items-center justify-between gap-3 mb-4">
        @if ($heading)
            <h2 class="text-base font-semibold text-stone-900">{{ $heading }}</h2>
        @else
            <span></span>
        @endif

        <x-topic-layout-toggle :layout="$layout" />
    </div>

    @if ($layout === \App\Support\TopicLayout::LIST)
        <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 divide-y divide-stone-100">
            @foreach ($topics as $topic)
                <x-topic-row :topic="$topic" />
            @endforeach
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach ($topics as $topic)
                <x-topic-card :topic="$topic" />
            @endforeach
        </div>
    @endif

    {{ $topics->onEachSide(1)->links('pagination.topics') }}
</div>
