<button type="button"
    x-data="{ dark: document.documentElement.classList.contains('dark') }"
    @theme-changed.window="dark = $event.detail.dark"
    @click="window.setTheme(dark ? 'light' : 'dark')"
    :aria-label="dark ? <?php echo \Illuminate\Support\Js::from(__('Switch to light theme'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('Switch to dark theme'))->toHtml() ?>"
    :title="dark ? <?php echo \Illuminate\Support\Js::from(__('Switch to light theme'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('Switch to dark theme'))->toHtml() ?>"
    aria-label="<?php echo e(__('Switch to dark theme')); ?>"
    <?php echo e($attributes->merge(['class' => 'inline-flex items-center justify-center w-8 h-8 rounded-full bg-surface ring-1 ring-stone-200 text-stone-500 hover:text-stone-900 transition-colors'])); ?>>
    <!-- Moon: shown in the light theme (click switches to dark) -->
    <svg class="w-4 h-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" />
    </svg>
    <!-- Sun: shown in the dark theme (click switches to light) -->
    <svg class="w-4 h-4 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M4.5 12H3m18 0h-1.5M5.64 5.64l1.06 1.06M17.3 17.3l1.06 1.06M5.64 18.36l1.06-1.06M17.3 6.7l1.06-1.06M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
</button>
<?php /**PATH /var/www/html/resources/views/components/theme-toggle.blade.php ENDPATH**/ ?>