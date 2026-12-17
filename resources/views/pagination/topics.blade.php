@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination') }}" class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-stone-500">
            {{ __('Page :page of :last', ['page' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 rounded-lg text-sm text-stone-400 cursor-not-allowed" aria-disabled="true">‹ {{ __('Previous page') }}</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-2 rounded-lg text-sm text-stone-700 bg-surface ring-1 ring-stone-200 hover:text-brand-600">‹ {{ __('Previous page') }}</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-2 text-sm text-stone-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" class="min-w-9 text-center px-3 py-2 rounded-lg text-sm font-semibold text-white bg-brand-600">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="min-w-9 text-center px-3 py-2 rounded-lg text-sm text-stone-700 bg-surface ring-1 ring-stone-200 hover:text-brand-600">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-2 rounded-lg text-sm text-stone-700 bg-surface ring-1 ring-stone-200 hover:text-brand-600">{{ __('Next page') }} ›</a>
            @else
                <span class="px-3 py-2 rounded-lg text-sm text-stone-400 cursor-not-allowed" aria-disabled="true">{{ __('Next page') }} ›</span>
            @endif
        </div>
    </nav>
@endif
