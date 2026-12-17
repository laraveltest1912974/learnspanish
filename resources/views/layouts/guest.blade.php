<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @include('layouts.partials.pwa-head')
        @include('layouts.partials.theme-init')

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-800 antialiased bg-paper">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-8 sm:pt-0 px-4">
            <div class="mb-5 flex items-center gap-2">
                <x-locale-switcher />
                <x-theme-toggle />
            </div>

            <a href="/" class="flex items-center gap-2.5">
                <span class="w-11 h-11 rounded-2xl bg-brand-600 text-white flex items-center justify-center font-extrabold text-2xl">Ñ</span>
                <span class="font-extrabold text-2xl text-stone-900 tracking-tight">{{ config('app.name', 'Laravel') }}</span>
            </a>
            <p class="mt-2 text-sm text-stone-500">{{ __('Spanish vocabulary through real-life situations') }}</p>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-surface shadow-sm ring-1 ring-stone-200/70 overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>

            <a href="{{ route('privacy') }}" class="mt-4 mb-8 text-xs text-stone-500 hover:text-stone-800 underline">{{ __('Privacy Policy') }}</a>
        </div>
    </body>
</html>
