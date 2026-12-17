<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['layout']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['layout']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $options = [
        \App\Support\TopicLayout::GRID => __('Thumbnails'),
        \App\Support\TopicLayout::LIST => __('List'),
    ];
?>

<div role="group" aria-label="<?php echo e(__('Show topics as')); ?>" class="inline-flex rounded-xl bg-surface ring-1 ring-stone-200 p-0.5 shrink-0">
    <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(request()->fullUrlWithQuery(['layout' => $value, 'page' => null])); ?>"
            title="<?php echo e($label); ?>" aria-label="<?php echo e($label); ?>"
            <?php if($layout === $value): ?> aria-current="true" <?php endif; ?>
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium transition <?php echo e($layout === $value ? 'bg-brand-600 text-white' : 'text-stone-500 hover:text-brand-600'); ?>">
            <?php if($value === \App\Support\TopicLayout::GRID): ?>
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
            <?php else: ?>
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 4h2v2H3V4Zm4 0h10v2H7V4ZM3 9h2v2H3V9Zm4 0h10v2H7V9ZM3 14h2v2H3v-2Zm4 0h10v2H7v-2Z"/></svg>
            <?php endif; ?>
            <span class="hidden sm:inline"><?php echo e($label); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH /var/www/html/resources/views/components/topic-layout-toggle.blade.php ENDPATH**/ ?>