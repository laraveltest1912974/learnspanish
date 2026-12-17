<div {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-surface ring-1 ring-stone-200 p-0.5 text-xs font-semibold']) }}>
    @foreach (config('locales.supported') as $code => $label)
        <a href="{{ route('locale.switch', $code) }}" title="{{ $label }}"
            @class([
                'px-2.5 py-1 rounded-full uppercase transition-colors',
                'bg-brand-600 text-white' => app()->getLocale() === $code,
                'text-stone-500 hover:text-stone-900' => app()->getLocale() !== $code,
            ])
            @if (app()->getLocale() === $code) aria-current="true" @endif>{{ $code }}</a>
    @endforeach
</div>
