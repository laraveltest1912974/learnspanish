@props(['active' => false])

@php
$classes = $active
    ? 'flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-soft text-brand-ink font-semibold text-sm shadow-[inset_3px_0_0_var(--color-brand-600)]'
    : 'flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-100 hover:text-stone-900 font-medium text-sm transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
